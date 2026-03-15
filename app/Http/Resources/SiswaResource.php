<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiswaResource extends JsonResource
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
        'nis' => $this->nis,
        'nama' => $this->nama,
        'kelas_id' => $this->kelas_id,
        'gender' => $this->gender,

        'links' => [
            'self' => url('/api/siswa/'.$this->id),
            'kelas' => url('/api/kelas/'.$this->kelas_id),
            'update' => url('/api/siswa/'.$this->id),
            'delete' => url('/api/siswa/'.$this->id),
            'list' => url('/api/siswa')
        ]
    ];
    }
}
