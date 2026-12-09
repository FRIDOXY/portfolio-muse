<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil — Evan Boisseau</title>
  <?php include "inc/link-style.php"; ?>
</head>
<body>

<?php include "inc/menu.php"; ?>

  <main>
    <section class="accueil">
      <div class="accueil-texte">
        <p class="sous-titre">Étudiant en BTS SIO · Brive-la-Gaillarde</p>
        <h1><span id="salutation">Bonjour</span>, je suis Evan Boisseau.</h1>
        <p>Curieux des technologies, je m’intéresse particulièrement à la cybersécurité, aux réseaux et à la programmation.</p>
        <a class="bouton" href="Experiences.html">Découvrir mon parcours</a>
      </div>
      <div class="cv-cadre">
        <img class="cv-image" src="assets/img/CV.png" alt="Curriculum vitae d’Evan Boisseau, présentant ses formations, expériences et compétences" wi>
        <a class="cv-lien" href="assets/img/CV.png" target="_blank" rel="noreferrer">Afficher le CV en grand ↗</a>
      </div>
    </section>

    <section class="presentation">
      <p class="sous-titre">À propos</p>
      <h2>Mon profil</h2>
      <p>Titulaire d’un bac STI2D, je poursuis mes études en première année de BTS Services Informatiques aux Organisations au lycée Marguerite Bahuet, à Brive.</p>
      <p>Je développe mes connaissances en informatique et j’aime aussi m’investir dans des activités où le travail d’équipe et la technique se rencontrent.</p>
      <h3>Compétences et outils</h3>
      <ul class="competences">
        <li>C++ et Arduino</li>
        <li>PHP / SQL</li>
        <li>Nmap et Wireshark</li>
        <li>Burp Suite et OSINT</li>
      </ul>
    </section>

    <section class="fond-clair">
      <p class="sous-titre">Mon parcours</p>
      <h2>Formation</h2>
      <div class="formation">
        <p class="date">2026–2027</p>
        <h3>BTS Services Informatiques aux Organisations</h3>
        <p>Lycée Marguerite Bahuet · Brive · En cours</p>
      </div>
      <div class="formation">
        <p class="date">2023–2026</p>
        <h3>Baccalauréat STI2D</h3>
        <p>Lycée Georges Cabanis · Brive</p>
      </div>
      <div class="formation">
        <p class="date">2019–2023</p>
        <h3>Diplôme national du brevet · mention bien</h3>
        <p>Collège Maurice Rollinat · Brive</p>
      </div>
    </section>

    <section>
      <p class="sous-titre">En dehors des cours</p>
      <h2>Centres d’intérêt</h2>
      <ul class="competences">
        <li>Programmation en C++, Arduino et PHP</li>
        <li>Réseaux, cybersécurité et OSINT</li>
        <li>DJ et radio</li>
        <li>Actualités de la cybersécurité</li>
      </ul>
      <p><a href="Contact.html">Me contacter</a></p>
    </section>
  </main>

<?php include "inc/footer.php"; ?>
</body>
</html>
