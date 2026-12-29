import { getImage } from 'astro:assets';
import type { ImageMetadata } from 'astro';

/** Prépare une image de fond optimisée, avec une variante mobile facultative. */
export async function fond(bureau: ImageMetadata, mobile: ImageMetadata = bureau) {
  const [b, m] = await Promise.all([
    getImage({ src: bureau, width: Math.min(bureau.width, 2560), format: 'webp' }),
    getImage({ src: mobile, width: Math.min(mobile.width, 1200), format: 'webp' }),
  ]);
  return `--fond:url("${b.src}");--fond-mobile:url("${m.src}")`;
}
