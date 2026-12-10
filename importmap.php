<?php

declare(strict_types=1);

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 *
 * @return array<string, array{    // Import name as key, description of the imported file as value
 *     path: string,               // Logical, relative or absolute path to the file
 *     type?: 'js'|'css'|'json',   // Type of the file, defaults to 'js'
 *     entrypoint?: bool,          // Whether the file is an entrypoint, for 'js' only
 * }|array{
 *     version: string,            // Version of the remote package
 *     package_specifier?: string, // Remote "package-name/path" specifier, defaults to the import name
 *     type?: 'js'|'css'|'json',
 *     entrypoint?: bool,
 *     esm?: bool,                 // Whether jsDelivr's ESM build is used, defaults to true
 * }>
 */
return [
    '@fortawesome/fontawesome-free' => ['version' => '7.3.1'],
    '@fortawesome/fontawesome-free/css/all.css' => ['version' => '7.3.1', 'type' => 'css'],
    '@fortawesome/fontawesome-free/css/fontawesome.min.css' => ['version' => '7.3.1', 'type' => 'css'],
    '@hotwired/stimulus' => ['version' => '3.2.2'],
    '@orchidjs/sifter' => ['version' => '1.2.0'],
    '@orchidjs/unicode-variants' => ['version' => '1.2.2'],
    '@popperjs/core' => ['version' => '2.11.8'],
    '@symfony/stimulus-bundle' => ['path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js'],
    'admin' => ['path' => './assets/admin.js', 'entrypoint' => true],
    'app' => ['path' => './assets/app.js', 'entrypoint' => true],
    'bootstrap' => ['version' => '5.3.9'],
    'bootstrap/dist/css/bootstrap.min.css' => ['version' => '5.3.9', 'type' => 'css'],
    'clipboard' => ['version' => '2.0.11'],
    'dropzone' => ['version' => '6.3.5'],
    'dropzone/dist/dropzone.css' => ['version' => '6.3.5', 'type' => 'css'],
    'just-extend' => ['version' => '6.2.0'],
    'leaflet' => ['version' => '1.9.4'],
    'leaflet/dist/leaflet.min.css' => ['version' => '1.9.4', 'type' => 'css'],
    'lightgallery' => ['version' => '3.0.0'],
    'lightgallery/css/lg-thumbnail.css' => ['version' => '3.0.0', 'type' => 'css'],
    'lightgallery/css/lg-zoom.css' => ['version' => '3.0.0', 'type' => 'css'],
    'lightgallery/css/lightgallery.css' => ['version' => '3.0.0', 'type' => 'css'],
    'lightgallery/plugins/thumbnail' => ['version' => '3.0.0'],
    'lightgallery/plugins/zoom' => ['version' => '3.0.0'],
    'tom-select' => ['version' => '2.7.0'],
    'tom-select/dist/css/tom-select.bootstrap4.css' => ['version' => '2.7.0', 'type' => 'css'],
    'tom-select/dist/css/tom-select.bootstrap5.css' => ['version' => '2.7.0', 'type' => 'css'],
    'tom-select/dist/css/tom-select.default.css' => ['version' => '2.7.0', 'type' => 'css'],
    'tom-select/dist/css/tom-select.default.min.css' => ['version' => '2.7.0', 'type' => 'css'],
    'trix' => ['version' => '2.1.20'],
    'trix/dist/trix.min.css' => ['version' => '2.1.20', 'type' => 'css'],
];
