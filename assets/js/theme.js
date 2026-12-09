// Définit le nom utilisé pour enregistrer le choix de thème dans le stockage local.
const themeStorageKey = "portfolio-theme";
const themeUrlParameter = "theme";

// Récupère une préférence valide dans l'URL ou le stockage local.
function getThemePreference() {
  const urlPreference = new URLSearchParams(window.location.search).get(themeUrlParameter);
  if (["system", "light", "dark"].includes(urlPreference)) return urlPreference;

  const storedThemePreference = localStorage.getItem(themeStorageKey);
  return ["system", "light", "dark"].includes(storedThemePreference)
    ? storedThemePreference
    : "system";
}

// Transmet la préférence entre les pages lorsque le site est ouvert depuis des fichiers locaux.
function syncFilePageNavigation(preference) {
  if (window.location.protocol !== "file:") return;

  const currentUrl = new URL(window.location.href);

  const currentDirectory = new URL(".", currentUrl).pathname;
  document.querySelectorAll("a[href]").forEach((link) => {
    const targetUrl = new URL(link.href, currentUrl);
    if (
      targetUrl.protocol !== "file:"
      || !targetUrl.pathname.endsWith(".html")
      || new URL(".", targetUrl).pathname !== currentDirectory
    ) return;

    targetUrl.searchParams.set(themeUrlParameter, preference);
    link.href = targetUrl.href;
  });
}

let themePreference = getThemePreference();
// Suit le réglage de thème sombre du système d'exploitation.
const systemTheme = window.matchMedia("(prefers-color-scheme: dark)");

// Applique une préférence de thème à la page et met à jour les boutons de choix.
function applyTheme(preference) {
  // Déduit le thème concret à appliquer lorsque la préférence suit le système.
  const theme = preference === "system"
    // Utilise le thème sombre ou clair selon le réglage du système.
    ? (systemTheme.matches ? "dark" : "light")
    // Sinon, applique directement le thème choisi.
    : preference;

  // Enregistre le thème appliqué dans l'attribut data-theme de la racine HTML.
  document.documentElement.dataset.theme = theme;

  // Parcourt les boutons qui permettent de choisir un thème.
  document.querySelectorAll("[data-theme-choice]").forEach((button) => {
    // Indique aux technologies d'assistance si ce bouton correspond au choix actif.
    button.setAttribute("aria-pressed", String(button.dataset.themeChoice === preference));
  });
}

// Applique immédiatement la préférence pour afficher le thème sans attendre la page.
applyTheme(themePreference);

// Configure les interactions une fois le document HTML chargé.
document.addEventListener("DOMContentLoaded", () => {
  // Réapplique la préférence après le chargement du document.
  applyTheme(themePreference);
  syncFilePageNavigation(themePreference);

  // Parcourt les boutons de choix de thème disponibles.
  document.querySelectorAll("[data-theme-choice]").forEach((button) => {
    // Réagit au clic sur un bouton de choix.
    button.addEventListener("click", () => {
      // Lit la préférence indiquée par le bouton cliqué.
      const preference = button.dataset.themeChoice;
      // Ignore toute valeur autre que les trois préférences prises en charge.
      if (preference !== "system" && preference !== "light" && preference !== "dark") return;

      // Enregistre le choix pour le conserver lors des prochaines visites.
      localStorage.setItem(themeStorageKey, preference);
      themePreference = preference;
      // Applique immédiatement le thème sélectionné.
      applyTheme(preference);
      syncFilePageNavigation(preference);
    });
  });

  // Réagit aux changements du thème du système d'exploitation.
  systemTheme.addEventListener("change", () => {
    // Met à jour la page seulement si la préférence enregistrée suit le système.
    if (themePreference === "system") applyTheme("system");
  });

  // Synchronise le thème lorsqu'il est modifié dans un autre onglet.
  window.addEventListener("storage", (event) => {
    if (event.key !== themeStorageKey) return;
    themePreference = getThemePreference();
    applyTheme(themePreference);
  });

  // Recharge la préférence si la page revient depuis le cache du navigateur.
  window.addEventListener("pageshow", () => {
    themePreference = getThemePreference();
    applyTheme(themePreference);
    syncFilePageNavigation(themePreference);
  });

  // Recherche l'élément destiné à afficher une salutation.
  const salutation = document.querySelector("#salutation");
  // Met à jour la salutation uniquement si cet élément est présent dans la page.
  if (salutation) {
    // Récupère l'heure locale actuelle, comprise entre 0 et 23.
    const hour = new Date().getHours();
    // Affiche « Bonsoir » le soir ou la nuit, et « Bonjour » le reste du temps.
    salutation.textContent = hour >= 18 || hour < 5 ? "Bonsoir" : "Bonjour";
  }
});
