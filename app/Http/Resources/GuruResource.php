<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuruResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
        'user_id' => $this->user_id,
        'nip' => $this->nip,
        'nama' => $this->nama,
        'gender' => $this->gender,
        'email' => $this->email,

        'links' => [
            'self' => url('/api/guru/'.$this->id),
            'user' => url('/api/users/'.$this->user_id),
            'update' => url('/api/guru/'.$this->id),
            'delete' => url('/api/guru/'.$this->id),
            'list' => url('/api/guru')
        ]
    ];
    }
}
