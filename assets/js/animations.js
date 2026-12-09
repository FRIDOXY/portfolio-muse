// Vérifie si le navigateur demande de réduire les animations.
const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

// Lance les animations uniquement si l'utilisateur n'a pas demandé leur réduction.
if (!reduceMotion.matches) {
  // Sélectionne toutes les sections de main sauf la première.
  const sections = document.querySelectorAll("main > section:not(:first-child)");
  // Mémorise si une vérification des sections est déjà planifiée.
  let scheduled = false;

  // Rend visibles les sections qui sont suffisamment proches de la fenêtre.
  const revealVisibleSections = () => {
    // Indique qu'aucune nouvelle vérification n'est en attente.
    scheduled = false;

    // Parcourt chaque section sélectionnée.
    sections.forEach((section) => {
      // Vérifie si le haut de la section est dans les 90 % supérieurs de l'écran.
      if (section.getBoundingClientRect().top < window.innerHeight * 0.9) {
        // Ajoute la classe CSS qui affiche la section.
        section.classList.add("is-visible");
      }
    });
  };

  // Prépare chaque section pour qu'elle soit masquée avant son apparition.
  sections.forEach((section) => {
    // Ajoute la classe CSS qui indique que la section attend d'être révélée.
    section.classList.add("reveal-pending");
  });

  // Planifie la vérification des sections à la prochaine image affichée.
  const scheduleReveal = () => {
    // Évite de planifier plusieurs vérifications avant la prochaine image.
    if (scheduled) return;
    // Indique qu'une vérification est maintenant en attente.
    scheduled = true;
    // Exécute la vérification au moment adapté au rendu de la page.
    window.requestAnimationFrame(revealVisibleSections);
  };

  // Planifie une vérification lorsque l'utilisateur fait défiler la page.
  window.addEventListener("scroll", scheduleReveal, { passive: true });
  // Planifie aussi une vérification lorsque la taille de la fenêtre change.
  window.addEventListener("resize", scheduleReveal);
  // Vérifie immédiatement quelles sections sont déjà visibles.
  revealVisibleSections();
}
