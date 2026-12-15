import { render, screen } from '@testing-library/react'
import { MemoryRouter } from 'react-router'
import { describe, expect, it } from 'vitest'
import EventNav from './EventNav'

describe('EventNav', () => {
  it('relie le point précédent et le suivant', () => {
    render(
      <EventNav chronicleId="ere-x" previous={{ id: 'a', title: 'Avant' }} next={{ id: 'b', title: 'Après' }} />,
      { wrapper: MemoryRouter },
    )

    expect(screen.getByRole('link', { name: /Avant/ })).toHaveAttribute('href', '/chroniques/ere-x/a')
    expect(screen.getByRole('link', { name: /Après/ })).toHaveAttribute('href', '/chroniques/ere-x/b')
  })

  it("n'affiche que le lien existant", () => {
    render(<EventNav chronicleId="ere-x" previous={null} next={{ id: 'b', title: 'Après' }} />, { wrapper: MemoryRouter })

    expect(screen.getAllByRole('link')).toHaveLength(1)
  })

  it('ne rend rien sans voisin', () => {
    const { container } = render(<EventNav chronicleId="ere-x" previous={null} next={null} />, { wrapper: MemoryRouter })

    expect(container).toBeEmptyDOMElement()
  })
})
