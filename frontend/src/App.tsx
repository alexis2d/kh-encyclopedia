import { Route, Routes, useParams } from 'react-router'
import SiteNav from './components/SiteNav'
import ChroniclePage from './pages/ChroniclePage'
import EventPage from './pages/EventPage'
import HomePage from './pages/HomePage'
import NotFoundPage from './pages/NotFoundPage'

function ChronicleRoute() {
  const { id = '' } = useParams()
  return <ChroniclePage key={id} id={id} />
}

function EventRoute() {
  const { id = '', eventId = '' } = useParams()
  return <EventPage key={`${id}/${eventId}`} chronicleId={id} eventId={eventId} />
}

export default function App() {
  return (
    <>
      <SiteNav />
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/chroniques/:id" element={<ChronicleRoute />} />
        <Route path="/chroniques/:id/:eventId" element={<EventRoute />} />
        <Route path="*" element={<NotFoundPage />} />
      </Routes>
    </>
  )
}
