import api from "./rateLimitedApi";

export const initiateUpload = async (file: File) => {
  const res = await api.post("/initiate", {
    filename: file.name,
    sizeBytes: file.size,
    mimeType: file.type,
  });
  return res.data;
};

export const uploadChunk = async (
  uploadId: string,
  index: number,
  chunk: Blob,
  controller?: AbortController
) => {
  try {
    return await api.post(
      `/${uploadId}/chunk?index=${index}`,
      chunk,
      {
        headers: { "Content-Type": "application/octet-stream" },
        signal: controller?.signal,
      }
    );
  } catch (error: any) {
    if (error?.response?.status === 429) {
      return Promise.reject({
        isRateLimit: true,
        retryAfter:
          parseInt(error.response.headers["retry-after"] || "2") * 1000,
      });
    }
    throw error;
  }
};

export const finalizeUpload = async (uploadId: string) =>
  api.post(`/${uploadId}/finalize`);
