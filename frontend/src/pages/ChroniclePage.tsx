import { useCallback, useEffect, useMemo, useState } from 'react'
import { useLocation, useNavigate } from 'react-router'
import { fetchChronicle } from '../api'
import { chronicleBackgrounds } from '../chronicleArt'
import ChronicleMap from '../components/ChronicleMap'
import { GameFilter, SearchBar } from '../components/Filters'
import Panel from '../components/Panel'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'
import Timeline from '../components/Timeline'
import type { ChronicleEvent } from '../types'
import { scrollToId } from '../scroll'
import { useApi } from '../useApi'
import NotFoundPage from './NotFoundPage'

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches

function matches(ev: ChronicleEvent, active: Set<string>, q: string): boolean {
  if (active.size && !ev.games.some((g) => active.has(g))) return false
  if (!q) return true
  return [ev.title, ev.summary, ev.note ?? '', ...ev.characters].join(' ').toLowerCase().includes(q)
}

/** Une chronique : carte par jeu, filtres et événements groupés par époque. */
export default function ChroniclePage({ id }: { id: string }) {
  const state = useApi(id, fetchChronicle)
  const data = state.status === 'ok' ? state.data : null

  const { hash } = useLocation()
  const navigate = useNavigate()
  const [active, setActive] = useState<Set<string>>(() => new Set())
  const [query, setQuery] = useState('')
  // `seq` force le défilement même si on vise deux fois le même événement.
  const [target, setTarget] = useState<{ id: string; seq: number } | null>(null)

  const jump = useCallback((eventId: string) => {
    setActive(new Set())
    setQuery('')
    setTarget((t) => ({ id: eventId, seq: (t?.seq ?? 0) + 1 }))
  }, [])

  // L'ancre de l'URL (#id) désigne l'événement à afficher : au chargement, au retour arrière,
  // sur un lien collé… Le clic sur la carte passe aussi par là. On s'y cale pendant le rendu,
  // une fois par nouvelle ancre, dès que les données sont là.
  const hashId = decodeURIComponent(hash.slice(1))
  const [handledHash, setHandledHash] = useState('')
  if (data && hashId && hashId !== handledHash) {
    setHandledHash(hashId)
    jump(hashId)
  }

  const select = (eventId: string) =>
    eventId === hashId ? jump(eventId) : navigate({ hash: eventId }, { replace: true, preventScrollReset: true })

  // Défile après le rendu qui a vidé les filtres : l'élément existe alors forcément.
  useEffect(() => {
    if (!target) return
    document.getElementById(target.id)?.scrollIntoView({
      behavior: reducedMotion() ? 'auto' : 'smooth',
      block: 'center',
    })
  }, [target])

  useEffect(() => {
    document.title = data ? `${data.chronicle.title} · Encyclopédie Kingdom Hearts` : 'Encyclopédie Kingdom Hearts'
  }, [data])

  const toggleGame = (gameId: string) =>
    setActive((prev) => {
      const next = new Set(prev)
      if (!next.delete(gameId)) next.add(gameId)
      return next
    })

  const q = query.trim().toLowerCase()
  const shown = useMemo(
    () => (data ? data.events.filter((ev) => matches(ev, active, q)) : []),
    [data, active, q],
  )

  if (state.status === 'not-found') return <NotFoundPage />

  return (
    <>
      <SkyHeader
        background={chronicleBackgrounds[id]}
        title={data?.chronicle.title ?? 'Chronique'}
        lede={data?.chronicle.summary}
      >
        {data && <ChronicleMap games={data.games} eras={data.eras} events={data.events} onSelect={select} />}
      </SkyHeader>

      <main className="wrap layout chronicle-layout">
        <aside className="side-col">
          <div className="side-sticky">
            {data && (
              <Panel variant="box" title="Sommaire">
                <ol className="toc">
                  {data.eras.map((era) => {
                    const total = data.events.filter((ev) => ev.era === era.id).length
                    const visible = shown.filter((ev) => ev.era === era.id).length
                    return (
                      <li key={era.id} className={visible ? undefined : 'off'}>
                        <a href={`#${era.id}`} onClick={(e) => scrollToId(e, era.id)}>
                          {era.name}
                        </a>
                        <span>{visible === total ? total : `${visible}/${total}`}</span>
                      </li>
                    )
                  })}
                </ol>
              </Panel>
            )}
            {data && (
              <Panel variant="box" title="Jeux">
                <GameFilter games={data.games} active={active} onToggle={toggleGame} />
                {active.size > 0 && (
                  <button type="button" className="linkish" onClick={() => setActive(new Set())}>
                    Afficher tous les jeux
                  </button>
                )}
              </Panel>
            )}
          </div>
        </aside>

        <div className="main-col">
          <SearchBar query={query} onQuery={setQuery} shown={shown.length} total={data?.events.length ?? 0} />
          {state.status === 'error' ? (
            <Panel>
              <p className="empty">Impossible de charger les données ({state.message}).</p>
            </Panel>
          ) : !data ? (
            <Panel>
              <p className="empty">Chargement de la chronique…</p>
            </Panel>
          ) : (
            <Timeline data={data} shown={shown} highlighted={target?.id} />
          )}
        </div>
      </main>

      <SiteFooter games={data?.games} sources={data?.sources} />
    </>
  )
}
