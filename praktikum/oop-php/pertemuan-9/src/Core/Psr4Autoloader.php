<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Implementasi PSR-4 Autoloader tanpa dependency eksternal.
 * Mendukung multi-prefix, pelacakan lazy loading, dan simulasi classmap O(1).
 */
final class Psr4Autoloader
{
    /** @var array<string, list<string>> */
    private array $prefixes = [];

    /** @var list<array{class: string, file: string}> */
    private array $loadedLog = [];

    private bool $registered = false;

    public function addNamespace(string $prefix, string $baseDir, bool $prepend = false): void
    {
        $normalizedPrefix = trim($prefix, '\\') . '\\';
        if ($normalizedPrefix === '\\') {
            throw new InvalidArgumentException('Prefix namespace tidak boleh kosong.');
        }

        $normalizedDir = rtrim($baseDir, '/\\') . DIRECTORY_SEPARATOR;

        $this->prefixes[$normalizedPrefix] ??= [];
        if ($prepend) {
            array_unshift($this->prefixes[$normalizedPrefix], $normalizedDir);
        } else {
            $this->prefixes[$normalizedPrefix][] = $normalizedDir;
        }
    }

    public function register(): void
    {
        if ($this->registered) {
            return;
        }

        spl_autoload_register([$this, 'loadClass']);
        $this->registered = true;
    }

    public function unregister(): void
    {
        if (!$this->registered) {
            return;
        }

        spl_autoload_unregister([$this, 'loadClass']);
        $this->registered = false;
    }

    /**
     * Memetakan FQCN ke path berkas fisik sesuai spesifikasi PSR-4 tanpa memuatnya.
     */
    public function resolveFile(string $class): ?string
    {
        $fqcn = ltrim($class, '\\');
        $prefix = $fqcn;

        while (false !== ($pos = strrpos($prefix, '\\'))) {
            $namespacePrefix = substr($fqcn, 0, $pos + 1);
            $relativeClass = substr($fqcn, $pos + 1);

            if (isset($this->prefixes[$namespacePrefix])) {
                foreach ($this->prefixes[$namespacePrefix] as $baseDir) {
                    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
                    if (is_file($file)) {
                        return $file;
                    }
                }
            }

            $prefix = rtrim($namespacePrefix, '\\');
        }

        return null;
    }

    /**
     * Menghitung target path teoretis berdasarkan prefix terdaftar (meski file belum ada).
     */
    public function mapPath(string $class): ?string
    {
        $fqcn = ltrim($class, '\\');
        $prefix = $fqcn;

        while (false !== ($pos = strrpos($prefix, '\\'))) {
            $namespacePrefix = substr($fqcn, 0, $pos + 1);
            $relativeClass = substr($fqcn, $pos + 1);

            if (isset($this->prefixes[$namespacePrefix]) && $this->prefixes[$namespacePrefix] !== []) {
                $baseDir = $this->prefixes[$namespacePrefix][0];
                return $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            }

            $prefix = rtrim($namespacePrefix, '\\');
        }

        return null;
    }

    public function loadClass(string $class): bool
    {
        $file = $this->resolveFile($class);
        if ($file === null) {
            return false;
        }

        require_once $file;
        $this->loadedLog[] = [
            'class' => ltrim($class, '\\'),
            'file' => $file,
        ];

        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function getPrefixes(): array
    {
        return $this->prefixes;
    }

    /**
     * @return list<array{class: string, file: string}>
     */
    public function getLoadedLog(): array
    {
        return $this->loadedLog;
    }

    /**
     * Simulasi `composer dump-autoload -o`: membangun kamus FQCN => file statis untuk lookup O(1).
     *
     * @return array<string, string>
     */
    public function buildClassmap(): array
    {
        $classmap = [];

        foreach ($this->prefixes as $prefix => $dirs) {
            foreach ($dirs as $baseDir) {
                if (!is_dir($baseDir)) {
                    continue;
                }

                $iterator = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS),
                );

                /** @var SplFileInfo $fileInfo */
                foreach ($iterator as $fileInfo) {
                    if ($fileInfo->getExtension() !== 'php') {
                        continue;
                    }

                    $fullPath = $fileInfo->getPathname();
                    $relative = substr($fullPath, strlen($baseDir));
                    if ($relative === false || str_contains($relative, 'autoload.php') || str_contains($relative, 'GlobalFunctions.php')) {
                        continue;
                    }

                    $relativeClass = substr($relative, 0, -4);
                    $fqcn = $prefix . str_replace(['/', '\\'], '\\', $relativeClass);
                    $classmap[$fqcn] = $fullPath;
                }
            }
        }

        ksort($classmap);

        return $classmap;
    }
}
