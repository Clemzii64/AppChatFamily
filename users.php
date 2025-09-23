<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="users.css" />
  <link rel="stylesheet" href="gradientColors.css" />
  <link
    href="https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css"
    rel="stylesheet" />
  <link
    href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css"
    rel="stylesheet" />
  <title>Utilisateur</title>
</head>
<!-------------------- Corps de page -------------------->

<body>
  <main>
    <!-------------------- Container utilisateur -------------------->
    <container class="container">
      <!-------------------- Section nav profil -------------------->
      <section class="nav-user">
        <header>
          <div class="content">
            <div class="details">
              <span>Audrey Petit</span>
              <p>En ligne</p>
            </div>

            <div class="border-img">
              <img
                src="/profil/Capture d'écran 2025-09-19 165937.png"
                alt="" />
            </div>
          </div>
        </header>
      </section>

      <!-------------------- Section list des conversations -------------------->
      <section class="list-users">
        <!-------------------- Box list de conversation -------------------->
        <div class="users-list">
          <!-- Archivées -->
          <a class="box-archive" href="#">
            <i class="bxd bx-archive"></i>
            <h2>Archivées</h2>
          </a>

          <!-- user 1 -->
          <a class="user-box" href="#">
            <div class="content">
              <img
                src="/profil/Capture d'écran 2025-09-19 165937.png"
                alt="" />
              <div class="details">
                <span>Audrey Petit</span>
                <p>Ceci est un message de test</p>
              </div>
            </div>
            <div class="status-dot">
              <i class="bxr bx-radio-circle-marked"></i>
            </div>
          </a>

          <!-- user 2 -->
          <a class="user-box" href="#">
            <div class="content">
              <img
                src="/profil/Capture d'écran 2025-09-19 165937.png"
                alt="" />
              <div class="details">
                <span>Audrey Petit</span>
                <p>Ceci est un message de test</p>
              </div>
            </div>
            <div class="status-dot">
              <i class="bxr bx-radio-circle-marked"></i>
            </div>
          </a>

          <!-- user 3 -->
          <a class="user-box" href="#">
            <div class="content">
              <img
                src="/profil/Capture d'écran 2025-09-19 165937.png"
                alt="" />
              <div class="details">
                <span>Audrey Petit</span>
                <p>Ceci est un message de test</p>
              </div>
            </div>
            <div class="status-dot">
              <i class="bxr bx-radio-circle-marked"></i>
            </div>
          </a>
        </div>
      </section>
    </container>
  </main>
  <!-------------------- Section nav footer -------------------->
  <section class="nav-footer">
    <div class="parametre">
      <a class="btn-parametre parametre-trigger" title="Paramètres"><i class="bxr bx-gear"></i>
      </a>
    </div>
    <div class="search">
      <div class="search-box">
        <button class="btn-loop" title="Rechercher">
          <i class="bxr bx-search-big"></i>
        </button>
        <input type="text" placeholder="Recherche..." />
        <i class="bxr bx-microphone micro"></i>
      </div>

      <button class="nav-plus nav-trigger" title="Plus d'options ">
        <i class="bxr bx-plus" onclick="btnPlus(this)"></i>
      </button>
    </div>
  </section>
  <!-------------------- Fenêtre Parametre utilisateur -------------------->
  <div class="parametre-container">
    <div class="box-parametre">
      <div class="header-parametre">
        <button
          class="close-parametre parametre-trigger"
          title="Fermer les paramètres">
          <i class="bxr bx-chevron-left"></i>
        </button>
        <h1>Paramètres</h1>
      </div>
      <!----- Compte ----->
      <div class="profil-compte">
        <a>
          <img src="/profil/Capture d'écran 2025-09-19 165937.png" alt="" />
          <div class="details-profil">
            <span>Audrey Petit</span>
            <p>Compte</p>
          </div>
        </a>
      </div>

      <!----- box 1 ----->
      <div class="box-1">
        <!-- Compte -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-user"></i>
            <h2>Compte</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Appareils connectés -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-desktop"></i>
            <h2>Appareils connectés</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Stockage et données-->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-chart-stacked-columns"></i>
            <h2>Stockage et données</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Confidentialité -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-lock-keyhole-open"></i>
            <h2>Confidentialité</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
      </div>

      <!-- box 2 -->
      <div class="box-2">
        <!-- Discussions -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-message-circle-detail"></i>
            <h2>Discussions</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Notifications -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-message-circle-notification"></i>
            <h2>Notifications</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Aide et commentaires -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-help-circle"></i>
            <h2>Aide et commentaires</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Jeux -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-joystick"></i>
            <h2>Mes jeux</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
      </div>

      <!-- box 3 -->
      <div class="box-3">
        <!-- À propos -->
        <a href="#">
          <div class="icon-para">
            <i class="bxr bx-info-circle"></i>
            <h2>À propos</h2>
          </div>
          <i class="bxr bx-chevron-right"></i>
        </a>
        <hr />
        <!-- Déconnexion -->
        <a href="#" class="logout">
          <div class="icon-para">
            <i class="bxr bx-arrow-out-left-square-half"></i>
            <h2>Déconnexion</h2>
          </div>
        </a>
      </div>
    </div>
  </div>

  <!-------------------- Fenêtre plus nav utilisateur -------------------->
  <div class="nav-container">
    <div class="box-nav">
      <a class="select-nav" href="#">Nouvelle discussion
        <i class="bxr bx-message-circle-plus"></i>
      </a>

      <a class="select-nav" href="#">Appel vocal
        <i class="bxr bx-phone"></i>
      </a>

      <a class="select-nav" href="#">Appel vidéo
        <i class="bxr bx-webcam"></i>
      </a>

      <a class="select-nav" href="#">Groupes
        <i class="bxr bx-community"></i>
      </a>

      <a class="select-nav" href="#">Jeux
        <i class="bxr bx-joystick"></i>
      </a>
    </div>
  </div>

  <!-------------------- Javascript -------------------->
  <script src="javascript/parametre.js"></script>
  <script src="javascript/nav-users.js"></script>
  <script src="javascript/users.js"></script>
</body>

</html>