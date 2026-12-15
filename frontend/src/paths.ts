export const chroniclePath = (chronicleId: string) => `/chroniques/${encodeURIComponent(chronicleId)}`

export const eventPath = (chronicleId: string, eventId: string) =>
  `${chroniclePath(chronicleId)}/${encodeURIComponent(eventId)}`
