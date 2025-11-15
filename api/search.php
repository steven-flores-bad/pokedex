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
    
    if (!isset($_GET['q']) || empty($_GET['q'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Consulta de búsqueda vacía']);
        exit();
    }
    
    $query = trim($_GET['q']);
    
    // Validar que la consulta no esté vacía después de limpiar
    if (empty($query)) {
        http_response_code(400);
        echo json_encode(['error' => 'Consulta de búsqueda vacía']);
        exit();
    }
    
    $result = $pokemonAPI->searchPokemon($query);
    
    if ($result) {
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Pokémon no encontrado']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
    error_log('Error en search.php: ' . $e->getMessage());
}