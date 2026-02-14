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
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/Universes/SW/CSS/SWstyle.css" />
  <script defer src="/Common/JS/script.js"></script>
  <script>
    const userId = <?= $_SESSION['user']['user_id'] ?>;
    const username = "<?= htmlspecialchars($_SESSION['user']['username']) ?>";
  </script>
  <title>Commlink</title>
</head>

<body>
  <header>
    <a href="/index.html"><img id="logo" src="/Universes/SW/img/Star_Wars_Logo.png" alt="" /></a>
    <h1 id="titre"></h1>

    <nav id="menuburger">
      <a href="/Universes/SW/SW_Main.html" class="menu-link" alt="">Accueil</a>
      <a href="/Universes/SW/SW_Data.html" class="menu-link">Data</a>
      <a href="/Universes/SW/SW_Link.php" class="menu-link selected">Commlink</a>
      <a href="/Universes/SW/SW_Timeline.html" class="menu-link">Timeline</a>
      <a href="/Universes/SW/SW_Groupe.html" class="menu-link">Groupe</a>
      <a href="/api/user.php" class="menu-link">Compte</a>
    </nav>
    <img src="/Universes/ME/icons/MEmenu-burger.svg" id="btnburger" alt="" />
  </header>

  <main class="comms">

    <article class="forum">
      <h1>Internal Communications </h1>
      <h3>From: friends</h3>
      <br />
      <div id="chatbox"></div>

      <form id="chatmsg">
        <textarea id="message" placeholder="Écrivez votre message..." rows="3"></textarea>
        <button type="submit">Envoyer</button>
      </form>
    </article>

    <article id="dateSelected"></article>

    <article id="voteResults">
      <h1>Résultats</h1>
    </article>

    <article class="pollChoices">
      <h1>Disponibilités</h1>
      <p id="pollMonth"></p>
      <div id="dates"></div>
      <button type="submit" id="Votesubmit">Voter</button>
    </article>
    <img src="/Universes/SW/img/starwarseote.jpg" id="pic" alt="" />

  </main>

  <footer>Copyright LucasArts & LucasFilms LTD</footer>
</body>

</html>