import { getCollection, type CollectionEntry } from 'astro:content';

export interface FeedCardItem {
  id: string;
  title: string;
  href: string;
  categoryKey: string;
  categoryLabel: string;
  meta: string;
  excerpt: string;
  image: string;
  sortWeight: number;
}

export interface AudioTrack {
  title: string;
  src: string;
  relatedHref?: string;
  relatedTitle?: string;
}

const REGION_LABELS: Record<string, string> = {
  borisov: 'Борисов',
  belarus: 'Беларусь',
  minsk: 'Минск',
  bobrujsk: 'Бобруйск',
  polock: 'Полоцк',
  internacional: 'Международные связи',
};

const IKON_FALLBACKS: Record<string, string> = {
  ikonopis: '/media/ikons/previev/si/bogorodica.jpg',
  'starinnaya-ikona': '/media/glavsicons/pokrov.jpg',
  lityo: '/media/glavsicons/kreschenie.jpg',
  rezba: '/media/glavsicons/troica.jpg',
  vyshivka: '/media/glavsicons/uspenie.jpg',
  lubok: '/media/glavsicons/voskresenie.jpg',
};

/**
 * Извлекает первое подходящее изображение из HTML/Markdown-разметки материала.
 */
export function extractFirstImage(body: string | undefined, fallback: string): string {
  if (!body) return fallback;
  const imgRegex = /<img[^>]+src=["']([^"']+)["'][^>]*>|!\[[^\]]*\]\(([^)]+)\)/gi;
  let match: RegExpExecArray | null;
  while ((match = imgRegex.exec(body)) !== null) {
    const src = (match[1] || match[2] || '').trim();
    if (!src) continue;
    const lower = src.toLowerCase();
    // Пропускаем мелкие декоративные буквицы и пустые заглушки
    if (
      lower.endsWith('.gif') ||
      lower.includes('/glavsicons/b.') ||
      lower.includes('/glavsicons/v.') ||
      lower.includes('/glavsicons/p.') ||
      lower.includes('/glavsicons/t.') ||
      lower.endsWith('.bmp')
    ) {
      continue;
    }
    return src;
  }
  return fallback;
}

/**
 * Очищает HTML/Markdown от тегов и возвращает краткий текстовый анонс.
 */
export function extractExcerpt(body: string | undefined, maxLength = 150): string {
  if (!body) return '';
  const plain = body
    .replace(/<script[\s\S]*?<\/script>/gi, ' ')
    .replace(/<style[\s\S]*?<\/style>/gi, ' ')
    .replace(/<[^>]+>/g, ' ')
    .replace(/!\[[^\]]*\]\([^)]+\)/g, ' ')
    .replace(/\[([^\]]+)\]\([^)]+\)/g, '$1')
    .replace(/&nbsp;/gi, ' ')
    .replace(/&quot;/gi, '«')
    .replace(/&laquo;|&raquo;/gi, '"')
    .replace(/&amp;/gi, '&')
    .replace(/\s+/g, ' ')
    .trim();

  if (plain.length <= maxLength) return plain;
  const sliced = plain.slice(0, maxLength);
  const lastSpace = sliced.lastIndexOf(' ');
  return `${(lastSpace > 40 ? sliced.slice(0, lastSpace) : sliced).trim()}…`;
}

/**
 * Извлекает год или дату из заголовка/метаданных, если она там указана.
 */
function extractDateHint(title: string, fallback: string): string {
  const fullDate = title.match(/\(([^)]*\d{4}[^)]*)\)/);
  if (fullDate) return fullDate[1];
  const dayMonth = title.match(/\((\d{1,2}\s+[а-яё]+)\)/i);
  if (dayMonth) return dayMonth[1];
  return fallback;
}

/**
 * Все новости общин («Современность» + «Вести»), сгруппированные для ленты /novosti/.
 */
