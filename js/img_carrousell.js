/** @format */

//-----------------------------------------------------------
// Aquest script ha de cridar-se en mode "defer" desde l'HTML
// per assegurar que el DOM s'ha carregat.
//-----------------------------------------------------------

let wrappers = [];
wrappers = document.getElementsByClassName("carrousell_wrapper");

for (const element of wrappers) {
   let boxes = element.getElementsByClassName("carrousell_img");
   let row = element.getElementsByClassName("carrousell_row")[0];
   let next = element.getElementsByClassName("carrousell_next")[0];
   let prev = element.getElementsByClassName("carrousell_prev")[0];

   for (const box of boxes) {
      9;
      box.style.flex = "0 0 " + element.offsetWidth + "px";
   }

   row.style.left = "0px";
   next.addEventListener("click", () => {
      let currentPosition = parseFloat(row.style.left); //Get current position

      //check for overflow to limit next and previous movement.
      if (currentPosition > (boxes.length - 1) * -element.offsetWidth) {
         let computedPosition = currentPosition - element.offsetWidth; //get final position

         //animate the row of images
         row.animate([{ left: currentPosition + "px" }, { left: computedPosition + "px" }], {
            duration: 500,
            easing: "ease-out", // Use a predefined easing function
            fill: "forwards", // Keeps the element at the end state
         });
         row.style.left = computedPosition + "px";
      }
   });

   prev.addEventListener("click", () => {
      let currentPosition = parseFloat(row.style.left); //Get current position

      if (currentPosition < 0) {
         let computedPosition = currentPosition + element.offsetWidth; //get final position

         //using animate function
         row.animate([{ left: currentPosition + "px" }, { left: computedPosition + "px" }], {
            duration: 500,
            easing: "ease-out", // Use a predefined easing function
            fill: "forwards", // Keeps the element at the end state
         });
         row.style.left = computedPosition + "px";
      }
   });
}
