import { useEffect, type CSSProperties } from 'react'
import { Link } from 'react-router'
import { fetchHome } from '../api'
import { chronicleBackgrounds, homeBackground } from '../chronicleArt'
import KhText from '../components/KhText'
import Panel from '../components/Panel'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'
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
        centered
        title="Encyclopédie Kingdom Hearts"
        lede="L'histoire racontée dans l'ordre où elle se déroule, pas dans l'ordre de sortie des jeux."
      />

      <main className="wrap layout">
        <div className="main-col">
          <Panel title="Les chroniques" id="chroniques">
            {state.status === 'loading' && <p className="empty">Chargement…</p>}
            {(state.status === 'error' || state.status === 'not-found') && (
              <p className="empty">
                Impossible de charger les chroniques{state.status === 'error' ? ` (${state.message})` : ''}.
              </p>
            )}
            {data && (
              <ol className="articles">
                {data.chronicles.map((c, i) => (
                  <ChronicleArticle key={c.id} chronicle={c} n={i + 1} games={data.games} />
                ))}
              </ol>
            )}
          </Panel>
        </div>

        <aside className="side-col">
          <Panel variant="box" title="Bienvenue">
            <p>
              Ici, l'histoire de Kingdom Hearts est découpée en chroniques. Chacune suit les événements dans l'ordre où
              ils se produisent, avec le jeu où on les vit.
            </p>
            <p>Commencez par l'ère χ : des siècles avant Sora, quand les porteurs de Keyblade se disputaient la Lux.</p>
          </Panel>
          {data && (
            <Panel variant="box" title="Registre">
              <dl className="facts">
                <dt>Chroniques rédigées</dt>
                <dd>
                  {published.length} / {data.chronicles.length}
                </dd>
                <dt>Événements</dt>
                <dd>{published.reduce((n, c) => n + c.stats.events, 0)}</dd>
                <dt>Jeux couverts</dt>
                <dd>{data.games.length}</dd>
              </dl>
            </Panel>
          )}
          {data && (
            <Panel variant="box" title="Les jeux">
              <ul className="game-list">
                {data.games.map((g) => (
                  <li key={g.id} style={{ '--c': g.color } as CSSProperties}>
                    <i aria-hidden="true" />
                    <span>
                      {g.name}
                      <small>
                        {g.platform}, {g.years}
                      </small>
                    </span>
                  </li>
                ))}
              </ul>
            </Panel>
          )}
        </aside>
      </main>

      <SiteFooter />
    </>
  )
}

function ChronicleArticle({ chronicle: c, n, games }: { chronicle: ChronicleSummary; n: number; games: Game[] }) {
  const art = chronicleBackgrounds[c.id]
  const body = (
    <>
      <div
        className={art ? 'thumb' : 'thumb sealed'}
        style={art ? ({ '--art': `url("${art}")` } as CSSProperties) : undefined}
        aria-hidden="true"
      >
        <span className="thumb-n">{n}</span>
        {!c.published && <span className="seal">Scellée</span>}
      </div>
      <div className="article-body">
        <p className="kicker">{c.period}</p>
        <h3>
          <KhText>{c.name}</KhText>
        </h3>
        <p>{c.summary}</p>
        {c.published ? (
          <p className="article-foot">
            <span className="tags">
              {c.games.map((id) => {
                const g = games.find((x) => x.id === id)
                return (
                  <span key={id} className="tag" style={{ '--c': g?.color ?? '#888' } as CSSProperties}>
                    {g?.short ?? id}
                  </span>
                )
              })}
            </span>
            <span className="read-more">
              {c.stats.events} événements · Lire la chronique
            </span>
          </p>
        ) : (
          <p className="article-foot muted">Chronique en préparation.</p>
        )}
      </div>
    </>
  )

  return (
    <li className={c.published ? 'article' : 'article soon'}>
      {c.published ? (
        <Link to={`/chroniques/${c.id}`} className="article-link">
          {body}
        </Link>
      ) : (
        <div className="article-link">{body}</div>
      )}
    </li>
  )
}