export async function getAllNews(): Promise<FeedCardItem[]> {
  const [sovremenEntries, vestiEntries] = await Promise.all([
    getCollection(
      'pages',
      ({ id, data }) =>
        data.section === 'sovremennost' &&
        id.split('/').length > 2 &&
        !data.draft,
    ),
    getCollection('vesti', ({ data }) => !data.draft),
  ]);

  const newsFromVesti: FeedCardItem[] = vestiEntries.map((item) => ({
    id: `vesti-${item.id}`,
    title: item.data.title,
    href: `/vesti/${item.id}/`,
    categoryKey: 'vesti',
    categoryLabel: 'Вести и газета',
    meta: item.data.date.toLocaleDateString('ru-RU', {
      day: '2-digit',
      month: 'long',
      year: 'numeric',
    }),
    excerpt:
      item.data.summary ||
      extractExcerpt(item.body, 160),
    image: item.data.coverImage || extractFirstImage(item.body, '/media/belarus/hrambl/borisov1/kupol.jpg'),
    sortWeight: 1000 + Math.floor(item.data.date.getTime() / 100000000),
  }));

  const newsFromSovremen: FeedCardItem[] = sovremenEntries
    // Исключаем технические приложения к документам из основной ленты
    .filter((item) => !item.id.endsWith('-d1') && !item.id.endsWith('-d2') && !item.id.endsWith('-list'))
    .map((item) => {
      const slug = item.id.replace(/^sovremennost\//, '').replace(/\/index$/, '');
      const regionKey = item.data.subsection ?? 'belarus';
      const regionLabel = REGION_LABELS[regionKey] ?? 'События общин';
      const orderNum = item.data.order ?? 1;
      const isBorisov = regionKey === 'borisov';
      return {
        id: item.id,
        title: item.data.title,
        href: `/sovremennost/${slug}/`,
        categoryKey: regionKey,
        categoryLabel: regionLabel,
        meta: extractDateHint(item.data.title, regionLabel),
        excerpt: item.data.description || extractExcerpt(item.body, 155),
        image:
          item.data.heroImage ||
          extractFirstImage(item.body, '/media/sovremen/borisov/8/img_2718.jpg'),
        // Приоритет свежих событий и Борисовской общины
        sortWeight: (isBorisov ? 500 : 300) + orderNum,
      };
    });

  return [...newsFromVesti, ...newsFromSovremen].sort(
    (a, b) => b.sortWeight - a.sortWeight,
  );
}

/**
 * Все статьи сайта: история Борисовской общины, Беларусь и храмы, память усопших, праздничные выпуски.
 */
export async function getAllArticles(): Promise<FeedCardItem[]> {
  const [istorijaEntries, belarusEntries, prazdnikiEntries, usopshieEntries] =
    await Promise.all([
      getCollection(
        'pages',
        ({ id, data }) => data.section === 'istorija' && id !== 'istorija' && !data.draft,
      ),
      getCollection(
        'pages',
        ({ id, data }) => data.section === 'belarus' && id !== 'belarus' && !data.draft,
      ),
      getCollection(
        'pages',
        ({ data }) => data.section === 'prazdniki' && !data.draft,
      ),
      getCollection('usopshie', ({ data }) => !data.draft),
    ]);

  const istorijaItems: FeedCardItem[] = istorijaEntries.map((item) => {
    const slug = item.id.replace(/^istorija\//, '');
    return {
      id: item.id,
      title: item.data.title,
      href: `/istorija/${slug}/`,
      categoryKey: 'istorija',
      categoryLabel: 'История общины',
      meta: 'История и наставники',
      excerpt: item.data.description || extractExcerpt(item.body, 150),
      image: item.data.heroImage || extractFirstImage(item.body, '/media/belarus/hrambl/borisov1/kupol.jpg'),
      sortWeight: 800 - (item.data.order ?? 50),
    };
  });

  const belarusItems: FeedCardItem[] = belarusEntries
    .filter((item) => item.id !== 'belarus/hramy')
    .map((item) => {
      const slug = item.id.replace(/^belarus\//, '');
      const isChurch = item.data.subsection === 'hramy';
      return {
        id: item.id,
        title: item.data.title,
        href: `/belarus/${slug}/`,
        categoryKey: isChurch ? 'hramy' : 'belarus',
        categoryLabel: isChurch ? 'Храмы Беларуси' : 'Староверие в Беларуси',
        meta: item.data.oblast || (isChurch ? 'Каталог храмов' : 'Исторический очерк'),
        excerpt: item.data.description || extractExcerpt(item.body, 150),
        image:
          item.data.heroImage ||
          extractFirstImage(item.body, '/media/belarus/hrambl/borisov1/kupol.jpg'),
        sortWeight: (isChurch ? 450 : 700) - (item.data.order ?? 50),
      };
    });

  const usopshieItems: FeedCardItem[] = usopshieEntries.map((item) => ({
    id: `usopshie-${item.id}`,
    title: item.data.title,
    href: `/usopshie/${item.id}/`,
    categoryKey: 'usopshie',
    categoryLabel: 'Вечная память усопшим',
    meta: [item.data.years, item.data.role].filter(Boolean).join(' · ') || 'Памятная страница',
    excerpt: extractExcerpt(item.body, 150),
    image: item.data.portrait || extractFirstImage(item.body, '/media/glavsicons/pokrov.jpg'),
    sortWeight: 600 - (item.data.order ?? 50),
  }));

  const prazdnikiItems: FeedCardItem[] = prazdnikiEntries.map((item) => {
    const slug = item.id.replace(/^prazdniki\//, '');
    return {
      id: item.id,
      title: item.data.title,
      href: `/prazdniki/${slug}/`,
      categoryKey: 'prazdniki',
      categoryLabel: 'Праздничные слова',
      meta: item.data.audio?.src ? 'Слово и песнопение' : 'Праздничный выпуск',
      excerpt: item.data.description || extractExcerpt(item.body, 150),
      image:
        item.data.heroImage ||
        extractFirstImage(item.body, '/media/glavsicons/voskresenie.jpg'),
      sortWeight: 550 - (item.data.order ?? 50),
    };
  });

  return [...istorijaItems, ...belarusItems, ...usopshieItems, ...prazdnikiItems].sort(
    (a, b) => b.sortWeight - a.sortWeight,
  );
}

/**
 * Собирает единый каталог аудиозаписей (песнопений) на сайте.
 */
export function getAudioCatalog(): AudioTrack[] {
  return [
    {
      title: 'Пасхальное песнопение (знаменный распев)',
      src: '/media/audio/28.mp3',
      relatedHref: '/prazdniki/pasha/',
      relatedTitle: 'Пасха Христова — Праздничный выпуск',
    },
    {
      title: 'Богослужебное праздничное песнопение (Великие праздники)',
      src: '/media/audio/28s.mp3',
      relatedHref: '/prazdniki/blagoveshenie/',
      relatedTitle: 'Благовещение Пресвятой Богородицы',
    },
    {
      title: 'Песнопение праздника Покрова Пресвятой Богородицы',
      src: '/media/audio/pokrov28.mp3',
      relatedHref: '/prazdniki/pokrov/',
      relatedTitle: 'Покров Пресвятой Богородицы',
    },
    {
      title: 'Духовное песнопение поморского согласия (архивная запись № 1)',
      src: '/media/audio/01.mp3',
      relatedHref: '/prazdniki/',
      relatedTitle: 'Все праздничные выпуски',
    },
    {
      title: 'Духовное песнопение поморского согласия (архивная запись № 2)',
      src: '/media/audio/ppb2.mp3',
      relatedHref: '/media/',
      relatedTitle: 'Медиатека общины',
    },
  ];
}

export function getIkonPreview(ikon: CollectionEntry<'ikons'>): string {
  if (ikon.data.gallery && ikon.data.gallery.length > 0) {
    return ikon.data.gallery[0].src;
  }
  const fallback = IKON_FALLBACKS[ikon.data.category] ?? '/media/glavsicons/pokrov.jpg';
  return extractFirstImage(ikon.body, fallback);
}
