describe("Stress Test - 100 uploads", () => {
    beforeEach(() => {
      cy.visit("http://localhost:5173/");
    });
  
    it("handles 100 concurrent uploads", () => {
      const files = Array.from({ length: 100 }).map((_, i) => ({
        fileName: `file-${i}.jpg`,
        contents: new Blob(["dummy"], { type: "image/jpeg" }),
        mimeType: "image/jpeg",
      }));
  
      cy.get('input[type="file"]').selectFile(files, { force: true });
  
      cy.contains("Start All Uploads").click();
  
      cy.contains("COMPLETED", { timeout: 120000 }).should("have.length.greaterThan", 90);
    });
  });
  