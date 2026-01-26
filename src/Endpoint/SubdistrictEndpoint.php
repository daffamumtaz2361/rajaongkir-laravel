<?php

namespace Ngopibareng\RajaongkirLaravel\Endpoint;

use Ngopibareng\RajaongkirLaravel\Endpoint\BaseEndpoint;

class SubdistrictEndpoint extends BaseEndpoint
{
    protected $cacheName = 'subdistrict';
    protected $endpoint = 'destination/district';
    // protected $cacheForever = true;

    /**
     * Get all districts by city (new API path segment).
     *
     * @param string $city
     * @return self
     */
    public function get($city)
    {
        $this->makeRequest('GET', $this->districtEndpoint($city));
        return $this;
    }

    /**
     * Find district within city; optional id stays as query for BC.
     *
     * @param string $city
     * @param string|null $id
     * @return self
     */
    public function find($city, $id = null)
    {
        if(!is_null($id)){
            $this->whereID($id);
        }

        $this->makeRequest('GET', $this->districtEndpoint($city));
        return $this;
    }

    /**
     * Where district id
     *
     * @param string $id
     * @return self
     */
    public function whereID($id)
    {
        $this->addPayload([
            'id' => $id,
        ]);
        return $this;
    }

    /**
     * Build district endpoint with city segment.
     *
     * @param string $city
     * @return string
     */
    protected function districtEndpoint($city)
    {
        return $this->endpoint . '/' . $city;
    }
}
