<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="gradientColors.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
  <link
    href="https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css"
    rel="stylesheet" />
  <link
    href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css"
    rel="stylesheet" />

  <title>Inscription</title>
</head>

<body>
  <!-------------------- Loader de chargement -------------------->
  <div class="loader">
    <span class="lettre">C</span>
    <span class="lettre">h</span>
    <span class="lettre">a</span>
    <span class="lettre">t</span>
    <span class="lettre">F</span>
    <span class="lettre">a</span>
    <span class="lettre">m</span>
    <span class="lettre">i</span>
    <span class="lettre">l</span>
    <span class="lettre">y</span>
  </div>
  <!-------------------- Corps de page -------------------->
  <main>
    <!-------------------- Container Inscription -------------------->
    <container class="container">
      <!-------------------- Formulaire d'inscription -------------------->
      <section class="form signup">
        <!-------------------- Box Titre -------------------->
        <header>
          <h1>ChatFamily</h1>
          <h3>
            Incrivez-vous pour partager au quotidien vos nouvelles, vos photos
            et vos moments forts en toute simplicité.
          </h3>
        </header>
        <!-------------------- Box formulaire -------------------->
        <form action="#" enctype="multipart/form-data">
          <div class="error-txt"></div>
          <div class="name-details">
            <!-- Prénom -->
            <div class="field input">
              <input
                type="text" name="Pname"
                placeholder="Votre prénom"
                title="Votre prénom" required />
            </div>
            <!-- Nom -->
            <div class="field input">
              <input type="text" name="Nname" placeholder="Votre Nom" title="Votre Nom" required />
            </div>
          </div>
          <!-- Email -->
          <div class="field input">
            <input
              type="text" name="email"
              placeholder="Entrez votre e-mail"
              title="Entrez votre e-mail" required />
          </div>
          <!-- Mot de passe -->
          <div class="field input">
            <input
              type="password" name="password"
              placeholder="Entrez un mot de passe"
              title="Entrez un mot de passe" required />
            <i class="fa-solid fa-eye"></i>
          </div>
          <!-- Sélectionner une photo de profil -->
          <div class="field image">
            <label for="imglogo" title="Ajoutez votre plus belle photo de profil">
              <i class='bxr  bx-image-plus'></i>
            </label>
            <input type="file" name="image" id="imglogo" required />
          </div>
          <!-- Bouton inscription -->
          <div class="field button">
            <div class="btn-inscription">
              <input type="submit" value="s'inscrire" />
            </div>
          </div>
        </form>

        <!-------------------- Box info -------------------->
        <div class="info-inscript">
          <p>
            En vous inscrivant, vous acceptez nos
            <a href="#">Conditions générales.</a>
            Découvrez comment nous recueillons, utilisons et partageons vos
            données en lisant notre
            <a href="#">Politique de confidentialité</a> et comment nous
            utilisons les cookies et autres technologies similaires en
            consultant notre
            <a href="#">Politique d'utilisation des cookies.</a>
          </p>
        </div>
        <!-------------------- Box lien -------------------->
        <div class="link">
          Déjà inscrit ? <a href="/login.html">Se connecter</a>
        </div>
      </section>
    </container>
  </main>

  <!-------------------- Liens Javascript -------------------->
  <script src="javascript/pass-show-hide.js"></script>
  <script src="javascript/loader.js"></script>
  <script src="javascript/signup.js"></script>
</body>

</html>