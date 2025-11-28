export class Chunker {
  private file: File;
  private chunkSize: number;

  constructor(file: File, chunkSize = 1024 * 1024) {
    this.file = file;
    this.chunkSize = chunkSize;
  }

  getTotalChunks() {
    return Math.ceil(this.file.size / this.chunkSize);
  }

  getChunk(index: number): Blob {
    const start = index * this.chunkSize;
    const end = Math.min(start + this.chunkSize, this.file.size);
    return this.file.slice(start, end);
  }
}
