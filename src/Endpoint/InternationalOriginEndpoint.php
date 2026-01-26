<?php

namespace Ngopibareng\RajaongkirLaravel\Endpoint;

use Ngopibareng\RajaongkirLaravel\Endpoint\BaseEndpoint;

class InternationalOriginEndpoint extends BaseEndpoint
{
    protected $cacheName = 'internationalOrigin';
    protected $endpoint = 'destination/domestic-destination';
    protected $apiVersion = '';
    // protected $cacheForever = true;

    /**
     * Get all international origin
     *
     * @return self
     */
    public function get($search = null, $limit = null, $offset = null)
    {
        if(!is_null($search)){
            $this->addPayload(['search' => $search]);
        }
        if(!is_null($limit)){
            $this->addPayload(['limit' => $limit]);
        }
        if(!is_null($offset)){
            $this->addPayload(['offset' => $offset]);
        }

        $this->makeRequest();
        return $this;
    }

    /**
     * Backward compatible finder; maps to search with optional pagination.
     */
    public function find($search = null, $limit = null, $offset = null)
    {
        return $this->get($search, $limit, $offset);
    }
}
