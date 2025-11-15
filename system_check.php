<?php
/**
 * Archivo de verificación del sistema
 * 
 * Este archivo verifica que todos los componentes necesarios estén disponibles
 */

// Verificar versión de PHP
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    die('Este proyecto requiere PHP 7.4 o superior. Versión actual: ' . PHP_VERSION);
}

// Verificar si cURL está disponible
if (!function_exists('curl_version')) {
    die('Este proyecto requiere la extensión cURL de PHP.');
}

// Verificar si JSON está disponible
if (!function_exists('json_decode')) {
    die('Este proyecto requiere la extensión JSON de PHP.');
}

// Verificar si se puede acceder a la API
$apiCheck = @file_get_contents('https://pokeapi.co/api/v2/pokemon/1');
if ($apiCheck === false) {
    die('No se puede acceder a la API de Pokémon. Verifica tu conexión a Internet.');
} else {
    $apiData = json_decode($apiCheck, true);
    if (!$apiData || !isset($apiData['name'])) {
        die('La respuesta de la API no es válida.');
    }
}

echo "<h1>Verificación del sistema Pokédex</h1>\n";
echo "<p><strong>Estado:</strong> <span style='color:green;'>✓ Todo correcto</span></p>\n";
echo "<p><strong>Versión de PHP:</strong> " . PHP_VERSION . "</p>\n";
echo "<p><strong>cURL:</strong> Disponible</p>\n";
echo "<p><strong>JSON:</strong> Disponible</p>\n";
echo "<p><strong>API de Pokémon:</strong> Accesible</p>\n";
echo "<p><strong>Primer Pokémon:</strong> " . ucfirst($apiData['name']) . "</p>\n";
echo "<p><a href='./'>Ir a la Pokédex</a></p>\n";