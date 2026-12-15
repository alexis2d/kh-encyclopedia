import type { Game, Source } from '../types'
import KhText from './KhText'

interface Props {
  games?: Game[]
  sources?: Source[]
}

export default function SiteFooter({ games, sources }: Props) {
  return (
    <footer className="site-footer">
      <div className="wrap">
        <div className="footer-frame">
          {games && games.length > 0 && (
            <div>
              <h2 className="box-title">
                <KhText>Les jeux</KhText>
              </h2>
              {games.map((g) => (
                <p key={g.id} className="game-line">
                  <b>{g.name}</b> ({g.platform}, {g.years}). {g.summary}
                </p>
              ))}
            </div>
          )}
          {sources && sources.length > 0 && (
            <div>
              <h2 className="box-title">
                <KhText>Sources</KhText>
              </h2>
              <ul className="plain">
                {sources.map((s) => (
                  <li key={s.id}>
                    <a href={s.url} target="_blank" rel="noopener noreferrer">
                      {s.label}
                    </a>
                  </li>
                ))}
              </ul>
            </div>
          )}
          <div id="a-propos">
            <h2 className="box-title">
              <KhText>À propos</KhText>
            </h2>
            <p>
              Encyclopédie de fans, version MVP. Les noms propres suivent les versions anglaises quand la traduction
              française officielle n'est pas vérifiée. Les jeux mobiles sont aujourd'hui fermés et retirés des
              boutiques.
            </p>
            <p>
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
          </div>
        </div>
        <p className="copyright">Les illustrations présentes sur ce site sont la propriété de Square Enix. Tous droits réservés.</p>
      </div>
    </footer>
  )
}
