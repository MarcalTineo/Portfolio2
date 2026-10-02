document.querySelectorAll(".project").forEach((card) => {
   card.addEventListener("click", (event) => {
      console.log("Click");
      // 1. Check if the user clicked inside the carousel buttons
      if (event.target.closest(".carrousell_controls_btn")) {
         console.log("Discarded");
         return; // Stop here so the link doesn't open
      }

      // 2. Otherwise, navigate to the target URL
      const destinationUrl = card.dataset.url; // Reads data-url attribute
      if (destinationUrl) {
         window.location.href = destinationUrl;
      }
   });
});
