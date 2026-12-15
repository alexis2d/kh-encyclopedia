import { render, screen } from '@testing-library/react'
import { describe, expect, it } from 'vitest'
import KhText from './KhText'

describe('KhText', () => {
  it('rend un texte sans accent tel quel', () => {
    const { container } = render(<h1><KhText>Kingdom Hearts</KhText></h1>)

    expect(container.querySelector('h1')?.innerHTML).toBe('Kingdom Hearts')
  })

  it("affiche la version sans accent et garde l'originale pour les lecteurs d'écran", () => {
    render(<h1><KhText>L'ère χ</KhText></h1>)

    expect(screen.getByRole('heading')).toHaveAccessibleName("L'ère χ")
    expect(screen.getByText("L'ere X")).toHaveAttribute('aria-hidden', 'true')
    expect(screen.getByText("L'ère χ")).toHaveClass('sr-only')
  })
})
