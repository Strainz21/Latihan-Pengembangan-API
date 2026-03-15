<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelasResource extends JsonResource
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
        'kode_kelas' => $this->kode_kelas,
        'nama_kelas' => $this->nama_kelas,

        'links' => [
            'self' => url('/api/kelas/'.$this->id),
            'update' => url('/api/kelas/'.$this->id),
            'delete' => url('/api/kelas/'.$this->id),
            'list' => url('/api/kelas'),
            'siswa' => url('/api/siswa?kelas_id='.$this->id),
            'jadwal' => url('/api/jadwal?kelas_id='.$this->id)
        ]
    ];
    }
}
