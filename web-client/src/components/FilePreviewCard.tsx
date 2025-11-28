import React from "react";
import {
  LinearProgress,
  IconButton,
  Card,
  CardContent,
  Tooltip,
} from "@mui/material";
import PauseIcon from "@mui/icons-material/Pause";
import PlayArrowIcon from "@mui/icons-material/PlayArrow";
import CancelIcon from "@mui/icons-material/Cancel";
import CloudUploadIcon from "@mui/icons-material/CloudUpload";

export const FilePreviewCard = ({
  item,
  onPause,
  onResume,
  onStart,
  onCancel,
}: any) => {
  return (
    <Card>
      <CardContent>
        <div style={{ display: "flex", alignItems: "center" }}>
          <img
            src={item.previewUrl}
            width={80}
            height={80}
            style={{ objectFit: "cover", borderRadius: 8 }}
          />

          <div style={{ marginLeft: 20, flex: 1 }}>
            <div style={{ fontWeight: 600 }}>{item.file.name}</div>

            <LinearProgress
              variant="determinate"
              value={item.progress}
              style={{ marginTop: 10 }}
            />
          </div>

          {/* ACTION BUTTONS */}
          {item.status === "pending" && (
            <Tooltip title="Start upload">
              <IconButton onClick={onStart}>
                <CloudUploadIcon />
              </IconButton>
            </Tooltip>
          )}

          {item.status === "uploading" && (
            <Tooltip title="Pause">
              <IconButton onClick={onPause}>
                <PauseIcon />
              </IconButton>
            </Tooltip>
          )}

          {item.status === "paused" && (
            <Tooltip title="Resume">
              <IconButton onClick={onResume}>
                <PlayArrowIcon />
              </IconButton>
            </Tooltip>
          )}

          <Tooltip title="Cancel">
            <IconButton onClick={onCancel}>
              <CancelIcon />
            </IconButton>
          </Tooltip>
        </div>
      </CardContent>
    </Card>
  );
};
