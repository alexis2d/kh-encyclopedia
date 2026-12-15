import { Route, Routes, useParams } from 'react-router'
import SiteNav from './components/SiteNav'
import ChroniclePage from './pages/ChroniclePage'
import HomePage from './pages/HomePage'
import NotFoundPage from './pages/NotFoundPage'

/** La clé remet à zéro filtres et recherche quand on change de chronique. */
function ChronicleRoute() {
  const { id = '' } = useParams()
  return <ChroniclePage key={id} id={id} />
}

export default function App() {
  return (
    <>
      <SiteNav />
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/chroniques/:id" element={<ChronicleRoute />} />
        <Route path="*" element={<NotFoundPage />} />
      </Routes>
    </>
  )
}
