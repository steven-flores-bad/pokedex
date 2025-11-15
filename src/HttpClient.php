<?php

namespace Pokedex;

class HttpClient
{
    /**
     * Realiza una petición HTTP GET
     */
    public function get($url, $options = [])
    {
        $contextOptions = [
            'http' => [
                'method' => 'GET',
                'header' => [
                    'User-Agent: Pokédex PHP Client'
                ],
                'timeout' => 30
            ]
        ];

        // Si hay parámetros de query, los agregamos a la URL
        if (isset($options['query']) && is_array($options['query'])) {
            $url .= '?' . http_build_query($options['query']);
        }

        $context = stream_context_create($contextOptions);
        $response = file_get_contents($url, false, $context);

        if ($response === false) {
            throw new \Exception("Error al realizar la petición a: $url");
        }

        return new HttpResponse($response, $http_response_header);
    }
}

class HttpResponse
{
    private $body;
    private $headers;

    public function __construct($body, $headers = [])
    {
        $this->body = $body;
        $this->headers = $headers;
    }

    public function getBody()
    {
        return $this->body;
    }

    public function getStatusCode()
    {
        if (!empty($this->headers) && isset($this->headers[0])) {
            preg_match('/\d+/', $this->headers[0], $matches);
            return isset($matches[0]) ? (int)$matches[0] : 200;
        }
        return 200;
    }
}