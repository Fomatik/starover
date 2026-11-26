export type ThemeId = 'classic' | 'modern-strict' | 'editorial' | 'bethel';

export interface NavItem {
  label: string;
  href: string;
}

export const SITE_CONFIG = {
  title: 'Староверы Борисовщины',
  subtitle: 'Древлеправославная Поморская Церковь · Борисовская Покровская старообрядческая община',
  description:
    'Официальный сайт Борисовской Покровской старообрядческой общины Древлеправославной Поморской Церкви: история староверия в Беларуси, месяцеслов, иконопись, современная жизнь общины.',
  url: 'https://starover-pomorec.by',
  locale: 'ru-RU',

  /** Тема оформления по умолчанию: 'classic' | 'modern-strict' | 'editorial' | 'bethel' */
  defaultTheme: 'classic' as ThemeId,
  /** Показывать переключатель тем в шапке для сравнения макетов */
  enableThemeSwitcher: true,

  themes: [
    { id: 'classic' as ThemeId, label: 'Классический канон' },
    { id: 'modern-strict' as ThemeId, label: 'Строгий современный' },
    { id: 'editorial' as ThemeId, label: 'Журнально-исторический' },
    { id: 'bethel' as ThemeId, label: 'Bethel (тест)' },
  ],

  header: {
    image: '/images/header.jpg',
    logo: '/images/logo.png',
    epigraph:
      '«В человеке находятся два образа: один, как образ подлинной монеты, начертанный от Бога, другой поддельный, сделанный дьяволом...»',
    epigraphSource: 'Книга «Зерцало таинств и конца всемирного», глава 78',
  },

  nav: [
    { label: 'Главная', href: '/' },
    { label: 'История', href: '/istorija/' },
    { label: 'Беларусь', href: '/belarus/' },
    { label: 'Современность', href: '/sovremennost/' },
    { label: 'Иконопись', href: '/ikony/' },
    { label: 'Месяцеслов', href: '/kalendar/' },
    { label: 'Вести', href: '/vesti/' },
    { label: 'Усопшие', href: '/usopshie/' },
    { label: 'Видео', href: '/video/' },
    { label: 'Контакты', href: '/kontakty/' },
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
