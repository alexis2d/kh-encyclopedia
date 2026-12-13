import type { Game, Source } from '../types'

interface Props {
  games?: Game[]
  sources?: Source[]
}

export default function SiteFooter({ games, sources }: Props) {
  return (
    <footer className="band">
      <div className="wrap">
        {games && games.length > 0 && (
          <div>
            <h3>Les jeux</h3>
            {games.map((g) => (
              <p key={g.id} className="game-line">
                <b>{g.name}</b> ({g.platform}, {g.years}). {g.summary}
              </p>
            ))}
          </div>
        )}
        {sources && sources.length > 0 && (
          <div>
            <h3>Sources</h3>
            {sources.map((s) => (
              <p key={s.id} className="source-line">
                <a href={s.url} target="_blank" rel="noopener noreferrer">{s.label}</a>
              </p>
            ))}
          </div>
        )}
        <div>
          <h3>À propos</h3>
          <p style={{ margin: 0 }}>
            Encyclopédie de fans, version MVP. Les noms propres suivent les versions anglaises quand la traduction
            française officielle n'est pas vérifiée. Les jeux mobiles sont aujourd'hui fermés et retirés des boutiques.
          </p>
        </div>
      </div>
    </footer>
  )
}
