<?php
/**
 * Este archivo muestra cómo se integraría Guzzle en el proyecto si se instalara.
 * 
 * Para usar este archivo, deberías:
 * 1. Instalar Composer si aún no lo tienes
 * 2. Ejecutar 'composer install' en el directorio del proyecto
 * 3. Reemplazar HttpClient.php con esta implementación
 */

// Este código es solo para referencia - no se incluye directamente en la aplicación actual
/*
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class PokemonAPI
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'headers' => [
                'User-Agent' => 'Pokédex PHP Client'
            ]
        ]);
        $this->baseUrl = 'https://pokeapi.co/api/v2';
    }

    public function getPokemonList($offset = 0, $limit = 20)
    {
        try {
            $response = $this->client->request('GET', $this->baseUrl . '/pokemon', [
                'query' => [
                    'offset' => $offset,
                    'limit' => $limit
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            
            $results = [];
            foreach ($data['results'] as $pokemon) {
                $pokemonData = $this->getPokemonBasicInfo($pokemon['name']);
                if ($pokemonData) {
                    $results[] = $pokemonData;
                }
            }

            return [
                'results' => $results,
                'has_next' => $data['next'] !== null,
                'has_previous' => $data['previous'] !== null
            ];
        } catch (RequestException $e) {
            error_log('Error al obtener la lista de pokémon: ' . $e->getMessage());
            return [
                'results' => [],
                'has_next' => false,
                'has_previous' => false,
                'error' => 'Error al obtener la lista de pokémon'
            ];
        }
    }

    public function getPokemonBasicInfo($nameOrId)
    {
        try {
            $response = $this->client->request('GET', $this->baseUrl . '/pokemon/' . $nameOrId);
            $data = json_decode($response->getBody(), true);

            return [
                'id' => $data['id'],
                'name' => $data['name'],
                'image' => $data['sprites']['other']['official-artwork']['front_default'] ?? 
                          $data['sprites']['front_default'] ?? '',
                'types' => array_map(function($type) {
                    return $type['type']['name'];
                }, $data['types']),
                'abilities' => array_map(function($ability) {
                    return $ability['ability']['name'];
                }, $data['abilities']),
                'stats' => [
                    'hp' => $this->getStatValue($data['stats'], 'hp'),
                    'attack' => $this->getStatValue($data['stats'], 'attack'),
                    'defense' => $this->getStatValue($data['stats'], 'defense'),
                    'special-attack' => $this->getStatValue($data['stats'], 'special-attack'),
                    'special-defense' => $this->getStatValue($data['stats'], 'special-defense'),
                    'speed' => $this->getStatValue($data['stats'], 'speed')
                ]
            ];
        } catch (RequestException $e) {
            error_log('Error al obtener información del pokémon: ' . $e->getMessage());
            return null;
        }
    }

    public function searchPokemon($query)
    {
        return $this->getPokemonBasicInfo($query);
    }

    private function getStatValue($stats, $statName)
    {
        foreach ($stats as $stat) {
            if ($stat['stat']['name'] === $statName) {
                return $stat['base_stat'];
            }
        }
        return 0;
    }
}
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Guía de Instalación de Guzzle</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .code { background: #f4f4f4; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Guía de Instalación de Guzzle</h1>
    
    <p>Este proyecto está configurado para trabajar con Guzzle, pero se ha implementado una solución alternativa usando las funciones nativas de PHP para evitar tener que instalar dependencias externas.</p>
    
    <h2>Cómo instalar Guzzle en este proyecto:</h2>
    
    <ol>
        <li>Descarga Composer desde <a href="https://getcomposer.org/download/" target="_blank">https://getcomposer.org/download/</a></li>
        <li>Instala Composer en tu sistema</li>
        <li>Abre una terminal o línea de comandos</li>
        <li>Navega al directorio del proyecto: <span class="code">cd C:\xampp1\htdocs\pokedex</span></li>
        <li>Ejecuta el comando: <span class="code">composer install</span></li>
        <li>Reemplaza HttpClient.php con la implementación de Guzzle si deseas usar la versión completa</li>
    </ol>
    
    <p>Después de instalar Guzzle, el proyecto usará la implementación más robusta para las peticiones HTTP.</p>
</body>
</html>