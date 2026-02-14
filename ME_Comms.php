<?php
require __DIR__ . '/../../config.php';
require __DIR__ . "/../../includes/CSRF.php"
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" lang="fr" />
  <meta name="csrf_token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="/Universes/ME/CSS/MEstyle.css" />
  <script defer src="/Common/JS/script.js"></script>
  <script>
    const userId = <?= $_SESSION['user']['user_id'] ?>;
    const username = "<?= htmlspecialchars($_SESSION['user']['username']) ?>";
  </script>
  <title>Comms</title>
</head>

<body>
  <header>
    <a href="/index.html"><img id="main" src="/Universes/ME/img/MELogo.png" alt="" /></a>
    <h1 id="titre"></h1>
    <img src="/Universes/ME/icons/MEmenu-burger.svg" id="btnburger" alt="" />

    <nav id="menuburger">
      <a href="/Universes/ME/ME_Main.html" class="menu-link" alt="">Accueil</a>
      <a href="/Universes/ME/ME_Codex.html" class="menu-link">Codex</a>
      <a href="/Universes/ME/ME_Comms.php" class="menu-link selected">Comms</a>
      <a href="/Universes/ME/ME_Timeline.html" class="menu-link">Timeline</a>
      <a href="/Universes/ME/ME_Groupe.html" class="menu-link">Squad</a>
      <a href="/api/user.php" class="menu-link">Compte</a>

    </nav>
  </header>

  <main class="comms">
    <article id="dateSelected"></article>

    <article id="voteResults"></article>

    <article class="pollChoices">
      <h2>Disponibilités</h2>
      <p id="pollMonth"></p>
      <div id="dates"></div>
      <button type="submit" id="Votesubmit">Voter</button>
    </article>



    </section>
    <article class="forum">
      <h1>Extranet Private Messaging</h1>
      <h3>Priority: Extreme</h3>
      <br />
      <div id="chatbox"></div>

      <form id="chatmsg">
        <textarea id="message" placeholder="Écris ton message..." rows="3" style="width:100%;"></textarea>
        <button type="submit">Envoyer</button>
      </form>
    </article>
    <img src="/Universes/ME/img/gvafujbljag61.jpg" id="Normandy" alt="" />

  </main>




  <footer class="footer">
    COPYRIGHT Renaud Lottiaux<br />
    COPYRIGHT Bioware <br />
  </footer>
</body>

</html>