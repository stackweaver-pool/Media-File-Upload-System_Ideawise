export class StorageService {
  static saveState(uploadId: string, data: any) {
    localStorage.setItem(`upload_${uploadId}`, JSON.stringify(data));
  }

  static loadState(uploadId: string) {
    const raw = localStorage.getItem(`upload_${uploadId}`);
    return raw ? JSON.parse(raw) : null;
  }

  static delete(uploadId: string) {
    localStorage.removeItem(`upload_${uploadId}`);
  }

  static saveHistory(entry: any) {
    const list = JSON.parse(localStorage.getItem("upload_history") || "[]");
    list.push(entry);
    localStorage.setItem("upload_history", JSON.stringify(list));
  }
}
