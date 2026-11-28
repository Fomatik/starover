import { defineCollection, z } from 'astro:content';
import { glob } from 'astro/loaders';

const pages = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/pages' }),
  schema: z.object({
    title: z.string(),
    description: z.string().optional(),
    section: z.enum([
      'glavnaya',
      'prazdniki',
      'istorija',
      'belarus',
      'sovremennost',
      'kontakty',
      'ssylki',
    ]),
    subsection: z.string().optional(),
    oblast: z.string().optional(),
    eventDate: z.string().optional(),
    navTitle: z.string().optional(),
    order: z.number().int().optional(),
    heroImage: z.string().optional(),
    audio: z
      .object({
        src: z.string(),
        title: z.string().optional(),
      })
      .optional(),
    churchSlavonic: z.boolean().default(false),
    legacyUrls: z.array(z.string()).default([]),
    draft: z.boolean().default(false),
  }),
});

const vesti = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/vesti' }),
  schema: z.object({
    title: z.string(),
    date: z.coerce.date(),
    summary: z.string().optional(),
    coverImage: z.string().optional(),
    attachments: z
      .array(
        z.object({
          label: z.string(),
          url: z.string(),
          format: z.string().optional(),
        }),
      )
      .default([]),
    legacyUrls: z.array(z.string()).default([]),
    draft: z.boolean().default(false),
  }),
});

const usopshie = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/usopshie' }),
  schema: z.object({
    title: z.string(),
    years: z.string().optional(),
    role: z.string().optional(),
    order: z.number().int().optional(),
    portrait: z.string().optional(),
    legacyUrls: z.array(z.string()).default([]),
    draft: z.boolean().default(false),
  }),
});

const ikons = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/ikons' }),
  schema: z.object({
    title: z.string(),
    category: z.enum([
      'ikonopis',
      'starinnaya-ikona',
      'lityo',
      'rezba',
      'vyshivka',
      'lubok',
    ]),
    description: z.string().optional(),
    order: z.number().int().optional(),
    gallery: z
      .array(
        z.object({
          src: z.string(),
          alt: z.string(),
          caption: z.string().optional(),
        }),
      )
      .default([]),
    legacyUrls: z.array(z.string()).default([]),
    draft: z.boolean().default(false),
  }),
});

const kalendar = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/kalendar' }),
  schema: z.object({
    title: z.string(),
    monthNumber: z.number().int().min(1).max(12),
    monthSlug: z.enum([
      'janv',
      'fev',
      'mart',
      'apr',
      'maj',
      'ijun',
      'ijul',
      'aug',
      'sent',
      'okt',
      'noj',
      'dek',
    ]),
    summary: z.string().optional(),
    legacyUrls: z.array(z.string()).default([]),
  }),
});

const video = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/video' }),
  schema: z.object({
    title: z.string(),
    mediaType: z.enum(['video', 'audio']).default('video'),
    description: z.string().optional(),
    videoUrl: z.string().optional(),
    audioUrl: z.string().optional(),
    poster: z.string().optional(),
    order: z.number().int().optional(),
    legacyUrls: z.array(z.string()).default([]),
    draft: z.boolean().default(false),
  }),
});

export const collections = {
  pages,
  vesti,
  usopshie,
  ikons,
  kalendar,
  video,
};
