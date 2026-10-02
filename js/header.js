/** @format */

//TO DO: On window size change: readjust marker positions.

let hoverMarker;
let sectionMarker;
let header = document.getElementsByTagName("header")[0];

const Section = {
   aboutMe: 0,
   projects: 1,
   technologies: 2,
   education: 3,
   contact: 4,
};

let buttons = [];
let sections = [];

//function HeaderSetUp() {
buttons[Section.aboutMe] = document.getElementById("nav_aboutme");
buttons[Section.projects] = document.getElementById("nav_projects");
buttons[Section.technologies] = document.getElementById("nav_technologies");
buttons[Section.education] = document.getElementById("nav_education");
buttons[Section.contact] = document.getElementById("nav_contact");

sections[Section.aboutMe] = document.getElementById("landing");
sections[Section.projects] = document.getElementById("projects");
sections[Section.technologies] = document.getElementById("technologies");
sections[Section.education] = document.getElementById("education");
sections[Section.contact] = document.getElementById("contact");

hoverMarker = document.getElementById("hover_marker");
sectionMarker = document.getElementById("section_marker");
// header = $("header");
header = document.getElementsByTagName("nav")[0];

buttons.forEach((button) => {
   button.onmouseenter = function () {
      hoverMarker.style.left = button.getBoundingClientRect().x + "px";
      hoverMarker.style.width = button.getBoundingClientRect().width + "px";
      hoverMarker.style.top = button.getBoundingClientRect().y - 7 + "px";
   };

   button.onclick = function () {
      sectionMarker.style.left = button.getBoundingClientRect().x + "px";
      sectionMarker.style.width = button.getBoundingClientRect().width + "px";
      sectionMarker.style.top = button.getBoundingClientRect().y - 5 + "px";
   };
});

header.onmouseenter = function () {
   hoverMarker.style.visibility = "visible";
   hoverMarker.style.transform = "ScaleX(1)";
};
header.onmouseleave = function () {
   hoverMarker.style.visibility = "hidden";
   hoverMarker.style.transform = "ScaleX(0)";
};

SectionMarketSetUp();
for (let i = 0; i < sections.length; i++) {
   sections[i].onmouseenter = function () {
      let sectionButton = buttons[i];
      sectionMarker.style.left = sectionButton.getBoundingClientRect().x + "px";
      sectionMarker.style.width = sectionButton.getBoundingClientRect().width + "px";
      sectionMarker.style.top = sectionButton.getBoundingClientRect().y - 5 + "px";
   };
}
//}

function SectionMarketSetUp() {
   let sectionButton = buttons[0];
   sectionMarker.style.left = sectionButton.getBoundingClientRect().x + "px";
   sectionMarker.style.width = sectionButton.getBoundingClientRect().width + "px";
   sectionMarker.style.top = sectionButton.getBoundingClientRect().y - 5 + "px";
   sectionMarker.style.transition = "300ms";
}
