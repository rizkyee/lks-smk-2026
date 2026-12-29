<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * [GET] /api/getkategori
     * Mengambil daftar kategori pelaporan kerusakan.
     */
    public function index(): JsonResponse
    {
        $categories = DB::table('categories')->orderBy('id')->get(['id', 'name']);

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Kategori Tidak Ditemukan',
            ], 401);
        }

        $data = $categories->map(fn ($item) => [
            'id' => (string) $item->id,
            'name' => $item->name,
        ])->values();

        return response()->json([
            'status' => '01',
            'message' => 'Data Kategori Ditemukan',
            'data' => $data,
            'jumlah' => $data->count(),
        ], 200);
    }
}
