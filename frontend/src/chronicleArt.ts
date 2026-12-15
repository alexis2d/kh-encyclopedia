import ereX from './assets/images/ere-x-bg.webp'

/** Illustration de fond du bandeau, par id de chronique. Sans entrée : la silhouette de ville par défaut. */
export const chronicleBackgrounds: Record<string, string> = {
  'ere-x': ereX, // Daybreak Town, écran titre de Kingdom Hearts Unchained χ
}

/** Motif de l'accueil : emblèmes de la série, répétés en largeur (fichier d'origine : kh15_25_ost_box.jpg). */
export { default as homeBackground } from './assets/images/home-bg.jpg'
