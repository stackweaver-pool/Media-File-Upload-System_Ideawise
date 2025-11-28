describe("Upload With Network Errors", () => {
    beforeEach(() => {
      cy.visit("http://localhost:5173/");
    });
  
    it("handles chunk failures and retries", () => {
      // Intercept chunk uploads
      cy.intercept("POST", "/api/uploads/*/chunk*", (req) => {
        if (Math.random() < 0.4) {
          req.reply({ statusCode: 500 });
        } else {
          req.reply({ statusCode: 200, body: { ok: true } });
        }
      }).as("chunk");
  
      const file = {
        fileName: "broken.jpg",
        contents: new Blob(["dummy-failure"], { type: "image/jpeg" }),
        mimeType: "image/jpeg",
      };
  
      cy.get('input[type="file"]').selectFile(file, { force: true });
  
      cy.contains("Start upload").click();
  
      cy.contains("COMPLETED", { timeout: 60000 }).should("exist");
    });
  });
  