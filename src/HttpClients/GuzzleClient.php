<?php

namespace Ngopibareng\RajaongkirLaravel\HttpClients;

use Ngopibareng\RajaongkirLaravel\HttpClients\BaseClient as BaseClient;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Throwable;

class GuzzleClient extends BaseClient
{
    /**
     * @param string|null $baseUrl
     * @param string|null $apiKey
     * @return void
     */
    public function __construct($baseUrl = null, $apiKey = null, $timeout = null)
    {
        $this->setCacheRequest();
        $this->setClient($baseUrl, $timeout);
        $this->setApiKey($apiKey);
        $this->setHeaders([
            'key' => $apiKey,
            'Content-Type' => 'application/x-www-form-urlencoded'
        ]);
    }

    /**
     * @param string|null $baseUrl
     * @param string|null $apiKey
     * @return self
     */
    public static function make($baseUrl = null, $apiKey = null, $timeout = null)
    {
        $class = get_called_class();
        return (new $class($baseUrl, $apiKey, $timeout));
    }

    public function setClient($baseUrl, $timeout = null): self
    {
        $this->setBaseUrl($baseUrl);

        $options = [
            'base_uri' => $this->baseUrl,
        ];

        if(!is_null($timeout)){
            $options['timeout'] = $timeout;
        }

        $this->client = new Client($options);
        return $this;
    }

    public function makeRequest($endpoint, array $payloads = [], $method = 'GET'): array
    {
        $options = [
            'headers' => $this->headers
        ];

        switch (strtoupper($method)) {
            case 'GET':
                $options['query'] = $payloads;
                break;
            case 'POST':
                $options['form_params'] = $payloads;
                break;

            default:
                $options['json'] = $payloads;
                break;
        }

        $this->body = [];
        try {
            $this->response = $this->client->request($method, $endpoint, $options);

            $this->setResponse(json_decode($this->response->getBody(), true), true);
        } catch (ClientException $e) {
            $this->responseError($e->getMessage(), 400, json_decode($e->getResponse()->getBody(), true));
        } catch (Throwable $e) {
            $this->responseError($e->getMessage());
            $this->logError($e);
        }
        return $this->body;
    }
}
