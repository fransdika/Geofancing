<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BoundaryController extends Controller
{
     // Ganti sesuai nama tabelmu
    private string $table = 'boundaries';

    public function index()
    {
        // halaman peta
        return view('boundaries.index', ['BLOB_BASE_URL' => env('BLOB_BASE_URL')]);
    }

    // GET /api/boundaries
    public function list(Request $request)
    {
        // Optional: filter by siteId/name/type kalau kamu mau
        $q = DB::table($this->table)->where('is_active', 1)->orderBy('id');

        if ($request->filled('type')) {
            $q->where('type', $request->string('type'));
        }
        if ($request->filled('name')) {
            $q->where('name', 'like', '%'.$request->string('name').'%');
        }

        $rows = $q->get([
            'id','name','type','coordinates','radius','is_active','created_at','updated_at'
        ]);

        return response()->json($rows);
    }

    // POST /api/boundaries
    public function save(Request $request)
    {
        $v = Validator::make($request->all(), [
            'id'          => 'nullable|integer|min:1',
            'name'        => 'required|string|max:255',
            'type'        => 'required|in:polygon,polyline,rectangle,circle',
            'coordinates' => 'nullable',   // array atau object → akan di-json_encode
            'radius'      => 'nullable|numeric',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($v->fails()) {
            return response()->json(['ok' => false, 'errors' => $v->errors()], 422);
        }

        $data = $v->validated();

        // Normalisasi coordinates → JSON string
        if (is_array($data['coordinates'] ?? null)) {
            $data['coordinates'] = json_encode($data['coordinates']);
        } elseif (is_object($data['coordinates'] ?? null)) {
            $data['coordinates'] = json_encode($data['coordinates']);
        } elseif (!is_string($data['coordinates'] ?? null)) {
            $data['coordinates'] = null;
        }

        $payload = [
            'name'        => $data['name'],
            'type'        => $data['type'],
            'coordinates' => $data['coordinates'],
            'radius'      => $data['radius'] ?? null,
            'is_active'   => $data['is_active'] ?? 1,
            'updated_at'  => now(),
        ];

        // Upsert sederhana: jika ada id → update, else insert
        if (!empty($data['id'])) {
            $affected = DB::table($this->table)->where('id', (int)$data['id'])->update($payload);
            // Jika record belum ada (id tidak ditemukan), fallback: insert baru
            if ($affected === 0) {
                $payload['created_at'] = now();
                $newId = DB::table($this->table)->insertGetId($payload);
                return response()->json(['ok' => true, 'id' => $newId, 'mode' => 'insert']);
            }
            return response()->json(['ok' => true, 'id' => (int)$data['id'], 'mode' => 'update']);
        } else {
            $payload['created_at'] = now();
            $newId = DB::table($this->table)->insertGetId($payload);
            return response()->json(['ok' => true, 'id' => $newId, 'mode' => 'insert']);
        }
    }
}
