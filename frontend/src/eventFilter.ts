import type { ChronicleEvent } from './types'

export function normalizeQuery(query: string): string {
  return query.trim().toLowerCase()
}

/** Aucun jeu actif = tous les jeux. La recherche porte sur le titre, le résumé, la note et les personnages. */
export function matchesEvent(ev: ChronicleEvent, activeGames: ReadonlySet<string>, query: string): boolean {
  if (activeGames.size && !ev.games.some((g) => activeGames.has(g))) return false
  if (!query) return true
  return [ev.title, ev.summary, ev.note ?? '', ...ev.characters].join(' ').toLowerCase().includes(query)
}
