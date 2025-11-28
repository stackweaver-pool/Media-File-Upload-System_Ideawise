import React, { useEffect, useState } from "react";
import axios from "axios";
import { Card, CardContent, Typography, LinearProgress } from "@mui/material";

export const Dashboard = () => {
  const [data, setData] = useState<any>(null);

  const loadMetrics = async () => {
    const res = await axios.get("http://localhost:8000/api/monitoring/metrics");
    setData(res.data);
  };

  useEffect(() => {
    loadMetrics();
    const interval = setInterval(loadMetrics, 2000);
    return () => clearInterval(interval);
  }, []);

  if (!data) return <div style={{ padding: 20 }}>Loading metrics...</div>;

  return (
    <div style={{ display: "flex", gap: 20, padding: 20 }}>
      {/* SUCCESS RATE */}
      <Card style={{ width: 300 }}>
        <CardContent>
          <Typography variant="h6">Upload Success Rate</Typography>
          <Typography variant="h4">{data.successRate}%</Typography>
          <LinearProgress variant="determinate" value={data.successRate} />
        </CardContent>
      </Card>

      {/* ACTIVE UPLOADS */}
      <Card style={{ width: 300 }}>
        <CardContent>
          <Typography variant="h6">Active Uploads</Typography>
          <Typography variant="h4">{data.active}</Typography>
        </CardContent>
      </Card>

      {/* SYSTEM LOAD */}
      <Card style={{ width: 350 }}>
        <CardContent>
          <Typography variant="h6">System Load</Typography>
          <Typography>CPU Load: {data.systemLoad.cpu}</Typography>
          <Typography>
            Memory: {Math.round(data.systemLoad.memory / 1024 / 1024)} MB
          </Typography>
          <Typography>
            Peak Memory: {Math.round(data.systemLoad.peakMemory / 1024 / 1024)} MB
          </Typography>
        </CardContent>
      </Card>
    </div>
  );
};
