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
      <p class="sous-titre">14/12/2026</p>
      <h2>NemesIIS : quand l'IA trouve la faille… et que l'IA l'exploite en quelques heures</h2>
      <p>Une seule requête web, sans compte, suffit à exécuter du code sur un serveur Microsoft IIS. C'est NemesIIS (CVE-2026-142748, score 9,8/10), une faille d'injection de code dans ASP.NET sur .NET Framework. Le plus frappant est la boucle complète : un chercheur de Searchlight Cyber l'a découverte avec l'aide des modèles d'IA Daybreak d'OpenAI, puis, quelques heures après le correctif du 8 décembre, des attaquants ont automatisé son exploitation à grande échelle.</p>
      <p>Microsoft Threat Intelligence dit avoir directement observé ARTEX, le cadre d'agents offensifs de l'article suivant, dans de nombreuses attaques exploitant NemesIIS, aux côtés d'autres cadres non identifiés. Sur un serveur analysé, la première commande est arrivée environ une seconde après la compilation du code injecté, puis les agents ont cherché pendant 21 minutes les clés machine ASP.NET, des identifiants de base de données et d'autres secrets. Microsoft ne dit pas si ces recherches ont abouti, et des contrôles de sécurité ont bloqué une partie de l'activité étudiée.</p>
      <p><strong>Explication technique :</strong> la faille enchaîne trois défauts de logique (pas de corruption mémoire) dans la compilation dynamique d'ASP.NET : un contournement de contrôle de chemin, une confusion dans la réécriture d'URL, puis un nom de fichier recopié tel quel dans du code Visual Basic compilé à la volée. Résultat : le serveur compile et exécute le code de l'attaquant. Les serveurs concernés sont ceux qui hébergent ASP.NET classique sur .NET Framework (3.5 et 4.6.2 à 4.8.1) ; ASP.NET Core et .NET 5+ ne sont pas concernés.</p>
      <p>Huntress comptait au moins 3 395 serveurs touchés dans environ 3 066 organisations au 12/12 à 13:33 UTC ; les nouvelles compromissions ralentissaient fortement (environ 3 par heure vendredi après-midi, contre un pic d'environ 145 par heure mercredi soir), mais des attaquants revenaient sur des serveurs corrigés sans avoir été nettoyés. Huntress a aussi observé un rançongiciel déployé peu après l'exploitation, jusqu'ici uniquement sur des hôtes Windows Server 2012 R2, qui ne recevront pas de correctif (dernier Extended Security Update en octobre 2026) : pour ces serveurs, patcher n'est même plus une option, il faut isoler ou migrer.</p>
      <p>Une seconde faille IIS, CVE-2026-105519 (8,1/10), découverte en enquêtant sur NemesIIS, permet à un attaquant non authentifié de contourner les restrictions d'accès d'une application ASP.NET en authentification Forms, et peut mener à une exécution de code à distance. Son correctif est séparé : une mise à jour Windows hors bande du 10 décembre, pas celle du 8 décembre. Exploitation active confirmée, échéance CISA le 13/12/2026.</p>
      <p><strong>Pourquoi c'est important :</strong> c'est le cas d'école des deux axes de la veille — l'IA qui détecte une vulnérabilité, puis l'IA qui automatise l'attaque — avec un délai patch → exploitation mesuré en heures, pas en semaines. Et patcher ne suffit pas : installer les deux correctifs (.NET Framework du 08/12 pour CVE-2026-142748 et Windows hors bande du 10/12 pour CVE-2026-105519), redémarrer le serveur, puis faire tourner les clés machine ASP.NET si une compromission est suspectée, car une clé volée permet de revenir même après la mise à jour.</p>
      <p><strong>À nuancer :</strong> 3 395 / 3 066, c'est la télémétrie Huntress (ses clients et partenaires), pas un total Internet. ARTEX observé dans « de nombreuses » attaques ne veut pas dire toutes, et l'opérateur derrière l'exploitation NemesIIS n'est pas attribué — ne pas l'assimiler à VAPOR PANDA (article suivant).</p>
      <p>Sources : <a href="https://www.bleepingcomputer.com/news/security/critical-nemesiis-microsoft-flaw-now-widely-exploited-in-attacks/">BleepingComputer, « Critical NemesIIS Microsoft flaw now widely exploited in attacks »</a> ; <a href="https://www.bleepingcomputer.com/news/security/nemesiis-flaw-exposes-microsoft-iis-servers-to-zero-click-attacks/">BleepingComputer, « NemesIIS flaw exposes Microsoft IIS servers to zero-click attacks »</a> ; alerte CERT-FR CERTFR-2026-ALE-020 du 09/12/2026 ; <a href="https://thehackernews.com/2026/12/nemesiis-hackers-use-artex-ai-to-hunt.html">The Hacker News, 12/12/2026</a>, relayant Microsoft Threat Intelligence (11/12) et Huntress.</p>
      <p><a href="https://www.linkedin.com/feed/update/urn:li:share:7538186526636101632/" target="_blank" rel="noopener noreferrer" class="linkedin-link"><i class="fa-brands fa-linkedin"></i> Liker cet article sur LinkedIn</a></p>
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
