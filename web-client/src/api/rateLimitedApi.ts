import axios from "axios";

export const api = axios.create({
  baseURL: "http://localhost:8000/api/uploads",
  timeout: 30000,
});

api.interceptors.response.use(
  (res) => res,
  async (err) => {
    if (err.response?.status === 429) {
      // Retry-After header is in seconds, convert to milliseconds
      const retryAfterSeconds = parseInt(err.response.headers["retry-after"] || "60", 10);
      
      return Promise.reject({
        isRateLimit: true,
        retryAfter: retryAfterSeconds, // Keep in seconds for clarity
        retryAfterMs: retryAfterSeconds * 1000, // Milliseconds for setTimeout
      });
    }
    return Promise.reject(err);
  }
);

export default api;
