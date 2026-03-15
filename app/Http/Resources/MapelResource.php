<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MapelResource extends JsonResource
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
        'kode_mapel' => $this->kode_mapel,
        'nama_mapel' => $this->nama_mapel,

        'links' => [
            'self' => url('/api/mapel/'.$this->id),
            'update' => url('/api/mapel/'.$this->id),
            'delete' => url('/api/mapel/'.$this->id),
            'list' => url('/api/mapel'),
            'jadwal' => url('/api/jadwal?mapel_id='.$this->id)
        ]
    ];
    }
}
