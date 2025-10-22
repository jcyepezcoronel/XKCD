<?php

namespace App;

use Exception;

class XkcdService
{
    private Logger $logger;
    private string $baseUrl = 'https://xkcd.com';

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function getComic(?int $number = null): array
    {
        $this->logger->info('Getting XKCD comic', ['number' => $number]);
        $url = $number ? sprintf('%s/%d/info.0.json', $this->baseUrl, $number) : sprintf('%s/info.0.json', $this->baseUrl);
        $this->logger->info('Fetching XKCD comic', ['url' => $url]);

        $json = @file_get_contents($url);

        if ($json === false) {
            $error = error_get_last();
            $this->logger->error('Failed to fetch XKCD comic', ['url' => $url, 'error' => $error['message'] ?? 'unknown']);
            throw new Exception('No pudimos conectar con XKCD en este momento.');
        }

        $data = json_decode($json, true);

        if (!is_array($data) || !isset($data['num'])) {
            $this->logger->error('Malformed response from XKCD', ['url' => $url, 'response' => $json]);
            throw new Exception('La respuesta de XKCD no es válida.');
        }

        return $data;
    }
}
