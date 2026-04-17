
(function () {
  class SimpleZipReader {
    constructor(arrayBuffer) {
      this.buffer = arrayBuffer;
      this.view = new DataView(arrayBuffer);
      this.files = new Map();
    }

    async load() {
      const eocdOffset = this.findEOCD();
      if (eocdOffset < 0) {
        throw new Error("ZIP end of central directory not found.");
      }

      const centralDirSize = this.view.getUint32(eocdOffset + 12, true);
      const centralDirOffset = this.view.getUint32(eocdOffset + 16, true);

      let ptr = centralDirOffset;
      const centralDirEnd = centralDirOffset + centralDirSize;

      while (ptr < centralDirEnd) {
        const sig = this.view.getUint32(ptr, true);
        if (sig !== 0x02014b50) {
          throw new Error("Invalid central directory record.");
        }

        const compression = this.view.getUint16(ptr + 10, true);
        const compressedSize = this.view.getUint32(ptr + 20, true);
        const uncompressedSize = this.view.getUint32(ptr + 24, true);
        const fileNameLength = this.view.getUint16(ptr + 28, true);
        const extraLength = this.view.getUint16(ptr + 30, true);
        const commentLength = this.view.getUint16(ptr + 32, true);
        const localHeaderOffset = this.view.getUint32(ptr + 42, true);

        const fileName = this.readString(ptr + 46, fileNameLength);
        this.files.set(fileName, {
          fileName,
          compression,
          compressedSize,
          uncompressedSize,
          localHeaderOffset
        });

        ptr += 46 + fileNameLength + extraLength + commentLength;
      }
      return this;
    }

    findEOCD() {
      const minOffset = Math.max(0, this.buffer.byteLength - 65557);
      for (let i = this.buffer.byteLength - 22; i >= minOffset; i--) {
        if (this.view.getUint32(i, true) === 0x06054b50) {
          return i;
        }
      }
      return -1;
    }

    readString(offset, length) {
      const bytes = new Uint8Array(this.buffer, offset, length);
      return new TextDecoder("utf-8").decode(bytes);
    }

    listFiles() {
      return Array.from(this.files.keys());
    }

    has(path) {
      return this.files.has(path);
    }

    async getBytes(path) {
      const meta = this.files.get(path);
      if (!meta) {
        throw new Error("ZIP entry not found: " + path);
      }

      const localSig = this.view.getUint32(meta.localHeaderOffset, true);
      if (localSig !== 0x04034b50) {
        throw new Error("Invalid local file header for " + path);
      }

      const fileNameLength = this.view.getUint16(meta.localHeaderOffset + 26, true);
      const extraLength = this.view.getUint16(meta.localHeaderOffset + 28, true);
      const dataStart = meta.localHeaderOffset + 30 + fileNameLength + extraLength;
      const compressed = new Uint8Array(this.buffer.slice(dataStart, dataStart + meta.compressedSize));

      if (meta.compression === 0) {
        return compressed;
      }

      if (meta.compression === 8) {
        if (typeof DecompressionStream === "undefined") {
          throw new Error("This browser does not support DecompressionStream for direct local PPTX inflation.");
        }
        const ds = new DecompressionStream("deflate-raw");
        const decompressedStream = new Blob([compressed]).stream().pipeThrough(ds);
        const response = new Response(decompressedStream);
        return new Uint8Array(await response.arrayBuffer());
      }

      throw new Error("Unsupported ZIP compression method: " + meta.compression + " for " + path);
    }

    async getText(path) {
      const bytes = await this.getBytes(path);
      return new TextDecoder("utf-8").decode(bytes);
    }

    async getBlobUrl(path) {
      const bytes = await this.getBytes(path);
      const blob = new Blob([bytes], { type: this.inferMimeType(path) });
      return URL.createObjectURL(blob);
    }

    inferMimeType(path) {
      const lower = path.toLowerCase();
      if (lower.endsWith(".png")) return "image/png";
      if (lower.endsWith(".jpg") || lower.endsWith(".jpeg")) return "image/jpeg";
      if (lower.endsWith(".gif")) return "image/gif";
      if (lower.endsWith(".svg")) return "image/svg+xml";
      if (lower.endsWith(".xml")) return "application/xml";
      return "application/octet-stream";
    }
  }

  window.SimpleZipReader = SimpleZipReader;
})();
