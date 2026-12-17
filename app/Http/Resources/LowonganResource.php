<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowonganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'tipe' => $this->tipe,
            'lokasi' => $this->lokasi,
            'deskripsi' => $this->deskripsi,
            'batas_waktu' => $this->batas_waktu,
            'status' => $this->status,
            'perusahaan' => $this->whenLoaded('perusahaan', fn () => $this->perusahaan->nama_perusahaan),
            'bidang' => $this->whenLoaded('bidang', fn () => $this->bidang->nama_bidang),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}