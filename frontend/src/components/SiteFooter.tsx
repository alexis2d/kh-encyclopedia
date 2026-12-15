import type { Game, Source } from '../types'
import KhText from './KhText'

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
            <h3><KhText>Les jeux</KhText></h3>
            {games.map((g) => (
              <p key={g.id} className="game-line">
                <b>{g.name}</b> ({g.platform}, {g.years}). {g.summary}
              </p>
            ))}
          </div>
        )}
        {sources && sources.length > 0 && (
          <div>
            <h3><KhText>Sources</KhText></h3>
            {sources.map((s) => (
              <p key={s.id} className="source-line">
                <a href={s.url} target="_blank" rel="noopener noreferrer">{s.label}</a>
              </p>
            ))}
          </div>
        )}
        <div>
          <h3><KhText>À propos</KhText></h3>
          <p style={{ margin: 0 }}>
            Encyclopédie de fans, version MVP. Les noms propres suivent les versions anglaises quand la traduction
            française officielle n'est pas vérifiée. Les jeux mobiles sont aujourd'hui fermés et retirés des boutiques.
          </p>
          <p style={{ margin: '8px 0 0' }}>
            Police des titres :{' '}
            <a href="https://www.dafont.com/kingdom-hearts.font" target="_blank" rel="noopener noreferrer">
              Kingdom Hearts
            </a>{' '}
            par Eliot Truelove. Police du texte :{' '}
            <a href="https://fonts.google.com/specimen/Yomogi" target="_blank" rel="noopener noreferrer">
              Yomogi
            </a>{' '}
            par Satsuyako (SIL Open Font License).
          </p>
          <p style={{ margin: '8px 0 0' }}>
            Les illustrations présentes sur ce site sont la propriété de Square Enix. Tous
            droits réservés.
          </p>
        </div>
      </div>
    </footer>
  )
}
