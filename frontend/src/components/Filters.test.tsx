import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, expect, it, vi } from 'vitest'
import { games } from '../test/fixtures'
import { GameFilter, SearchBar } from './Filters'

describe('GameFilter', () => {
  it('montre un bouton par jeu, pressé quand le jeu est actif', () => {
    render(<GameFilter games={games} active={new Set(['uc'])} onToggle={() => {}} />)

    expect(screen.getByRole('button', { name: 'Kingdom Hearts χ' })).toHaveAttribute('aria-pressed', 'false')
    expect(screen.getByRole('button', { name: 'Unchained χ' })).toHaveAttribute('aria-pressed', 'true')
  })

  it("transmet l'id du jeu cliqué", async () => {
    const onToggle = vi.fn()
    render(<GameFilter games={games} active={new Set()} onToggle={onToggle} />)

    await userEvent.click(screen.getByRole('button', { name: 'Unchained χ' }))

    expect(onToggle).toHaveBeenCalledWith('uc')
  })
})

describe('SearchBar', () => {
  it('affiche le total quand rien ne filtre', () => {
    render(<SearchBar query="" onQuery={() => {}} shown={33} total={33} />)

    expect(screen.getByText('33 événements')).toBeInTheDocument()
  })

  it('affiche le nombre de résultats sur le total', () => {
    render(<SearchBar query="ira" onQuery={() => {}} shown={4} total={33} />)

    expect(screen.getByText('4 sur 33')).toBeInTheDocument()
  })

  it("n'affiche pas de compteur sans données", () => {
    render(<SearchBar query="" onQuery={() => {}} shown={0} total={0} />)

    expect(screen.queryByText(/événements/)).not.toBeInTheDocument()
  })

  it('remonte la saisie', async () => {
    const onQuery = vi.fn()
    render(<SearchBar query="" onQuery={onQuery} shown={0} total={0} />)

    await userEvent.type(screen.getByRole('searchbox', { name: 'Rechercher' }), 'a')

    expect(onQuery).toHaveBeenCalledWith('a')
  })
})
