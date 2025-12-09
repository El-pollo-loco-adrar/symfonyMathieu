<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

final class MemeApiService
{
    public function __construct(
        private readonly HttpClientInterface $httpClient
    ) 
    {}

    public function getMeme():array
    {
        //Récupérer la réponse de l'api
        $response = $this->httpClient->request(
            'GET',
            'https://api.imgflip.com/get_memes'
        );

        return $response->toArray(true);
    }
}
