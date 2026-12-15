import { render, screen, within } from '@testing-library/react'
import { describe, expect, it } from 'vitest'
import { chronicleData, events } from '../test/fixtures'
import Timeline from './Timeline'

describe('Timeline', () => {
  it('regroupe les événements par époque et ignore les époques vides', () => {
    render(<Timeline data={chronicleData} shown={events} />)

    expect(screen.getAllByRole('heading', { level: 2 })).toHaveLength(2)
    expect(screen.getByRole('heading', { level: 2, name: "L'Âge des contes" })).toBeInTheDocument()
    expect(screen.getByRole('heading', { level: 2, name: 'La Guerre des Keyblades' })).toBeInTheDocument()
  })

  it('garde la numérotation de toute la chronique quand des événements sont masqués', () => {
    render(<Timeline data={chronicleData} shown={[events[2]]} />)

    expect(screen.getByRole('heading', { level: 3 })).toHaveTextContent(/^3La guerre éclate$/)
  })

  it("affiche les jeux, la note, les personnages et les sources d'un événement", () => {
    render(<Timeline data={chronicleData} shown={[events[0]]} />)
    const item = screen.getByRole('listitem')

    expect(within(item).getByText('χ')).toBeInTheDocument()
    expect(within(item).getByText('Uχ')).toBeInTheDocument()
    expect(within(item).getByText('Développé dans Back Cover.')).toBeInTheDocument()
    expect(within(item).getByText('Ira')).toBeInTheDocument()
    expect(within(item).getByRole('link', { name: 'Wikipedia' })).toHaveAttribute('href', 'https://example.org/wiki')
    expect(within(item).getByRole('link', { name: 'Wikipedia' })).toHaveAttribute('rel', 'noopener noreferrer')
  })

  it("affiche l'id d'une source inconnue sans lien", () => {
    render(<Timeline data={chronicleData} shown={[events[2]]} />)

    expect(screen.getByText('inconnue')).toBeInTheDocument()
    expect(screen.queryByRole('link')).not.toBeInTheDocument()
  })

  it("met en évidence l'événement visé", () => {
    render(<Timeline data={chronicleData} shown={events} highlighted="unions" />)

    expect(document.getElementById('unions')).toHaveClass('hl')
    expect(document.getElementById('livre')).not.toHaveClass('hl')
  })

  it('indique quand aucun événement ne correspond', () => {
    render(<Timeline data={chronicleData} shown={[]} />)

    expect(screen.getByText('Aucun événement ne correspond à ces filtres.')).toBeInTheDocument()
  })
})
