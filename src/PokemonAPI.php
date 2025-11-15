<?php

namespace Pokedex;

use Exception;

class PokemonAPI
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new HttpClient();
        $this->baseUrl = 'https://pokeapi.co/api/v2';
    }

    /**
     * Obtener un listado de pokémones con paginación
     */
    public function getPokemonList($offset = 0, $limit = 20)
    {
        try {
            $response = $this->client->get($this->baseUrl . '/pokemon', [
                'query' => [
                    'offset' => $offset,
                    'limit' => $limit
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            
            // Procesar los resultados para obtener información básica
            $results = [];
            foreach ($data['results'] as $pokemon) {
                $pokemonData = $this->getPokemonBasicInfo($pokemon['name']);
                // Solo agregar si se obtuvo información válida
                if ($pokemonData) {
                    $results[] = $pokemonData;
                }
            }

            return [
                'results' => $results,
                'has_next' => $data['next'] !== null,
                'has_previous' => $data['previous'] !== null
            ];
        } catch (Exception $e) {
            error_log('Error al obtener la lista de pokémon: ' . $e->getMessage());
            return [
                'results' => [],
                'has_next' => false,
                'has_previous' => false,
                'error' => 'Error al obtener la lista de pokémon'
            ];
        }
    }

    /**
     * Obtener información básica de un pokémon
     */
    public function getPokemonBasicInfo($nameOrId)
    {
        try {
            $response = $this->client->get($this->baseUrl . '/pokemon/' . $nameOrId);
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
        } catch (Exception $e) {
            error_log('Error al obtener información del pokémon: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar un pokémon por nombre o ID
     */
    public function searchPokemon($query)
    {
        return $this->getPokemonBasicInfo($query);
    }

    /**
     * Obtener el valor de una estadística específica
     */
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