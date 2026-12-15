function paragraphs(text: string): string[] {
  return text
    .split(/\n\s*\n/)
    .map((p) => p.trim())
    .filter(Boolean)
}

export default function EventStory({ details, summary, note }: { details: string | null; summary: string; note: string | null }) {
  return (
    <div className="story">
      {paragraphs(details?.trim() ? details : summary).map((p, i) => (
        <p key={i}>{p}</p>
      ))}
      {note && <p className="note">{note}</p>}
    </div>
  )
}
