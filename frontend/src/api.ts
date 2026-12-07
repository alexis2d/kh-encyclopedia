import type { Chronicle, ChronicleEvent, Era, Game, Source } from './types'

async function get<T>(path: string, signal?: AbortSignal): Promise<T> {
  const res = await fetch(`/api/${path}`, { signal, headers: { Accept: 'application/json' } })
  if (!res.ok) throw new Error(`${path} (HTTP ${res.status})`)
  return res.json() as Promise<T>
}

export async function fetchChronicle(signal?: AbortSignal): Promise<Chronicle> {
  const [games, eras, events, sources] = await Promise.all([
    get<Game[]>('games', signal),
    get<Era[]>('eras', signal),
    get<ChronicleEvent[]>('events', signal),
    get<Source[]>('sources', signal),
  ])
  return { games, eras, events, sources }
}
