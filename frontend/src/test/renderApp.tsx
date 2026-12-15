import { render } from '@testing-library/react'
import { MemoryRouter } from 'react-router'
import { vi } from 'vitest'
import App from '../App'
import { chronicleData, homeData, jsonResponse } from './fixtures'

export function stubApi(routes: Record<string, unknown> = { chronicles: homeData, 'chronicles/ere-x': chronicleData }) {
  vi.stubGlobal(
    'fetch',
    vi.fn(async (url: string) => {
      const path = url.replace(/^\/api\//, '')
      return path in routes ? jsonResponse(routes[path]) : jsonResponse({}, 404)
    }),
  )
}

export function renderApp(path: string) {
  return render(
    <MemoryRouter initialEntries={[path]}>
      <App />
    </MemoryRouter>,
  )
}
