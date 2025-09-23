<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="gradientColors.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

  <title>Connexion</title>
</head>
<!-------------------- Corps de page -------------------->

<body>
  <main>
    <!-------------------- Container Inscription -------------------->
    <container class="container">
      <!-------------------- Formulaire de connexion -------------------->
      <section class="form login">
        <!-------------------- Box Titre -------------------->
        <header>
          <h1>ChatFamily</h1>
        </header>

        <!-------------------- Box formulaire -------------------->
        <form action="#">
          <div class="error-txt">Ceci est un message d'erreur !</div>

          <!-- Email -->
          <div class="field input">
            <input
              type="text"
              placeholder="Entrez votre E-mail"
              title="First Name" />
          </div>
          <!-- Mot de passe -->
          <div class="field input">
            <input
              type="password"
              placeholder="Entrez votre mot de passe"
              title="First Name" />
            <i class="fa-solid fa-eye"></i>
            <label for=""><a href="#">Mot de passe oublié ?</a></label>
          </div>

          <!-- Bouton connexion -->
          <div class="field button">
            <div class="btn-inscription">
              <input type="submit" value="Connexion" />
            </div>
          </div>
        </form>

        <!-------------------- Box lien -------------------->
        <div class="link">
          Pas encore inscrit ? <a href="/index.html">Inscrivez-vous</a>
        </div>
      </section>
    </container>
  </main>

  <!-------------------- Liens Javascript -------------------->
  <script src="javascript/pass-show-hide.js"></script>
</body>

</html>