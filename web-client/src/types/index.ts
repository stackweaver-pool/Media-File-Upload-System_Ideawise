export interface LocalFile {
  id: string;                     // UUID for UI tracking
  file: File;                     // Actual browser File object
  previewUrl: string;             // URL.createObjectURL for thumbnail

  status: "pending" | "uploading" | "paused" | "completed" | "error" | "rate-limited";

  progress: number;               // Percent (0–100)

  uploadedChunks: number;         // For resume
  totalChunks: number;            // Pre-calculated based on file.size

  uploadId?: string;              // Given by backend during initiate
  lastError?: string;             // For UI error messages
}
