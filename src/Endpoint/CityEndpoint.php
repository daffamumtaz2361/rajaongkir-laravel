<?php

namespace Ngopibareng\RajaongkirLaravel\Endpoint;

use Ngopibareng\RajaongkirLaravel\Endpoint\BaseEndpoint;

class CityEndpoint extends BaseEndpoint
{
    protected $cacheName = 'city';
    protected $endpoint = 'destination/city';
    // protected $cacheForever = true;

    /**
     * Get cities by province path parameter.
     *
     * @param string $province
     * @return self
     */
    public function get($province)
    {
        $this->makeRequest('GET', $this->cityEndpoint($province));
        return $this;
    }

    /**
     * Find city within province; optional city filter stays as query for BC.
     *
     * @param string $province
     * @param string|null $id
     * @return self
     */
    public function find($province, $id = null)
    {
        if(!is_null($id)){
            $this->addPayload([
                'id' => $id,
            ]);
        }

        $this->makeRequest('GET', $this->cityEndpoint($province));
        return $this;
    }

    /**
     * Build city endpoint with province segment.
     *
     * @param string $province
     * @return string
     */
    protected function cityEndpoint($province)
    {
        return $this->endpoint . '/' . $province;
    }
}
