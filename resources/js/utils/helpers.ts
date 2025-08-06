export function truncate(text: string, max: number): string {
    return text.length > max ? text.slice(0, max) + '...' : text;
}

export function formatDate(dateStr: string): string {
    const date = new Date(dateStr);
    return date.toLocaleDateString();
}
