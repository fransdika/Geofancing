<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterRoadRequest;
use App\Http\Requests\UpdateMasterRoadRequest;
use App\Models\MasterRoad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class RoadMasterController extends Controller
{
    public function index()
    {
        return view('master-data.road.index');
    }

    public function create()
    {
        $road = new MasterRoad(['IsActive' => true]);
        return view('master-data.road.create', compact('road'));
    }

    public function store(StoreMasterRoadRequest $request)
    {
        $data = $request->validated();
        $data['RoadCode'] = $this->deriveCodeFromDescription($data['RoadDescription'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterRoad::create($data);
            DB::commit();
            return redirect()->route('road-master.index')->with('success', 'Master Road berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterRoad $road_master)
    {
        return view('master-data.road.edit', ['road' => $road_master]);
    }

    public function update(UpdateMasterRoadRequest $request, MasterRoad $road_master)
    {
        $data = $request->validated();
        $data['RoadCode'] = $this->deriveCodeFromDescription($data['RoadDescription'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $road_master->update($data);
            DB::commit();
            return redirect()->route('road-master.index')->with('success', 'Master Road berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterRoad $road_master)
    {
        DB::beginTransaction();
        try {
            $road_master->IsActive = !$road_master->IsActive;
            $road_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $road_master->UpdatedDate = now();
            $road_master->save();
            DB::commit();

            $msg = $road_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('road-master.index')->with('success', "Master Road berhasil $msg.");
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah status: '.$e->getMessage());
        }
    }

    public function data(Request $request)
    {
        $draw   = (int) $request->input('draw');
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value');
        $orderColIdx = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir', 'asc');
        $status = $request->input('status');

        $columns = [
            0 => 'RoadCode',
            1 => 'RoadDescription',
            2 => 'SiteID',
            3 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'RoadCode';

        $base = MasterRoad::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('RoadCode', 'like', "%$search%")
                  ->orWhere('RoadDescription', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterRoad $m){
            return [
                'RoadID' => $m->RoadID,
                'RoadCode' => $m->RoadCode,
                'RoadDescription' => $m->RoadDescription,
                'SiteID' => $m->SiteID,
                'IsActive' => $m->IsActive,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    private function deriveCodeFromDescription(string $desc): string
    {
        // Sama persis dengan description (name) tanpa mengubah case; potong ke 50 char
        $code = (string) $desc;
        if ($code === '') { $code = 'ROAD'; }
        return mb_substr($code, 0, 50);
    }
}
