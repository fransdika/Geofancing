<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterRoadSegmentRequest;
use App\Http\Requests\UpdateMasterRoadSegmentRequest;
use App\Models\MasterRoadSegment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class RoadSegmentMasterController extends Controller
{
    public function index()
    {
        return view('master-data.road-segment.index');
    }

    public function create()
    {
        $segment = new MasterRoadSegment(['IsActive' => true]);
        return view('master-data.road-segment.create', compact('segment'));
    }

    public function store(StoreMasterRoadSegmentRequest $request)
    {
        $data = $request->validated();
        $data['SegmentCode'] = $this->deriveCodeFromName($data['SegmentName'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterRoadSegment::create($data);
            DB::commit();
            return redirect()->route('road-segment-master.index')->with('success', 'Master Road Segment berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterRoadSegment $road_segment_master)
    {
        return view('master-data.road-segment.edit', ['segment' => $road_segment_master]);
    }

    public function update(UpdateMasterRoadSegmentRequest $request, MasterRoadSegment $road_segment_master)
    {
        $data = $request->validated();
        $data['SegmentCode'] = $this->deriveCodeFromName($data['SegmentName'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $road_segment_master->update($data);
            DB::commit();
            return redirect()->route('road-segment-master.index')->with('success', 'Master Road Segment berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterRoadSegment $road_segment_master)
    {
        DB::beginTransaction();
        try {
            $road_segment_master->IsActive = !$road_segment_master->IsActive;
            $road_segment_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $road_segment_master->UpdatedDate = now();
            $road_segment_master->save();
            DB::commit();
            $msg = $road_segment_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('road-segment-master.index')->with('success', "Master Road Segment berhasil $msg.");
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
            0 => 'SegmentCode',
            1 => 'SegmentName',
            2 => 'SiteID',
            3 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'SegmentCode';

        $base = MasterRoadSegment::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('SegmentCode', 'like', "%$search%")
                  ->orWhere('SegmentName', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterRoadSegment $m){
            return [
                'SegmentID' => $m->SegmentID,
                'SegmentCode' => $m->SegmentCode,
                'SegmentName' => $m->SegmentName,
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

    private function deriveCodeFromName(string $name): string
    {
        $code = (string) $name;
        if ($code === '') { $code = 'SEGMENT'; }
        return mb_substr($code, 0, 50);
    }
}
