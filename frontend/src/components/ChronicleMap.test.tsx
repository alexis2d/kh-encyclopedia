import { render, screen, within } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, expect, it, vi } from 'vitest'
import { chronicleData } from '../test/fixtures'
import ChronicleMap from './ChronicleMap'

const { games, eras, events } = chronicleData

describe('ChronicleMap', () => {
  it("ne rend rien sans événement", () => {
    const { container } = render(<ChronicleMap games={games} eras={eras} events={[]} onSelect={() => {}} />)

    expect(container).toBeEmptyDOMElement()
  })

  it('place un point par événement dans le couloir de chaque jeu', () => {
    const { container } = render(<ChronicleMap games={games} eras={eras} events={events} onSelect={() => {}} />)
    const [lx, luc] = container.querySelectorAll('.lane')

    expect(within(lx as HTMLElement).getAllByRole('button').map((b) => b.getAttribute('aria-label'))).toEqual([
      'Le livre des prophéties',
      'Les cinq Unions',
    ])
    expect(within(luc as HTMLElement).getAllByRole('button').map((b) => b.getAttribute('aria-label'))).toEqual([
      'Le livre des prophéties',
      'La guerre éclate',
    ])
  })

  it("n'affiche que les époques qui ont des événements, à leur premier événement", () => {
    render(<ChronicleMap games={games} eras={eras} events={events} onSelect={() => {}} />)

    expect(screen.getByText("L'Âge des contes")).toHaveStyle({ left: '0.00%' })
    expect(screen.getByText('La Guerre des Keyblades')).toHaveStyle({ left: '66.67%' })
    expect(screen.queryByText('Époque sans événement')).not.toBeInTheDocument()
  })

  it("transmet l'événement cliqué", async () => {
    const onSelect = vi.fn()
    render(<ChronicleMap games={games} eras={eras} events={events} onSelect={onSelect} />)

    await userEvent.click(screen.getByRole('button', { name: 'La guerre éclate' }))

    expect(onSelect).toHaveBeenCalledWith('guerre')
  })
})
