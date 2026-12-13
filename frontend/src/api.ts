import type { ChronicleData, HomeData } from './types'

export class NotFoundError extends Error {}

async function get<T>(path: string, signal?: AbortSignal): Promise<T> {
  const res = await fetch(`/api/${path}`, { signal, headers: { Accept: 'application/json' } })
  if (res.status === 404) throw new NotFoundError(path)
  if (!res.ok) throw new Error(`${path} (HTTP ${res.status})`)
  return res.json() as Promise<T>
}

/** Liste des chroniques pour l'accueil (la clé est ignorée : une seule ressource). */
export const fetchHome = (_key: string, signal?: AbortSignal) => get<HomeData>('chronicles', signal)

export const fetchChronicle = (id: string, signal?: AbortSignal) =>
  get<ChronicleData>(`chronicles/${encodeURIComponent(id)}`, signal)
