import { render, screen } from '@testing-library/react'
import { describe, expect, it } from 'vitest'
import EventStory from './EventStory'

describe('EventStory', () => {
  it('découpe le récit détaillé en paragraphes', () => {
    const { container } = render(<EventStory details={'Un.\n\n  Deux.\n\n\n'} summary="Résumé." note={null} />)

    expect([...container.querySelectorAll('p')].map((p) => p.textContent)).toEqual(['Un.', 'Deux.'])
  })

  it("reprend le résumé quand il n'y a pas de récit détaillé", () => {
    render(<EventStory details={'   '} summary="Résumé." note={null} />)

    expect(screen.getByText('Résumé.')).toBeInTheDocument()
  })

  it('affiche la note', () => {
    render(<EventStory details={null} summary="Résumé." note="Une note." />)

    expect(screen.getByText('Une note.')).toHaveClass('note')
  })
})
