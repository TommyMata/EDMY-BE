<?php

declare(strict_types=1);

namespace App\Http\Resources\API\v1\Enrollment;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrolledApplicationTableTotalsResource extends JsonResource
{
    public function toArray($_request): array
    {
        return [
            'previous' => [
                'tuition_amount' => number_format((float)$this->resource->previous->tuition_amount, 2),
                'ws_fee_amount' => number_format((float)$this->resource->previous->ws_fee_amount, 2),
                'commission_amount' => number_format((float)$this->resource->previous->commission_amount, 2),
                'bonus_amount' => number_format((float)$this->resource->previous->bonus_amount, 2),
                'due_to_agent_amount' => number_format((float)$this->resource->previous->due_to_agent_amount, 2),
                'net_to_ws_amount' => number_format((float)$this->resource->previous->net_to_ws_amount, 2),
            ],
            'current' => [
                'tuition_amount' => number_format((float)$this->resource->current->tuition_amount, 2),
                'ws_fee_amount' => number_format((float)$this->resource->current->ws_fee_amount, 2),
                'commission_amount' => number_format((float)$this->resource->current->commission_amount, 2),
                'bonus_amount' => number_format((float)$this->resource->current->bonus_amount, 2),
                'due_to_agent_amount' => number_format((float)$this->resource->current->due_to_agent_amount, 2),
                'net_to_ws_amount' => number_format((float)$this->resource->current->net_to_ws_amount, 2),
            ],
            'grand' => [
                'tuition_amount' => number_format((float)$this->resource->grand->tuition_amount, 2),
                'ws_fee_amount' => number_format((float)$this->resource->grand->ws_fee_amount, 2),
                'commission_amount' => number_format((float)$this->resource->grand->commission_amount, 2),
                'bonus_amount' => number_format((float)$this->resource->grand->bonus_amount, 2),
                'due_to_agent_amount' => number_format((float)$this->resource->grand->due_to_agent_amount, 2),
                'net_to_ws_amount' => number_format((float)$this->resource->grand->net_to_ws_amount, 2),
            ],
        ];
    }
}
