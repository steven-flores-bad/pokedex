<?php

require_once __DIR__ . '/../autoload.php';

use Pokedex\PokemonAPI;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $pokemonAPI = new PokemonAPI();
    
    // Parámetros de paginación
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    
    // Si se proporciona un ID, obtener información específica de un pokémon
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $pokemon = $pokemonAPI->getPokemonBasicInfo($id);
        
        if ($pokemon) {
            echo json_encode($pokemon);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Pokémon no encontrado']);
        }
        exit();
    }
    
    // Obtener lista de pokémones
    $result = $pokemonAPI->getPokemonList($offset, $limit);
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
    error_log('Error en pokemon.php: ' . $e->getMessage());
}