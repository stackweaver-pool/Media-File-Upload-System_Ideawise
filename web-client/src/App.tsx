import React from "react";
import { BrowserRouter, Routes, Route, Link } from "react-router-dom";
import { FileDropZone } from "./components/FileDropZone";
import { UploadList } from "./components/UploadList";
import { useUploader } from "./hooks/useUploader";
import { Dashboard } from "./pages/Dashboard";

const UploadPage = () => {
  const {
    files,
    addFiles,
    startAll,
    startUpload,
    pause,
    resume,
    cancel,
  } = useUploader();

  return (
    <div style={{ maxWidth: 900, margin: "auto", padding: 30 }}>
      <h1>Media Upload (Web Client)</h1>

      {/* Navigation */}
      <div style={{ marginBottom: 20 }}>
        <Link
          to="/dashboard"
          style={{
            padding: "10px 15px",
            background: "#1976d2",
            color: "white",
            borderRadius: 4,
            textDecoration: "none",
          }}
        >
          Go to Dashboard
        </Link>
      </div>

      <FileDropZone onFiles={addFiles} />

      <button
        onClick={startAll}
        style={{
          marginTop: 20,
          padding: "10px 20px",
          fontSize: 16,
          cursor: "pointer",
        }}
      >
        Start All Uploads
      </button>

      <UploadList
        files={files}
        onPause={pause}
        onResume={resume}
        onStart={startUpload}
        onCancel={cancel}
      />
    </div>
  );
};

const App = () => {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<UploadPage />} />
        <Route path="/dashboard" element={<Dashboard />} />
      </Routes>
    </BrowserRouter>
  );
};

export default App;
