const parametreContainer = document.querySelector(".parametre-container");
const parametreTriggers = document.querySelectorAll(".parametre-trigger");

parametreTriggers.forEach((trigger) =>
  trigger.addEventListener("click", toggleModal)
);
function toggleModal() {
  parametreContainer.classList.toggle("active1");
}
