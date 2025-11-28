import { useState, useCallback, useRef } from "react";
import type { LocalFile } from "../types";
import { v4 as uuid } from "uuid";
import { UploadManager } from "../services/UploadManager";
import { StorageService } from "../services/StorageService";

export const useUploader = () => {
  const [files, setFiles] = useState<LocalFile[]>([]);

  const uploadManagerRef = useRef(new UploadManager());
  const uploadManager = uploadManagerRef.current;

  const addFiles = useCallback((incoming: File[]) => {
    const normalized: LocalFile[] = incoming.map((file) => ({
      id: uuid(),
      file,
      previewUrl: URL.createObjectURL(file),
      status: "pending",
      progress: 0,
      uploadedChunks: 0,
      totalChunks: Math.ceil(file.size / (1024 * 1024)),
    }));
    setFiles((prev) => [...prev, ...normalized]);
  }, []);

  const startUpload = async (fileItem: LocalFile) => {
    fileItem.status = "uploading";
    setFiles([...files]);

    try {
      await uploadManager.start(fileItem, (progress) => {
        fileItem.progress = progress;
        fileItem.status = progress >= 100 ? "completed" : "uploading";
        setFiles([...files]);
        
        // Save to history when completed
        if (progress >= 100 && fileItem.uploadId) {
          StorageService.saveHistory({
            uploadId: fileItem.uploadId,
            filename: fileItem.file.name,
            size: fileItem.file.size,
            mimeType: fileItem.file.type,
            completedAt: new Date().toISOString(),
          });
        }
      });

    } catch (err: any) {
      let errorMessage = "Upload failed";
      
      if (err?.isRateLimit) {
        errorMessage = `Rate limit exceeded. Please wait ${err.retryAfter || 60} seconds.`;
        fileItem.lastError = errorMessage;
        fileItem.status = "rate-limited";
      } else if (err?.response?.data?.category === "file_validation") {
        errorMessage = err.response.data.message || "File validation failed";
        fileItem.lastError = errorMessage;
        fileItem.status = "error";
      } else if (err?.response?.data?.category === "network") {
        errorMessage = "Network error. Please check your connection.";
        fileItem.lastError = errorMessage;
        fileItem.status = "error";
      } else {
        errorMessage = err?.message || "Upload failed";
        fileItem.lastError = errorMessage;
        fileItem.status = "error";
      }
      
      setFiles([...files]);
      throw err; // Re-throw for notification system
    }
  };

  const startAll = async () => {
    // Stagger file uploads to avoid hitting rate limits
    const pendingFiles = files.filter((f) => f.status === "pending" || f.status === "error");
    
    // Process files with a small delay between each to avoid rate limits
    for (let i = 0; i < pendingFiles.length; i++) {
      if (i > 0) {
        // Wait 100ms between each file initiate to spread out requests
        await new Promise((resolve) => setTimeout(resolve, 100));
      }
      startUpload(pendingFiles[i]).catch((err) => {
        console.error(`Failed to start upload for ${pendingFiles[i].file.name}:`, err);
      });
    }
  };

  const pause = (fileItem: LocalFile) => {
    uploadManager.pause();
    fileItem.status = "paused";
    setFiles([...files]);
  };

  const resume = (fileItem: LocalFile) => {
    uploadManager.resume();
    fileItem.status = "uploading";
    startUpload(fileItem);
  };

  const cancel = (fileItem: LocalFile) => {
    uploadManager.cancel(fileItem.uploadId);
    setFiles((prev) => prev.filter((f) => f.id !== fileItem.id));
  };

  return {
    files,
    addFiles,
    startAll,
    startUpload,
    pause,
    resume,
    cancel,
  };
};
