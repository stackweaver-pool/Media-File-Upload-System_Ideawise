import React from "react";
import type  {LocalFile} from "../types";
import { FilePreviewCard } from "./FilePreviewCard";
import { formatBytes } from "../utils/formatBytes";

interface Props {
  files: LocalFile[];
  onPause: (f: LocalFile) => void;
  onResume: (f: LocalFile) => void;
  onStart: (f: LocalFile) => void;
  onCancel: (f: LocalFile) => void;
}

export const UploadList: React.FC<Props> = ({
  files,
  onPause,
  onResume,
  onStart,
  onCancel,
}) => {
  return (
    <div style={{ marginTop: 20 }}>
      {files.map((f) => (
        <div key={f.id} style={{ marginBottom: 15 }}>
          <FilePreviewCard
            item={f}
            onPause={() => onPause(f)}
            onResume={() => onResume(f)}
            onStart={() => onStart(f)}
            onCancel={() => onCancel(f)}
          />

          <div style={{ marginTop: 6, opacity: 0.7 }}>
            {formatBytes(f.file.size)} • {f.status.toUpperCase()}
          </div>
        </div>
      ))}
    </div>
  );
};
