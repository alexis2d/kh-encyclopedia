import type { MouseEvent } from 'react'

/** Défile vers une section de la page sans toucher à l'ancre de l'URL (réservée aux événements). */
export function scrollToId(e: MouseEvent, id: string) {
  e.preventDefault()
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}
