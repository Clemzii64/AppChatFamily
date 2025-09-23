const form = document.querySelector(".signup form"),
  continueBtn = form.querySelector(".button .btn-inscription input"),
  errorText = form.querySelector(".error-txt");

form.onsubmit = (e) => {
  e.preventDefault(); //preventing form from submitting (empêcher la soumission du formulaire)
};

continueBtn.onclick = () => {
  //let's start Ajax (Commençons Ajax)
  let xhr = new XMLHttpRequest(); //creating XML object (création d'un objet XML)
  xhr.open("POST", "php/signup.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        let data = xhr.response;
        if (data == "Succès") {
        } else {
          errorText.textContent = data;
          errorText.style.display = "block";
        }
      }
    }
  };
  // we have to send the form data through ajax to php (nous devons envoyer les données du formulaire via ajax à php)
  let formData = new FormData(form); //creating new formData Object (création d'un nouvel objet formData)
  xhr.send(formData); //sending the form Data to php (envoi des données du formulaire à php)
};
