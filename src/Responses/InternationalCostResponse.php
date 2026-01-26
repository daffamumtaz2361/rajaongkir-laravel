<?php

namespace Ngopibareng\RajaongkirLaravel\Responses;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Ngopibareng\RajaongkirLaravel\RajaongkirResponse;

class InternationalCostResponse extends RajaongkirResponse
{
    /**
     * Get cost rows for international shipments.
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
