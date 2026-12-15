import { screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, expect, it } from 'vitest'
import { renderApp, stubApi } from '../test/renderApp'

describe('EventPage', () => {
  it('affiche le récit détaillé et les repères du point', async () => {
    stubApi()
    renderApp('/chroniques/ere-x/unions')

    expect(await screen.findByRole('heading', { level: 1, name: 'Les cinq Unions' })).toBeInTheDocument()
    expect(screen.getByText('Premier paragraphe du récit.')).toBeInTheDocument()
    expect(screen.getByText('Second paragraphe du récit.')).toBeInTheDocument()
    expect(screen.getByText(/Point 2 sur 3/)).toBeInTheDocument()
    expect(screen.getByText(/L'Âge des contes/)).toBeInTheDocument()
    expect(screen.getByText('Kingdom Hearts χ')).toBeInTheDocument()
    expect(document.title).toBe("Les cinq Unions · Chronique de l'ère χ · Encyclopédie Kingdom Hearts")
  })

  it("n'utilise pas la police de la licence pour le titre", async () => {
    stubApi()
    renderApp('/chroniques/ere-x/unions')

    const title = await screen.findByRole('heading', { level: 1, name: 'Les cinq Unions' })
    expect(title).toHaveClass('plain-title')
  })

  it('relie la chronique et les points voisins', async () => {
    stubApi()
    renderApp('/chroniques/ere-x/unions')

    await screen.findByRole('heading', { level: 1, name: 'Les cinq Unions' })
    expect(screen.getByRole('link', { name: 'Revenir à la chronique' })).toHaveAttribute('href', '/chroniques/ere-x#unions')
    expect(screen.getByRole('link', { name: /Le livre des prophéties/ })).toHaveAttribute('href', '/chroniques/ere-x/livre')
    expect(screen.getByRole('link', { name: /La guerre éclate/ })).toHaveAttribute('href', '/chroniques/ere-x/guerre')
  })

  it('affiche la page introuvable pour un point inconnu', async () => {
    stubApi()
    renderApp('/chroniques/ere-x/inconnu')

    expect(await screen.findByRole('heading', { level: 1, name: 'Page introuvable' })).toBeInTheDocument()
  })

  it('s’ouvre depuis le titre ou le lien « Détails » de la chronique', async () => {
    stubApi()
    renderApp('/chroniques/ere-x')

    expect(await screen.findByRole('link', { name: 'Les cinq Unions' })).toHaveAttribute('href', '/chroniques/ere-x/unions')
    const details = screen.getAllByRole('link', { name: 'Détails' })
    expect(details).toHaveLength(3)
    expect(details[1]).toHaveAttribute('href', '/chroniques/ere-x/unions')

    await userEvent.click(details[1])

    expect(await screen.findByText('Premier paragraphe du récit.')).toBeInTheDocument()
  })
})
