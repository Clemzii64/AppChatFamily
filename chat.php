<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="chat.css" />
  <link rel="stylesheet" href="gradientColors.css" />
  <link
    href="https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css"
    rel="stylesheet" />
  <link
    href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css"
    rel="stylesheet" />
  <title>Chat</title>
</head>
<!-------------------- Corps de page -------------------->

<body>
  <main>
    <!-------------------- Container utilisateur -------------------->
    <container class="container">
      <!-------------------- Section nav profil -------------------->
      <section class="nav-user">
        <header>
          <div class="btn-nav">
            <div class="retour">
              <a href="/users.html" class="back-icon" title="Retour"><i class="bxr bx-chevron-left"></i>
                <span class="sr-only"></span></a>
            </div>

            <div class="visio">
              <a href="#" class="face-visio" title="FaceTime"><i class="bxr bx-webcam"></i> <span class="sr-only"></span></a>
            </div>
          </div>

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

      <!-------------------- Section chat des conversations -------------------->
      <section class="chat-box">
        <!-------------------- Box chat de conversation -------------------->
        <!-- user outgoing -->
        <div class="chat outgoing">
          <div class="details">
            <p>Hey, comment vas tu ??</p>
          </div>
        </div>
        <!-- user incoming -->
        <div class="chat incoming">
          <img src="/profil/Capture d'écran 2025-09-19 165937.png" alt="" />
          <div class="details">
            <p>Super et toi ?</p>
          </div>
        </div>

      </section>

      <!-------------------- Section nav envoi message footer -------------------->
      <section class="nav-footer">
        <div class="box-message">
          <button
            class="navchat-plus navchat-trigger"
            title="Plus d'options ">
            <i class="bxr bx-plus" onclick="btnPlus(this)"></i>
          </button>

          <form action="#" class="typing-area">
            <i class="bxr bx-microphone micro"></i>

            <input type="text" placeholder="Message..." />
            <button type="submit" class="btn-envoie" title="envoi">
              <i class="bxr bx-paper-plane"></i>
            </button>
          </form>
        </div>
      </section>
    </container>
  </main>
  <!-------------------- Fenêtre plus nav chat utilisateur -------------------->
  <div class="navchat-container">
    <div class="box-navchat">
      <a class="select-navchat" href="#">
        <i class="bx bxs-camera-alt" style="color: #383838"></i>
      </a>

      <a class="select-navchat" href="#">
        <i class="bx bxs-images" style="color: #0c8eff"></i>
      </a>

      <a class="select-navchat" href="#">
        <i class="bx bxs-file-detail" style="color: #ebcc95"></i>
      </a>

      <a class="select-navchat" href="#">
        <i class="bx bx-calendar-alt" style="color: #e81b1b"></i>
      </a>

      <a class="select-navchat" href="#">
        <i class="bx bx-contact-book" style="color: #646464"></i>
      </a>
    </div>
  </div>

  <!-------------------- Javascript -------------------->
  <script src="javascript/nav-chat.js"></script>
</body>

</html>