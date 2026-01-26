<?php

namespace Ngopibareng\RajaongkirLaravel\Responses;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Ngopibareng\RajaongkirLaravel\RajaongkirResponse;

class CostResponse extends RajaongkirResponse
{
    /**
     * Get cost rows (new API returns array of couriers/services).
     *
     * @return array|null
     */
    public function costs()
    {
        return $this->get();
    }

    /**
     * Get first cost entry.
     *
     * @return array|null
     */
    public function firstCost()
    {
        return Arr::first($this->get());
    }
}
