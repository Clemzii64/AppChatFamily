const navContainer = document.querySelector(".navchat-container");
const navTriggers = document.querySelectorAll(".navchat-trigger");
const btnPlus = function (icon) {
  icon.classList.toggle("bx-x");
};

navTriggers.forEach((trigger) =>
  trigger.addEventListener("click", toggleModal)
);
function toggleModal() {
  navContainer.classList.toggle("active3");
}
