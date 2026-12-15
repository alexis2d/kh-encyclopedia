import { render } from '@testing-library/react'
import { MemoryRouter } from 'react-router'
import { vi } from 'vitest'
import App from '../App'
import { chronicleData, eventPageData, homeData, jsonResponse } from './fixtures'

const defaultRoutes: Record<string, unknown> = {
  chronicles: homeData,
  'chronicles/ere-x': chronicleData,
  'chronicles/ere-x/events/unions': eventPageData,
}

export function stubApi(routes = defaultRoutes) {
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
