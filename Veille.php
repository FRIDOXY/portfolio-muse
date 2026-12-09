<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Veille — Evan Boisseau</title>
  <?php include "inc/link-style.php"; ?>
</head>
<body>
  <?php include "inc/menu.php"; ?>

  <main>
    <section class="page-intro">
      <p class="sous-titre">Suivre les vols numérique et l'avancée de l'IA</p>
      <h1>Veille technologique</h1>
      <p>Vous pouvez consuler ici mes recherches sur les dernières failles de sécurité informatique et les avancées de l'IA.</p>
    </section>

    <section>
      <p class="sous-titre">Mon sujet</p>
      <h2>L'intelligence artificielle dans la cybersécurité</h2>
      <p>Ce thème réunit deux domaines qui m’intéressent : les nouvelles technologies et la sécurité informatique.</p>
      <p>Je souhaite suivre la façon dont l’intelligence artificielle est utilisée dans les outils de cybersécurité, mais aussi les questions que son utilisation soulève pour les professionnels de la sécurité.</p>
    </section>

    <section>
      <p class="sous-titre">09/12/2026</p>
      <h2>Apereo CAS : quand une IA open source apprend à pirater un SSO</h2>
      <p>Entre le 4 et le 9 octobre 2026, un même opérateur non attribué a compromis trois organisations qui utilisent Apereo CAS, un serveur d'authentification unique (SSO) open source. Chaque intrusion a été rapide : environ 3 heures, 69 minutes et 74 minutes.</p>
      <p>Le point d'entrée probable est une injection SpEL (Spring Expression Language) non authentifiée. SpEL permet d'évaluer des expressions dans une application Java Spring ; si une entrée utilisateur atteint l'évaluateur sans contrôle, l'attaquant peut exécuter du code côté serveur. Aucune CVE n'a été attribuée à cette faille : un simple balayage de CVE ne l'aurait donc pas détectée.</p>
      <p>Une fois à l'intérieur, l'attaquant a volé les secrets d'identité :</p>
      <ul class="liste-simple">
        <li>Environ 9 000 graines MFA, qui permettent de générer les codes à usage unique des utilisateurs</li>
        <li>Des clés de signature SAML/OAuth, qui permettent de forger des jetons d'authentification</li>
        <li>Des keytabs Kerberos, qui permettent de s'authentifier comme un service</li>
      </ul>
      <p>Après la compromission d'un serveur d'identité, l'attaquant peut donc se faire passer pour presque n'importe qui. La remédiation ne se limite pas à corriger la faille : il faut révoquer et faire tourner (régénérer) tous les secrets volés.</p>
      <p><strong>Pourquoi c'est important :</strong> c'est un cas concret d'IA utilisée pour automatiser une cyberattaque, avec un apprentissage à partir des attaques précédentes — l'outil s'améliore d'une intrusion à l'autre. Il montre aussi une limite des méthodes classiques de détection : sans CVE, la veille par CVE seule est aveugle.</p>
      <p><strong>À nuancer :</strong> l'exploitation initiale n'a pas été observée directement ; l'injection SpEL est l'hypothèse la plus probable. L'attribution à un modèle de langage open source personnalisé (de la famille GLM), avec un humain dans la boucle entre les phases, repose sur le comportement observé, avec une confiance modérée selon CrowdStrike. La piste d'un opérateur turcophone n'est pas confirmée.</p>
      <p>Sources : CyberScoop, 7 décembre 2026 ; <a href="https://www.theregister.com/security/2026/12/07/now-were-starting-to-see-ai-bots-fake-sign-in-credentials-after-learning-from-past-attacks/5315159">The Register, 7 décembre 2026</a> ; <a href="https://labs.cloudsecurityalliance.org/research/csa-research-note-llm-assisted-apereo-cas-sso-compromise-202/">Cloud Security Alliance</a>.</p>
      <p><a href="https://www.linkedin.com/feed/update/urn:li:activity:7536456925413138435/" target="_blank" rel="noopener noreferrer" class="linkedin-link"><i class="fa-brands fa-linkedin"></i> Liker cet article sur LinkedIn</a></p>
    </section>

    <section>
      <p class="sous-titre">07/12/2026</p>
      <h2>L'évolution des failles de sécurité grâce à l'IA</h2>
      <p>Les nouvelles technologies, notamment l'intelligence artificielle, influencent fortement l'évolution des failles de sécurité informatique.</p>
      <p>Il n'y a pas moins de 3 semaines que le jeu de la décénie GTA VI est sorti, que certains pirates permettent aux joueurs PC de le lancer.
      En effet, Rockstar Games a sortie GTA VI sur consoles (PS5 et Xbox Series X/S). Cependant, aucune version PC encore annoncée.
      Bien sûr, on a toujours vu les jeux Rockstar Games sortir sur les consoles quelques mois voir années avant leur sortie sur PC.
      <p>Cependant, l'IA joue aujourd'hui un rôle majeur dans l'évolution de l'émulation. Grâce aux IA comme Claude notamment connu pour leur capacité à coder, 
      certains pirates ont réussi à récupérer la version XBOX de GTA VI et la lancer via un émulateur sur PC.
      Cependant, énromément de fichiers ont été modifiés et contiennent des virus. Mais certains prennent le risque de les télécharger.</p>
      <p></p>Ce n'est pas que le cas de GTA VI, pareil pour le dernier Zelda. La célèbre série de jeux vidéo de Nintendo est toujours sortie uniquement sur les consoles Nintendo.
      Mais grâce à l'IA, certains pirates ont réussi à récupérer la version Nintendo Switch de Zelda et la lancer sur PC via un émulateur.
      Mais là encore, de nombreux fichiers ont été modifiés et contiennent des virus.</p>
    </section>

    <section>
      <p class="sous-titre">05/10/2026</p>
      <h2>Fuite de données chez LDLC</h2>
      <p>En ce 05 octobre 2026, vous trouverez peut être un mail de l'entreprise LDLC concernant une fuite de données.</p>
      <p>Dans ce mail, l'entreprise informe ses clients de la compromission de leurs données personnelles.</p>
      <p>Parmis ces données, il y a :</p>
      <ul class="liste-simple">
        <li>Nom et prénom</li>
        <li>Adresse postale</li>
        <li>Adresse mail</li>
        <li>Numéro fax</li>
        <li>Numéro de téléphone portable / fixe</li>
        <li>Langue de client</li>
        <li>Salutation(Docteur, Mme, M.)</li>
        <li>Codes clients techniques</li>
        <li>Type de client (Particulier, Professionnel)</li>
        <li>Date dernier login sur le compte client web</li>
        <li>Date d'inscription sur le site</li>
      </ul>
      <p>LDLC affirme que toutes données bancaires (RIB, numéro de cartes ...), ainsi que les ID de connexion ou mot de passe, n'ont pas été compromises.</p>
    </section>

    <section class="fond-clair">
      <p class="sous-titre">Quelques axes de recherche</p>
      <h2>Les questions que je souhaite suivre</h2>
      <ul class="liste-simple">
        <li>Quels usages de l’IA apparaissent dans les outils de cybersécurité ?</li>
        <li>Comment les équipes de sécurité évaluent-elles les alertes et les résultats de ces outils ?</li>
        <li>Quelles limites et quels nouveaux enjeux accompagnent ces évolutions ?</li>
      </ul>
      <p>Cette veille sera complétée au fil de mes recherches avec des articles et des sources consultées.</p>
    </section>
  </main>
<?php include "inc/footer.php"; ?>
</body>
</html>
