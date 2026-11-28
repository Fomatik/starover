export interface NavSubItem {
  label: string;
  href: string;
}

export interface NavItem {
  label: string;
  href: string;
  matchPrefixes?: string[];
  children?: NavSubItem[];
}

export const SITE_CONFIG = {
  title: 'Староверы Борисовщины',
  subtitle: 'Древлеправославная Поморская Церковь · Борисовская Покровская старообрядческая община',
  description:
    'Официальный сайт Борисовской Покровской старообрядческой общины Древлеправославной Поморской Церкви: новости, статьи, история староверия в Беларуси, месяцеслов, иконопись и медиатека.',
  url: 'https://starover-pomorec.by',
  locale: 'ru-RU',

  /** Единственная активная тема оформления: «Классический канон» */
  defaultTheme: 'classic' as const,

  header: {
    image: '/images/header.jpg',
    logo: '/images/logo.png',
    epigraph:
      '«В человеке находятся два образа: один, как образ подлинной монеты, начертанный от Бога, другой поддельный, сделанный дьяволом...»',
    epigraphSource: 'Книга «Зерцало таинств и конца всемирного», глава 78',
  },

  nav: [
    { label: 'Главная', href: '/' },
    {
      label: 'Об общине',
      href: '/ob-obshine/',
      matchPrefixes: ['/ob-obshine/'],
    },
    {
      label: 'Новости',
      href: '/novosti/',
      matchPrefixes: ['/novosti/', '/sovremennost/'],
    },
    {
      label: 'Статьи',
      href: '/statji/',
      matchPrefixes: ['/statji/', '/istorija/', '/belarus/', '/usopshie/', '/prazdniki/'],
    },
    {
      label: 'Медиа',
      href: '/media/',
      matchPrefixes: ['/media/', '/video/', '/ikony/', '/vesti/', '/ssylki/'],
      children: [
        { label: 'Все медиаматериалы', href: '/media/' },
        { label: 'Видео и фильмы', href: '/video/' },
        { label: 'Аудио и песнопения', href: '/media/audio/' },
        { label: 'Иконопись и ремёсла', href: '/ikony/' },
        { label: 'Газета «Вестник»', href: '/vesti/' },
        { label: 'Полезные ссылки', href: '/ssylki/' },
      ],
    },
    {
      label: 'Календарь',
      href: '/kalendar/',
      matchPrefixes: ['/kalendar/'],
    },
    {
      label: 'Контакты',
      href: '/kontakty/',
      matchPrefixes: ['/kontakty/'],
    },
  ] satisfies NavItem[],

  contacts: {
    organization: 'Древлеправославная Поморская Церковь · Борисовская Покровская старообрядческая община',
    phones: [
      { label: 'Телефон настоятеля', value: '(0177) 98-10-53', href: 'tel:+375177981053' },
      { label: 'МТС', value: '+375 (29) 251-10-70', href: 'tel:+375292511070' },
      { label: 'A1', value: '+375 (44) 484-99-49', href: 'tel:+375444849949' },
    ],
    email: 'starover-pomorecrybakov@yandex.ru',
  },

  /**
   * Self-hosted Umami Analytics (Docker Compose на том же VPS).
   * Установите enabled: true и укажите реальные websiteId и scriptUrl после разворачивания Umami.
   */
  analytics: {
    umami: {
      enabled: false,
      websiteId: 'REPLACE_WITH_UMAMI_WEBSITE_ID',
      scriptUrl: 'https://analytics.starover-pomorec.by/script.js',
    },
  },
} as const;
