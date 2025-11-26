import { defineConfig } from "cypress";

export default defineConfig({
  video: true,
  screenshotOnRunFailure: true,

  env: {
    apiUrl: "http://localhost:8000/api/uploads",
    frontendUrl: "http://localhost:5173",
    maxUploadWait: 300000, // 5 minutes
  },

  retries: {
    runMode: 2,
    openMode: 0,
  },

  defaultCommandTimeout: 30000,
  requestTimeout: 30000,
  responseTimeout: 30000,

  e2e: {
    baseUrl: "http://localhost:5173",

    setupNodeEvents(on, config) {
      // Add test hooks here if needed (network mocking, logs, etc.)
    },
  },
});
