import { formatPhone, wpGet } from '../lib/wp';

/**
 * Configuración central de PsicoNido.
 * Los datos de contacto, agenda, ubicación y redes se editan en WordPress
 * (menú "Datos de PsicoNido"). Los valores de abajo son el respaldo que se usa
 * si WordPress no está configurado o no responde al compilar.
 */
const defaults = {
  name: 'PsicoNido',
  url: 'https://psiconido.cl',
  tagline: 'Psicología clínica para niñas, niños y adolescentes',
  description:
    'PsicoNido: psicóloga clínica infantil y adolescente con atención presencial en Providencia, a pasos del metro Pedro de Valdivia, y online para todo Chile. Un espacio seguro, cálido y confidencial.',

  owner: {
    name: 'Andrea Jara Parada',
    firstName: 'Andrea',
    role: 'Psicóloga clínica',
  },

  // Contacto
  phone: '+56948781574', // WhatsApp
  phoneCall: '', // Teléfono para llamadas; vacío = mismo número de WhatsApp
  email: 'psi.andreajarap@gmail.com',
  whatsappMessage: 'Hola Andrea, me gustaría agendar una hora en PsicoNido.',

  // Agenda online. Pegar aquí el enlace de Encuadrado cuando esté disponible.
  // Mientras esté vacío, el botón de Encuadrado no se muestra.
  encuadradoUrl: 'https://encuadrado.com/p/andrea-jara-parada',

  // Ubicación (atención presencial). Completar cuando se confirme.
  // Mientras esté vacío, la sección de mapa y dirección no se muestra.
  address: '',
  city: '',
  mapEmbedUrl: '',

  // Texto de ubicación para la atención presencial
  presencialComuna: 'Providencia',
  presencialReferencia: 'A pasos del metro Pedro de Valdivia',
  presencialProximamente: 'Puente Alto',

  modalities: ['Presencial', 'Online'],

  // Redes sociales (dejar vacío para ocultar)
  instagram: '',
};

/** Datos que entrega WordPress (endpoint /wp-json/psiconido/v1/site). */
type SiteRemote = Partial<
  Pick<
    typeof defaults,
    | 'phone' | 'phoneCall' | 'email' | 'whatsappMessage' | 'encuadradoUrl'
    | 'address' | 'city' | 'mapEmbedUrl' | 'presencialComuna'
    | 'presencialReferencia' | 'presencialProximamente' | 'instagram'
  >
>;

// Campos que nunca pueden quedar vacíos: si WordPress los manda vacíos, se usa el respaldo.
const required = ['phone', 'email', 'whatsappMessage', 'presencialComuna', 'presencialReferencia'];

const fetched = await wpGet<SiteRemote>('site');
// Si en WordPress todavía no se llenó "Datos de PsicoNido" (sin WhatsApp), se ignora todo y se usan los datos locales.
const remote: SiteRemote = fetched?.phone?.trim() ? fetched : {};
const merged = { ...defaults };
for (const [key, value] of Object.entries(remote)) {
  if (!(key in defaults) || typeof value !== 'string') continue;
  if (required.includes(key) && value.trim() === '') continue;
  (merged as Record<string, unknown>)[key] = value.trim();
}

const phoneCall = merged.phoneCall || merged.phone;

export const site = {
  ...merged,
  phoneCall,
  phoneDisplay: formatPhone(merged.phone),
  phoneCallDisplay: formatPhone(phoneCall),
};

export const nav = [
  { label: 'Inicio', href: '/' },
  { label: 'Sobre mí', href: '/sobre-mi/' },
  { label: 'Áreas de atención', href: '/areas-de-atencion/' },
  { label: 'Contacto', href: '/contacto/' },
];

export function whatsappLink(message: string = site.whatsappMessage): string {
  const number = site.phone.replace(/\D/g, '');
  return `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
}

/** Frase de ciudad para títulos y descripciones SEO. Se rellena sola cuando site.city tenga valor. */
/** Comuna para SEO: la ciudad si está definida, si no la comuna de atención presencial. */
export const seoComuna = site.city || site.presencialComuna;
export const cityPhrase = seoComuna ? ` en ${seoComuna}` : '';

/** Palabras clave del sitio (sirven de base para textos, schema y meta keywords). */
export const seoKeywords = [
  'psicóloga clínica',
  'psicóloga infantil',
  'psicólogo para adolescentes',
  'psicoterapia infantil y adolescente',
  'psicoterapia online',
  'evaluación psicológica',
  'diagnóstico psicológico infantil',
  'psicodiagnóstico infantil',
  'orientación a padres',
  'terapia cognitivo-conductual',
  'terapia sistémica',
  'psicología del vínculo',
  'psicóloga infantil Providencia',
  'psicólogo infantil Providencia',
  'psicóloga adolescentes Providencia',
  'psicóloga metro Pedro de Valdivia',
  'psicóloga online Chile',
  'psicóloga infantil online',
  'terapia online para niños y adolescentes',
  'PsicoNido',
];

/** Prefijo de ruta (vacío en la raíz, "/prueba" en la copia de prueba). */
export const base = import.meta.env.BASE_URL.replace(/\/$/, '');
/** Antepone el prefijo a una ruta absoluta del sitio, ej: withBase('/logo/x.svg'). */
export const withBase = (p: string) => (/^https?:\/\//.test(p) ? p : base + p);
/** True cuando el sitio se publica bajo un prefijo (copia de prueba): no debe indexarse. */
export const isTestSite = base !== '';
