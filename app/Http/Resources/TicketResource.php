<?php

namespace App\Http\Resources;

use TiMacDonald\JsonApi\JsonApiResource;

class TicketResource extends JsonApiResource
{
    public $attributes = [
        'id',
        'subject',
        'status',
        'priority',
        'assigned_to',
        'user_id',
        'department',
        'updated_at',
        'created_at',
    ];

    public $relationships = [
        'messages' => TicketMessageResource::class,
        'user' => UserResource::class,
    ];

    public function toRelationships($request): array
    {
        return array_merge(parent::toRelationships($request), [
            'assigned_to' => fn () => $this->whenLoaded('assignedTo', function () {
                return $this->assignedTo ? UserResource::make($this->assignedTo) : null;
            }),
        ]);
    }
}
