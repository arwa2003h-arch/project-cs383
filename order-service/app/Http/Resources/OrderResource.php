<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'user_id'        => $this->user_id,
            'customer_name'  => $this->customer_name,
            'customer_email' => $this->customer_email,
            'service_id'     => $this->service_id,
            'service_name'   => $this->service_name,
            'unit_price'     => (float) $this->unit_price,
            'item_count'     => $this->item_count,
            'total_price'    => (float) $this->total_price,
            'status'         => $this->status,
            'created_at'     => $this->created_at,
        ];
    }
}