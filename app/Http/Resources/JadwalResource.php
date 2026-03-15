<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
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
        'kelas_id' => $this->kelas_id,
        'guru_id' => $this->guru_id,
        'mapel_id' => $this->mapel_id,
        'hari' => $this->hari,
        'jam_pelajaran' => $this->jam_pelajaran,

        'links' => [
            'self' => url('/api/jadwal/'.$this->id),
            'kelas' => url('/api/kelas/'.$this->kelas_id),
            'guru' => url('/api/guru/'.$this->guru_id),
            'mapel' => url('/api/mapel/'.$this->mapel_id),
            'update' => url('/api/jadwal/'.$this->id),
            'delete' => url('/api/jadwal/'.$this->id),
            'list' => url('/api/jadwal')
        ]
    ];
    }
}
