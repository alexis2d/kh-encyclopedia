import { useEffect, type CSSProperties } from 'react'
import { Link } from 'react-router'
import { fetchHome } from '../api'
import { homeBackground } from '../chronicleArt'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'
import KhText from '../components/KhText'
import type { ChronicleSummary, Game } from '../types'
import { useApi } from '../useApi'

/** Accueil : l'histoire complète, découpée en chroniques dans l'ordre où elle se déroule. */
export default function HomePage() {
  const state = useApi('home', fetchHome)

  useEffect(() => {
    document.title = 'Encyclopédie Kingdom Hearts'
  }, [])

  const data = state.status === 'ok' ? state.data : null
  const published = data?.chronicles.filter((c) => c.published) ?? []

  return (
    <>
      <SkyHeader
        background={homeBackground}
        tiled
        title="Encyclopédie Kingdom Hearts"
        lede="L'histoire de Kingdom Hearts racontée partie par partie, dans l'ordre où elle se déroule et non dans l'ordre de sortie des jeux."
        stats={
          data
            ? [
                { value: published.reduce((n, c) => n + c.stats.events, 0), label: 'événements' },
                { value: data.games.length, label: 'jeux' },
                { value: published.length, label: published.length > 1 ? 'chroniques' : 'chronique' },
              ]
            : undefined
        }
      />

      <main className="band">
        <div className="wrap">
          <h2 className="section-title"><KhText>L'histoire, dans l'ordre</KhText></h2>
          {state.status === 'loading' && <p className="empty">Chargement…</p>}
          {(state.status === 'error' || state.status === 'not-found') && (
            <p className="empty">
              Impossible de charger les chroniques{state.status === 'error' ? ` (${state.message})` : ''}.
            </p>
          )}
          {data && (
            <ol className="sagas">
              {data.chronicles.map((c, i) => (
                <ChronicleCard key={c.id} chronicle={c} n={i + 1} games={data.games} />
              ))}
            </ol>
          )}
        </div>
      </main>

      <SiteFooter />
    </>
  )
}

function ChronicleCard({ chronicle: c, n, games }: { chronicle: ChronicleSummary; n: number; games: Game[] }) {
  const body = (
    <>
      <span className="saga-n" aria-hidden="true">{n}</span>
      <p className="saga-period">{c.period}</p>
      <h3><KhText>{c.name}</KhText></h3>
      <p className="saga-summary">{c.summary}</p>
      {c.games.length > 0 && (
        <div className="tags">
          {c.games.map((id) => {
            const g = games.find((x) => x.id === id)
            return (
              <span key={id} className="tag" style={{ '--c': g?.color ?? '#888' } as CSSProperties}>
                {g?.short ?? id}
              </span>
            )
          })}
        </div>
      )}
      <p className="saga-foot">
        {c.published ? (
          <>
            <span>
              {c.stats.eras} époques · {c.stats.events} événements
            </span>
            <span className="saga-cta">Lire la chronique →</span>
          </>
        ) : (
          <span className="badge">À venir</span>
        )}
      </p>
    </>
  )

  return (
    <li className={c.published ? 'saga' : 'saga soon'}>
      {c.published ? (
        <Link to={`/chroniques/${c.id}`} className="saga-card">
          {body}
        </Link>
      ) : (
        <div className="saga-card" aria-disabled="true">
          {body}
        </div>
      )}
    </li>
  )
}
