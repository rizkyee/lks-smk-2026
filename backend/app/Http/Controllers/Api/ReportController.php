<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    /**
     * Query dasar laporan kerusakan dengan JOIN users & categories.
     */
    private function baseReportQuery()
    {
        return DB::table('reports')
            ->join('users', 'reports.user_id', '=', 'users.id')
            ->join('categories', 'reports.category_id', '=', 'categories.id')
            ->select(
                'reports.id',
                'users.name as user',
                'categories.name as category',
                'reports.title',
                'reports.location',
                'reports.reporter_name',
                'reports.description',
                'reports.priority',
                'reports.status',
                'reports.report_date',
                'reports.resolution_note'
            );
    }

    /**
     * Memformat baris laporan sesuai spesifikasi JSON API.
     */
    private function formatReportRow(object $row): array
    {
        return [
            'id' => (string) $row->id,
            'user' => $row->user,
            'category' => $row->category,
            'title' => $row->title,
            'location' => $row->location,
            'reporter_name' => $row->reporter_name,
            'description' => $row->description,
            'priority' => $row->priority,
            'status' => $row->status,
            'report_date' => Carbon::parse($row->report_date)->format('d M Y'),
            'resolution_note' => $row->resolution_note,
        ];
    }

    /**
     * [POST] /api/getrepots
     * Mengambil laporan kerusakan berdasarkan filter rentang tanggal.
     */
    public function getReports(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '00',
                'message' => 'Range Tanggal Tidak Lengkap',
            ], 401);
        }

        $rows = $this->baseReportQuery()
            ->whereBetween('reports.report_date', [$request->input('start_date'), $request->input('end_date')])
            ->orderByDesc('reports.id')
            ->get();

        if ($rows->isEmpty()) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Tidak Ditemukan',
            ], 401);
        }

        $data = $rows->map(fn ($row) => $this->formatReportRow($row))->values();

        return response()->json([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Ditemukan',
            'data' => $data,
            'jumlah' => $data->count(),
        ], 200);
    }

    /**
     * [POST] /api/getrepot
     * Mengambil detail satu laporan kerusakan berdasarkan ID.
     */
    public function getReportDetail(Request $request): JsonResponse
    {
        $id = $request->input('id');

        if (!is_string($id) && !is_int($id) || trim((string) $id) === '') {
            return response()->json([
                'status' => '00',
                'message' => 'Parameter ID Tidak Tersedia',
            ], 401);
        }

        $row = $this->baseReportQuery()->where('reports.id', $id)->first();

        if (!$row) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Tidak Ditemukan',
            ], 401);
        }

        return response()->json([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Ditemukan',
            'data' => [$this->formatReportRow($row)],
        ], 200);
    }

    /**
     * [POST] /api/addreport
     * Menambah data laporan kerusakan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'reporter_name' => 'required|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:LOW,MEDIUM,HIGH',
            'status' => 'required|in:MENUNGGU',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '00',
                'message' => 'Parameter Tidak Lengkap',
            ], 401);
        }

        $authUser = $request->attributes->get('auth_user');
        $now = Carbon::now();

        $inserted = DB::table('reports')->insert([
            'user_id' => $authUser->id,
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'location' => $request->input('location'),
            'reporter_name' => $request->input('reporter_name'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority'),
            'status' => 'MENUNGGU',
            'report_date' => $now->format('Y-m-d'),
            'resolution_note' => null,
            'created_at' => $now->format('Y-m-d H:i:s'),
            'updated_at' => $now->format('Y-m-d H:i:s'),
        ]);

        if (!$inserted) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Laporan Kerusakan Gagal di Tambahkan',
            ], 401);
        }

        return response()->json([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Tambahkan',
        ], 200);
    }

    /**
     * [PUT] /api/updatereport
     * Mengupdate data laporan kerusakan yang sudah ada.
     */
    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'report_id' => 'required',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'reporter_name' => 'required|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:LOW,MEDIUM,HIGH',
            'status' => 'required|in:MENUNGGU,DIPROSES,SELESAI',
            'resolution_note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '00',
                'message' => 'Parameter Tidak Lengkap',
            ], 401);
        }

        $exists = DB::table('reports')->where('id', $request->input('report_id'))->exists();
        if (!$exists) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Laporan Kerusakan Gagal di Update',
            ], 401);
        }

        DB::table('reports')
            ->where('id', $request->input('report_id'))
            ->update([
                'category_id' => $request->input('category_id'),
                'title' => $request->input('title'),
                'location' => $request->input('location'),
                'reporter_name' => $request->input('reporter_name'),
                'description' => $request->input('description'),
                'priority' => $request->input('priority'),
                'status' => $request->input('status'),
                'resolution_note' => $request->input('resolution_note'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);

        return response()->json([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Update',
        ], 200);
    }

    /**
     * [DELETE] /api/deletereport
     * Menghapus data laporan kerusakan berdasarkan report_id.
     */
    public function destroy(Request $request): JsonResponse
    {
        $reportId = $request->input('report_id');

        if (!is_string($reportId) && !is_int($reportId) || trim((string) $reportId) === '') {
            return response()->json([
                'status' => '00',
                'message' => 'Parameter Report ID Tidak Ditemukan',
            ], 401);
        }

        $exists = DB::table('reports')->where('id', $reportId)->exists();
        if (!$exists) {
            return response()->json([
                'status' => '00',
                'message' => 'Parameter Report ID Tidak Ditemukan',
            ], 401);
        }

        $deleted = DB::table('reports')->where('id', $reportId)->delete();
        if (!$deleted) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Laporan Kerusakan Gagal di Hapus',
            ], 401);
        }

        return response()->json([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Hapus',
        ], 200);
    }

    /**
     * [GET] /api/getbymonth
     * Rekap jumlah laporan kerusakan per bulan.
     */
    public function getByMonth(): JsonResponse
    {
        $rows = DB::table('reports')->orderBy('report_date')->get(['report_date']);

        if ($rows->isEmpty()) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Laporan Masih Kosong',
            ], 401);
        }

        $grouped = [];
        foreach ($rows as $row) {
            $bulan = Carbon::parse($row->report_date)->format('M Y');
            $grouped[$bulan] = ($grouped[$bulan] ?? 0) + 1;
        }

        $data = [];
        foreach ($grouped as $bulan => $jumlah) {
            $data[] = [
                'bulan' => $bulan,
                'jumlah' => $jumlah,
            ];
        }

        return response()->json([
            'status' => '01',
            'message' => 'Data Rekap Ditemukan',
            'data' => $data,
            'jumlah' => count($data),
        ], 200);
    }

    /**
     * [GET] /api/getbystatus
     * Rekap jumlah laporan kerusakan berdasarkan status.
     */
    public function getByStatus(): JsonResponse
    {
        $rows = DB::table('reports')
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->get();

        if ($rows->isEmpty()) {
            return response()->json([
                'status' => '00',
                'message' => 'Data Laporan Masih Kosong',
            ], 401);
        }

        $data = $rows->map(fn ($row) => [
            'status' => $row->status,
            'jumlah' => (int) $row->jumlah,
        ])->values();

        return response()->json([
            'status' => '01',
            'message' => 'Data Rekap Ditemukan',
            'data' => $data,
        ], 200);
    }
}
