import React from "react";
import { useDropzone } from "react-dropzone";

export const FileDropZone = ({ onFiles }: { onFiles: (f: File[]) => void }) => {
  const { getRootProps, getInputProps } = useDropzone({
    multiple: true,
    maxFiles: 10,
    accept: {
      "image/*": [],
      "video/*": [],
    },
    onDrop: (accepted) => onFiles(accepted),
  });

  return (
    <div
      {...getRootProps()}
      style={{
        border: "2px dashed gray",
        padding: 40,
        textAlign: "center",
        borderRadius: 10,
        cursor: "pointer",
      }}
    >
      <input {...getInputProps()} />
      <p>Drag & Drop files here or click to select</p>
    </div>
  );
};
