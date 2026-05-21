<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransaksiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jumlah' => $this->jumlah,
            'total_harga' => $this->total_harga,
            'status' => $this->status,
            'user' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? null,
            ],
            'barang' => [
                'id' => $this->barang->id ?? null,
                'nama_barang' => $this->barang->nama_barang ?? null,
                'harga' => $this->barang->harga ?? null,
            ],
            'created_at' => $this->created_at,
        ];
    }
}
