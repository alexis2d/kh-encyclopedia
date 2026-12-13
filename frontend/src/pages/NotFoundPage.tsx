import { useEffect } from 'react'
import { Link } from 'react-router'
import SiteFooter from '../components/SiteFooter'
import SkyHeader from '../components/SkyHeader'

export default function NotFoundPage() {
  useEffect(() => {
    document.title = 'Page introuvable · Encyclopédie Kingdom Hearts'
  }, [])

  return (
    <>
      <SkyHeader back title="Page introuvable" lede="Cette page n'existe pas, ou la chronique n'est pas encore rédigée." />
      <main className="band">
        <div className="wrap">
          <p className="empty">
            <Link to="/">Revenir à l'accueil</Link>
          </p>
        </div>
      </main>
      <SiteFooter />
    </>
  )
}
