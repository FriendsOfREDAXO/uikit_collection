<?php

namespace FriendsOfRedaxo\UikitCollection;

use rex_media;
use rex_media_manager;

/**
 * Bilder aus dem Medienpool für die Fragmente: URL über den Media Manager und Alternativtext.
 */
final class Media
{
    /** URL eines Bildes; ohne Typ die Originaldatei. Externe URLs werden unverändert zurückgegeben. */
    public static function url(string $file, string $type = ''): string
    {
        if ('' === $file || preg_match('~^(https?:)?//~', $file) || str_starts_with($file, '/')) {
            return $file;
        }

        return '' !== $type ? rex_media_manager::getUrl($type, $file) : rex_media::get($file)?->getUrl() ?? '';
    }

    /** Alternativtext: angegeben > med_alt > Titel im Medienpool > leer (dekorativ) */
    public static function alt(string $file, ?string $alt = null): string
    {
        if (null !== $alt) {
            return $alt;
        }
        $media = rex_media::get($file);
        if (!$media) {
            return '';
        }
        foreach (['med_alt', 'med_alt_text'] as $field) {
            $value = trim((string) $media->getValue($field));
            if ('' !== $value) {
                return $value;
            }
        }

        return trim((string) $media->getTitle());
    }
}
