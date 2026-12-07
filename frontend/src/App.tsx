import { useCallback, useEffect, useMemo, useState } from 'react'
import { fetchChronicle } from './api'
import ChronicleMap from './components/ChronicleMap'
import Filters from './components/Filters'
import SiteFooter from './components/SiteFooter'
import SkyHeader from './components/SkyHeader'
import Timeline from './components/Timeline'
import type { Chronicle, ChronicleEvent } from './types'

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches

function matches(ev: ChronicleEvent, active: Set<string>, q: string): boolean {
  if (active.size && !ev.games.some((g) => active.has(g))) return false
  if (!q) return true
  return [ev.title, ev.summary, ev.note ?? '', ...ev.characters].join(' ').toLowerCase().includes(q)
}

export default function App() {
  const [data, setData] = useState<Chronicle | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [active, setActive] = useState<Set<string>>(() => new Set())
  const [query, setQuery] = useState('')
  // `seq` force le défilement même si on vise deux fois le même événement.
  const [target, setTarget] = useState<{ id: string; seq: number } | null>(null)

  const jump = useCallback((id: string) => {
    setActive(new Set())
    setQuery('')
    setTarget((t) => ({ id, seq: (t?.seq ?? 0) + 1 }))
    if (location.hash !== `#${id}`) history.replaceState(null, '', `#${id}`)
  }, [])

  useEffect(() => {
    const ctrl = new AbortController()
    fetchChronicle(ctrl.signal)
      .then((d) => {
        setData(d)
        if (location.hash) jump(decodeURIComponent(location.hash.slice(1)))
      })
      .catch((err: unknown) => {
        if (!ctrl.signal.aborted) setError(err instanceof Error ? err.message : String(err))
      })
    return () => ctrl.abort()
  }, [jump])

  useEffect(() => {
    const onHash = () => location.hash && jump(decodeURIComponent(location.hash.slice(1)))
    window.addEventListener('hashchange', onHash)
    return () => window.removeEventListener('hashchange', onHash)
  }, [jump])

  // Défile après le rendu qui a vidé les filtres : l'élément existe alors forcément.
  useEffect(() => {
    if (!target) return
    document.getElementById(target.id)?.scrollIntoView({
      behavior: reducedMotion() ? 'auto' : 'smooth',
      block: 'center',
    })
  }, [target])

  const toggleGame = (id: string) =>
    setActive((prev) => {
      const next = new Set(prev)
      if (!next.delete(id)) next.add(id)
      return next
    })

  const q = query.trim().toLowerCase()
  const shown = useMemo(
    () => (data ? data.events.filter((ev) => matches(ev, active, q)) : []),
    [data, active, q],
  )

  return (
    <>
      <SkyHeader stats={data && { events: data.events.length, games: data.games.length, eras: data.eras.length }}>
        {data && <ChronicleMap games={data.games} eras={data.eras} events={data.events} onSelect={jump} />}
      </SkyHeader>

      <Filters
        games={data?.games ?? []}
        active={active}
        onToggle={toggleGame}
        query={query}
        onQuery={setQuery}
        shown={shown.length}
        total={data?.events.length ?? 0}
      />

      <main className="band" style={{ paddingTop: 0 }}>
        <div className="wrap">
          {error ? (
            <p className="empty">Impossible de charger les données ({error}).</p>
          ) : !data ? (
            <p className="empty">Chargement de la chronique…</p>
          ) : (
            <Timeline data={data} shown={shown} highlighted={target?.id} />
          )}
        </div>
      </main>

      <SiteFooter games={data?.games ?? []} sources={data?.sources ?? []} />
    </>
  )
}
