<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterWaypointRequest;
use App\Http\Requests\UpdateMasterWaypointRequest;
use App\Models\MasterWaypoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class WaypointMasterController extends Controller
{
    public function index()
    {
        return view('master-data.waypoint.index');
    }

    public function create()
    {
        $waypoint = new MasterWaypoint(['IsActive' => true]);
        return view('master-data.waypoint.create', compact('waypoint'));
    }

    public function store(StoreMasterWaypointRequest $request)
    {
        $data = $request->validated();
        $data['WayPointCode'] = $this->codeFromName($data['WayPointName'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterWaypoint::create($data);
            DB::commit();
            return redirect()->route('waypoint-master.index')->with('success', 'Master Waypoint berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterWaypoint $waypoint_master)
    {
        return view('master-data.waypoint.edit', ['waypoint' => $waypoint_master]);
    }

    public function update(UpdateMasterWaypointRequest $request, MasterWaypoint $waypoint_master)
    {
        $data = $request->validated();
        $data['WayPointCode'] = $this->codeFromName($data['WayPointName'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $waypoint_master->update($data);
            DB::commit();
            return redirect()->route('waypoint-master.index')->with('success', 'Master Waypoint berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterWaypoint $waypoint_master)
    {
        DB::beginTransaction();
        try {
            $waypoint_master->IsActive = !$waypoint_master->IsActive;
            $waypoint_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $waypoint_master->UpdatedDate = now();
            $waypoint_master->save();
            DB::commit();
            $msg = $waypoint_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('waypoint-master.index')->with('success', "Master Waypoint berhasil $msg.");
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
            0 => 'WayPointCode',
            1 => 'WayPointName',
            2 => 'SegmentID',
            3 => 'SiteID',
            4 => 'RoutePointX',
            5 => 'RoutePointY',
            6 => 'Latitude',
            7 => 'Longitude',
            8 => 'Elevasi',
            9 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'WayPointCode';

        $base = MasterWaypoint::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('WayPointCode', 'like', "%$search%")
                  ->orWhere('WayPointName', 'like', "%$search%")
                  ->orWhere('SegmentID', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterWaypoint $m){
            return [
                'WayPointID' => $m->WayPointID,
                'WayPointCode' => $m->WayPointCode,
                'WayPointName' => $m->WayPointName,
                'SegmentID' => $m->SegmentID,
                'SiteID' => $m->SiteID,
                'RoutePointX' => $m->RoutePointX,
                'RoutePointY' => $m->RoutePointY,
                'Latitude' => $m->Latitude,
                'Longitude' => $m->Longitude,
                'Elevasi' => $m->Elevasi,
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

    private function codeFromName(string $name): string
    {
        $code = (string) $name;
        if ($code === '') { $code = 'WAYPOINT'; }
        return mb_substr($code, 0, 50);
    }
}
