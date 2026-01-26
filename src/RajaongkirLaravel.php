<?php

namespace Ngopibareng\RajaongkirLaravel;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;

use Ngopibareng\RajaongkirLaravel\HttpClients\GuzzleClient as HTTPClient;
use Ngopibareng\RajaongkirLaravel\Courier;
use Ngopibareng\RajaongkirLaravel\Widget;
use Ngopibareng\RajaongkirLaravel\CacheManager;

use Ngopibareng\RajaongkirLaravel\HasEndpoint;

class RajaongkirLaravel
{
    use HasEndpoint;

    /** @var \Ngopibareng\RajaongkirLaravel\HttpClients\BaseClient */
    protected $httpClient;

    /** @var string|null */
    protected $accountType = null;

    /** @var string */
    protected $apiKey;

    /**
     * @return void
     */
    public function __construct()
    {
        $this->setApiKey(config('rajaongkir.api_key'));

        $this->initHttpClient();
    }

    /**
     * @return self
     */
    public static function make()
    {
        return (new self());
    }

    /**
     * Set account type
     *
     * @param string $accountType
     * @return self
     */
    public function setAccountType($accountType)
    {
        // Account type is deprecated in the new API; kept for backward compatibility.
        $this->accountType = $accountType;
        return $this;
    }

    /**
     * Set api key
     *
     * @param string $apiKey
     * @return self
     */
    public function setApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
        $this->initHttpClient();
        return $this;
    }

    /**
     * Set config
     *
     * @param array $config
     * @return self
     */
    public function setConfig(array $config)
    {
        $this->setApiKey(Arr::get($config, 'api_key', $this->apiKey));
        if(Arr::get($config, 'base_url')){
            config(['rajaongkir.base_url' => Arr::get($config, 'base_url')]);
            $this->initHttpClient();
        }
        return $this;
    }

    /**
     * @return self
     */
    private function initHttpClient()
    {
        $httpClient = HTTPClient::make($this->getBaseUrl(), $this->apiKey, config('rajaongkir.timeout'));

        $httpClient->getCache()->cache(config('rajaongkir.cache.enabled'));
        $this->setHTTPClient($httpClient);
        return $this;
    }

    /**
     * Log Error
     *
     * @param \Throwable $th
     *
     * @return void
     **/
    protected function logError(\Throwable $th)
    {
        Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);
    }

    /**
     * @param \Ngopibareng\RajaongkirLaravel\HttpClients\BaseClient $httpClient
     * @return self
     */
    public function setHTTPClient($httpClient)
    {
        $this->httpClient = $httpClient;
        return $this;
    }

    /**
     * @return \Ngopibareng\RajaongkirLaravel\HttpClients\BaseClient
     */
    public function httpClient()
    {
        return $this->httpClient;
    }

    /**
     * Get supported couriers
     *
     * @return \Ngopibareng\RajaongkirLaravel\Courier
     */
    public function courier()
    {
        return Courier::make($this->accountType);
    }

    /**
     * List account types
     *
     * @return array
     */
    /**
     * Get base url by account type
     *
     * @return string
     */
    public function getBaseUrl()
    {
        return config('rajaongkir.base_url');
    }

    /**
     * @return string
     */
    /**
     * Build widget raja ongkir (iframe)
     *
     * @return \Ngopibareng\RajaongkirLaravel\Widget
     */
    public function widget()
    {
        return Widget::make();
    }

    public function fake()
    {

    }

    public function cacheManager()
    {
        return CacheManager::make();
    }
}
