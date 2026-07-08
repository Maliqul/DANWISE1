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
            'total_harga' => $this->total_harga,
            'status' => $this->status,
            'bukti_pembayaran' => $this->bukti_pembayaran,
            'user' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? null,
            ],
            'toko' => [
                'id' => $this->toko->id ?? null,
                'nama_toko' => $this->toko->nama_toko ?? null,
            ],
            'details' => $this->details ? $this->details->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'barang_id' => $detail->barang_id,
                    'nama_barang' => $detail->barang->nama_barang ?? null,
                    'jumlah' => $detail->jumlah,
                    'harga_satuan' => $detail->harga_satuan,
                ];
            }) : [],
            'created_at' => $this->created_at,
        ];
    }
}
