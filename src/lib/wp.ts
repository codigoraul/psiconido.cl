/**
 * Conexión con WordPress headless (plugin "PsicoNido CMS").
 * Si WP_API_URL no está definida o WordPress no responde, devuelve null
 * y el sitio se compila con los datos locales de respaldo.
 */
const WP_URL = String(import.meta.env.WP_API_URL ?? process.env.WP_API_URL ?? '').replace(/\/$/, '');

export async function wpGet<T>(endpoint: string): Promise<T | null> {
  if (!WP_URL) return null;
  const url = `${WP_URL}/wp-json/psiconido/v1/${endpoint}`;
  try {
    // ?t= evita la caché del hosting: sin esto el build puede recibir datos viejos.
    const res = await fetch(`${url}?t=${Date.now()}`, {
      signal: AbortSignal.timeout(15000),
      headers: { 'Cache-Control': 'no-cache' },
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return (await res.json()) as T;
  } catch (err) {
    console.warn(`[wp] No se pudo leer ${url} (${(err as Error).message}). Se usan los datos locales.`);
    return null;
  }
}

/** "+56948781574" -> "+56 9 4878 1574". Otros formatos se devuelven tal cual. */
export function formatPhone(phone: string): string {
  const d = phone.replace(/\D/g, '');
  if (d.length === 11 && d.startsWith('569')) return `+56 9 ${d.slice(3, 7)} ${d.slice(7)}`;
  if (d.length === 11 && d.startsWith('56')) return `+56 ${d.slice(2, 4)} ${d.slice(4, 7)} ${d.slice(7)}`;
  return phone;
}
