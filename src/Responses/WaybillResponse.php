<?php

namespace Ngopibareng\RajaongkirLaravel\Responses;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Ngopibareng\RajaongkirLaravel\RajaongkirResponse;

class WaybillResponse extends RajaongkirResponse
{
    /**
     * Get data payload (meta/data schema).
     *
     * @return array|null
     */
    public function get()
    {
        return Arr::get($this->response, 'data');
    }

    /**
     * Get response result
     *
     * @param string $group
     * @param string|null $key
     * @return array
     */
    private function getResponseResult($group, $key = null)
    {
        return $this->getResponse($group, $key, $this->getResult());
    }

    /**
     * Get summary
     */
    public function summary($key = null)
    {
        return $this->getResponseResult('summary', $key);
    }

    /**
     * Get details
     */
    public function details($key = null)
    {
        return $this->getResponseResult('details', $key);
    }

    /**
     * Get manifests
     */
    public function manifests($key = null)
    {
        return $this->getResponseResult('manifest', $key);
    }

    /**
     * Get delivery status
     */
    public function deliveryStatus($key = null)
    {
        return $this->getResponseResult('delivery_status', $key);
    }
}
