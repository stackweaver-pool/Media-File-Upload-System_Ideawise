import { Chunker } from "./Chunker";
import { RetryStrategy } from "./RetryStrategy";
import { StorageService } from "./StorageService";
import { initiateUpload, uploadChunk, finalizeUpload } from "../api/uploadApi";

export class UploadManager {
  private retry = new RetryStrategy();
  private maxParallel = 3;
  private active = 0;
  private queue: (() => Promise<void>)[] = [];
  private paused = false;
  private rateLimitResumeTimer: ReturnType<typeof setTimeout> | null = null;

  private cancelled = false;
  private abortController: AbortController | null = null;

  async start(fileItem: any, onProgress: (p: number) => void) {
    this.cancelled = false;
    this.abortController = new AbortController();

    const file = fileItem.file;
    const chunker = new Chunker(file);

    const saved = fileItem.uploadId && StorageService.loadState(fileItem.uploadId);

    let uploadId = fileItem.uploadId;
    let uploadedChunks = 0;
    const totalChunks = chunker.getTotalChunks();

    if (!saved) {
      try {
        const init = await this.retry.retry(() => initiateUpload(file));
        uploadId = init.uploadId;
        fileItem.uploadId = uploadId;
      } catch (error: any) {
        if (error.isRateLimit) {
          // Handle rate limit on initiate
          const waitMs = error.retryAfterMs || (error.retryAfter * 1000);
          console.warn(`Rate limit on initiate, waiting ${error.retryAfter || waitMs / 1000}s`);
          
          this.paused = true;
          if (this.rateLimitResumeTimer) {
            clearTimeout(this.rateLimitResumeTimer);
          }
          
          this.rateLimitResumeTimer = setTimeout(() => {
            console.log("Resuming after rate limit");
            this.paused = false;
            // Retry the start
            this.start(fileItem, onProgress);
          }, waitMs);
          
          return;
        }
        throw error;
      }
    } else {
      uploadedChunks = saved.uploadedChunks;
    }

    const processChunk = async (index: number) => {
      if (this.paused || this.cancelled) {
        // Re-queue if paused (rate limit)
        if (!this.cancelled) {
          this.queue.unshift(() => processChunk(index));
        }
        return;
      }

      const chunk = chunker.getChunk(index);

      try {
        await this.retry.retry(() =>
          uploadChunk(uploadId!, index, chunk, this.abortController!)
        );
      } catch (error: any) {
        // ---- RATE LIMIT ----
        if (error.isRateLimit) {
          const waitMs = error.retryAfterMs || (error.retryAfter * 1000);
          console.warn(`429 hit — pausing for ${error.retryAfter || waitMs / 1000}s`);

          this.paused = true;
          
          // Clear any existing timer
          if (this.rateLimitResumeTimer) {
            clearTimeout(this.rateLimitResumeTimer);
          }
          
          // Re-queue this chunk
          this.queue.unshift(() => processChunk(index));

          // Resume after rate limit window
          this.rateLimitResumeTimer = setTimeout(() => {
            console.log("Resuming after rate limit window");
            this.paused = false;
            this.runQueue();
          }, waitMs);

          return; // Don't throw, just pause
        }

        throw error;
      }

      if (this.cancelled) return;

      uploadedChunks++;
      StorageService.saveState(uploadId!, { uploadedChunks });

      onProgress(Math.round((uploadedChunks / totalChunks) * 100));

      if (uploadedChunks === totalChunks) {
        try {
          await this.retry.retry(() => finalizeUpload(uploadId!));
          StorageService.delete(uploadId!);
        } catch (error: any) {
          if (error.isRateLimit) {
            // Re-queue finalize
            const waitMs = error.retryAfterMs || (error.retryAfter * 1000);
            this.paused = true;
            if (this.rateLimitResumeTimer) {
              clearTimeout(this.rateLimitResumeTimer);
            }
            this.rateLimitResumeTimer = setTimeout(async () => {
              this.paused = false;
              try {
                await finalizeUpload(uploadId!);
                StorageService.delete(uploadId!);
              } catch (e) {
                console.error("Finalize failed after retry:", e);
              }
            }, waitMs);
            return;
          }
          throw error;
        }
      }
    };

    // queue unfinished chunks
    for (let i = uploadedChunks; i < totalChunks; i++) {
      this.queue.push(() => processChunk(i));
    }

    this.runQueue();
  }

  private runQueue() {
    if (this.paused || this.cancelled) return;

    while (this.active < this.maxParallel && this.queue.length > 0) {
      const task = this.queue.shift()!;
      this.active++;

      task()
        .catch((err) => {
          // Only log non-rate-limit errors
          if (!err.isRateLimit) {
            console.error("Upload error:", err);
          }
        })
        .finally(() => {
          this.active--;
          // Continue processing queue
          this.runQueue();
        });
    }
  }

  pause() {
    this.paused = true;
  }

  resume() {
    if (this.cancelled) return;
    this.paused = false;
    this.runQueue();
  }

  cancel(uploadId?: string) {
    this.cancelled = true;
    this.paused = true;

    if (this.rateLimitResumeTimer) {
      clearTimeout(this.rateLimitResumeTimer);
      this.rateLimitResumeTimer = null;
    }

    this.queue = [];
    this.active = 0;

    this.abortController?.abort();

    if (uploadId) {
      StorageService.delete(uploadId);
    }
  }
}
