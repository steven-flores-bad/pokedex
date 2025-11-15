<?php
/**
 * Archivo de prueba de la API de Pokédex
 * 
 * Este archivo permite probar la funcionalidad de la API de Pokédex
 */

require_once __DIR__ . '/autoload.php';

use Pokedex\PokemonAPI;

try {
    $pokemonAPI = new PokemonAPI();
    
    echo "<h1>Prueba de la API de Pokédex</h1>\n";
    
    // Probar la obtención de un pokémon específico
    echo "<h2>Obteniendo información de Pikachu...</h2>\n";
    $pikachu = $pokemonAPI->getPokemonBasicInfo('pikachu');
    
    if ($pikachu) {
        echo "<div style='display:flex; align-items:flex-start; margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;'>\n";
        echo "<img src='{$pikachu['image']}' alt='{$pikachu['name']}' style='max-width: 150px; margin-right: 20px;' />\n";
        echo "<div>\n";
        echo "<h3>" . ucfirst($pikachu['name']) . " (ID: {$pikachu['id']})</h3>\n";
        echo "<p><strong>Tipos:</strong> " . implode(', ', $pikachu['types']) . "</p>\n";
        echo "<p><strong>Habilidades:</strong> " . implode(', ', $pikachu['abilities']) . "</p>\n";
        echo "<p><strong>Estadísticas:</strong></p>\n";
        echo "<ul>\n";
        foreach ($pikachu['stats'] as $stat => $value) {
            echo "<li>" . ucfirst(str_replace('-', ' ', $stat)) . ": $value</li>\n";
        }
        echo "</ul>\n";
        echo "</div>\n";
        echo "</div>\n";
    } else {
        echo "<p style='color:red;'>No se pudo obtener la información de Pikachu</p>\n";
    }
    
    // Probar la obtención de una lista de pokémones
    echo "<h2>Obteniendo lista de Pokémon (primeros 5)...</h2>\n";
    $list = $pokemonAPI->getPokemonList(0, 5);
    
    if (!empty($list['results'])) {
        echo "<div style='display: flex; flex-wrap: wrap; gap: 10px;'>\n";
        foreach (array_slice($list['results'], 0, 5) as $pokemon) {
            echo "<div style='border: 1px solid #ddd; border-radius: 5px; padding: 10px; text-align: center; min-width: 120px;'>\n";
            echo "<img src='{$pokemon['image']}' alt='{$pokemon['name']}' style='max-width: 80px;' />\n";
            echo "<h4>" . ucfirst($pokemon['name']) . "</h4>\n";
            echo "<p style='color: #666;'>#{$pokemon['id']}</p>\n";
            echo "</div>\n";
        }
        echo "</div>\n";
    } else {
        echo "<p style='color:red;'>No se pudieron obtener pokémones</p>\n";
    }
    
    echo "<p><a href='./'>Ir a la Pokédex</a></p>\n";
} catch (Exception $e) {
    echo "<h1>Error en la prueba de la API</h1>\n";
    echo "<p style='color:red;'>" . $e->getMessage() . "</p>\n";
    echo "<p><a href='./'>Volver a la Pokédex</a></p>\n";
}