describe("Basic Upload Flow", () => {
    beforeEach(() => {
      cy.visit("http://localhost:5173/");
    });
  
    it("uploads one file successfully", () => {
      // Create fake file
      const file = {
        fileName: "test.jpg",
        contents: new Blob(["dummy-data"], { type: "image/jpeg" }),
        mimeType: "image/jpeg",
        lastModified: Date.now(),
      };
  
      cy.get('input[type="file"]').selectFile(file, { force: true });
  
      cy.contains("Start upload").click();
  
      cy.contains("COMPLETED", { timeout: 30000 }).should("exist");
    });
  });
  