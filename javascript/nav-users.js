const navContainer = document.querySelector(".nav-container");
const navTriggers = document.querySelectorAll(".nav-trigger");
const btnPlus = function (icon) {
  icon.classList.toggle("bx-x");
};

navTriggers.forEach((trigger) =>
  trigger.addEventListener("click", toggleModal)
);
function toggleModal() {
  navContainer.classList.toggle("active2");
}
