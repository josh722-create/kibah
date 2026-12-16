<?php

namespace App\Support;

/**
 * Versiona los archivos de public/css y public/js con la huella de su contenido (?v=abc12345).
 *
 * El sitio sirve módulos ES y hojas sin empaquetar, y Cloudflare los guarda horas. Sin versión, después
 * de publicar la gente recibía HTML nuevo con JS viejo y la página se rompía (p. ej. el selector de colonias
 * no abría). Con la huella en la URL, cada cambio es una URL nueva y nunca se mezclan versiones:
 * - CSS: en lugar de main.css (que encadena @import sin versión) se emite un <link> por hoja, en el mismo orden.
 * - JS: un import map redirige cada módulo (también los que se importan dentro de otros) a su URL con versión.
 */
class Assets
{
    /** @var array<string, string> */
    private static array $hashes = [];

    /** "/css/main.css" → "/css/main.css?v=abc12345" (sin cambio si el archivo no existe). */
    public static function url(string $path): string
    {
        $path = '/'.ltrim($path, '/');
        $file = public_path($path);
        if (! isset(self::$hashes[$file])) {
            self::$hashes[$file] = is_file($file) ? substr(md5_file($file), 0, 8) : '';
        }

        return self::$hashes[$file] === '' ? $path : $path.'?v='.self::$hashes[$file];
    }

    /**
     * Hojas que importa una hoja de entrada, en orden y con versión; si no tiene @import, la propia hoja.
     *
     * @return list<string>
     */
    public static function stylesheets(string $entry): array
    {
        $entry = '/'.ltrim($entry, '/');
        $file = public_path($entry);
        if (! is_file($file)) {
            return [$entry];
        }
        preg_match_all('/@import\s+url\(\s*["\']?([^"\')]+)["\']?\s*\)\s*;/', file_get_contents($file), $m);
        if (! $m[1]) {
            return [self::url($entry)];
        }
        $dir = rtrim(dirname($entry), '/');

        return array_map(fn ($href) => self::url(str_starts_with($href, '/') ? $href : $dir.'/'.$href), $m[1]);
    }

    /** Import map con todos los módulos de public/js apuntando a su URL con versión. */
    public static function importMap(string $dir = 'js'): string
    {
        $root = public_path($dir);
        $imports = [];
        if (is_dir($root)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if ($file->getExtension() !== 'js') {
                    continue;
                }
                $path = '/'.$dir.'/'.str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                $imports[$path] = self::url($path);
            }
            ksort($imports);
        }

        return json_encode(['imports' => $imports], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
