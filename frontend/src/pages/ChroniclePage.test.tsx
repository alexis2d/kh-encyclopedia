import { screen, within } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, expect, it } from 'vitest'
import { renderApp, stubApi } from '../test/renderApp'

const eventTitles = () => screen.queryAllByRole('heading', { level: 3 }).map((h) => h.textContent?.replace(/^\d+/, ''))

async function openChronicle(path = '/chroniques/ere-x') {
  stubApi()
  renderApp(path)
  await screen.findByRole('heading', { level: 1, name: "Chronique de l'ère χ" })
}

describe('ChroniclePage', () => {
  it('affiche tous les événements de la chronique', async () => {
    await openChronicle()

    expect(eventTitles()).toEqual(['Le livre des prophéties', 'Les cinq Unions', 'La guerre éclate'])
    expect(screen.getByText('3 événements')).toBeInTheDocument()
  })

  it('filtre par jeu et permet de revenir à tous les jeux', async () => {
    await openChronicle()
    const filters = screen.getByRole('group', { name: 'Filtrer par jeu' })

    await userEvent.click(within(filters).getByRole('button', { name: 'Unchained χ' }))

    expect(eventTitles()).toEqual(['Le livre des prophéties', 'La guerre éclate'])
    expect(screen.getByText('2 sur 3')).toBeInTheDocument()

    await userEvent.click(screen.getByRole('button', { name: 'Afficher tous les jeux' }))

    expect(eventTitles()).toHaveLength(3)
  })

  it('cherche dans les événements', async () => {
    await openChronicle()

    await userEvent.type(screen.getByRole('searchbox'), '  VENTUS ')

    expect(eventTitles()).toEqual(['La guerre éclate'])
  })

  it('met à jour les compteurs du sommaire', async () => {
    await openChronicle()

    await userEvent.type(screen.getByRole('searchbox'), 'ventus')

    const toc = screen.getByRole('link', { name: "L'Âge des contes" }).closest('li')
    expect(toc).toHaveClass('off')
    expect(toc).toHaveTextContent('0/2')
  })

  it("met en évidence l'événement de l'ancre, même s'il était filtré", async () => {
    await openChronicle('/chroniques/ere-x#unions')

    expect(document.getElementById('unions')).toHaveClass('hl')
  })

  it("vide les filtres quand on choisit un événement sur la carte", async () => {
    await openChronicle()
    await userEvent.type(screen.getByRole('searchbox'), 'ventus')

    await userEvent.click(screen.getAllByRole('button', { name: 'Les cinq Unions' })[0])

    expect(screen.getByRole('searchbox')).toHaveValue('')
    expect(document.getElementById('unions')).toHaveClass('hl')
  })

  it('affiche la page introuvable pour une chronique inconnue ou non publiée', async () => {
    stubApi()
    renderApp('/chroniques/saga')

    expect(await screen.findByRole('heading', { level: 1, name: 'Page introuvable' })).toBeInTheDocument()
  })
})
