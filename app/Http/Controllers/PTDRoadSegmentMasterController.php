<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterPTDRoadSegmentRequest;
use App\Http\Requests\UpdateMasterPTDRoadSegmentRequest;
use App\Models\MasterPTD;
use App\Models\MasterRoadSegment;
use App\Models\MasterPTDRoadSegment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PTDRoadSegmentMasterController extends Controller
{
    public function index()
    {
        $ptds = MasterPTD::orderBy('PTDShortName')->get(['PTDID', 'PTDShortName', 'PTDCode']);
        return view('master-data.ptd-road-segment.index', compact('ptds'));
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
        $ptdId = $request->input('ptd_id');

        $columns = [
            0 => 'ptd.PTDShortName',
            1 => 'segment.SegmentName',
            2 => 'link.IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'ptd.PTDShortName';

        $base = MasterPTDRoadSegment::query()
            ->from('MHR_M_RMP_PTD_RoadSegment as link')
            ->join('MHR_M_RMP_PTD as ptd', 'ptd.PTDID', '=', 'link.PTDID')
            ->join('MHR_M_RMP_RoadSegment as segment', 'segment.SegmentID', '=', 'link.SegmentID')
            ->select([
                'link.PTD_RoadSegmentID',
                'link.PTDID',
                'link.SegmentID',
                'link.IsActive',
                'link.CreatedDate',
                'link.UpdatedDate',
                'ptd.PTDShortName',
                'ptd.PTDLongName',
                'ptd.PTDCode',
                'segment.SegmentName',
                'segment.SegmentCode',
            ]);

        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function ($q) use ($search) {
                $q->where('ptd.PTDShortName', 'like', "%$search%")
                  ->orWhere('ptd.PTDLongName', 'like', "%$search%")
                  ->orWhere('segment.SegmentName', 'like', "%$search%");
            });
        }

        if ($status === 'active') {
            $base->where('link.IsActive', 1);
        } elseif ($status === 'inactive') {
            $base->where('link.IsActive', 0);
        }

        if ($ptdId) {
            $base->where('link.PTDID', $ptdId);
        }

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function ($row) {
            return [
                'id' => $row->PTD_RoadSegmentID,
                'PTDShortName' => $row->PTDShortName,
                'PTDLongName' => $row->PTDLongName,
                'SegmentName' => $row->SegmentName,
                'IsActive' => (bool) $row->IsActive,
                'PTDID' => $row->PTDID,
                'SegmentID' => $row->SegmentID,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function create()
    {
        $ptds = MasterPTD::orderBy('PTDShortName')->get(['PTDID', 'PTDShortName', 'PTDCode']);
        $segments = MasterRoadSegment::orderBy('SegmentName')->get(['SegmentID', 'SegmentName', 'SegmentCode']);

        return view('master-data.ptd-road-segment.create', compact('ptds', 'segments'));
    }

    public function store(StoreMasterPTDRoadSegmentRequest $request)
    {
        $data = $request->validated();
        $createdBy = optional(auth()->user())->name ?? 'system';
        $now = now();

        DB::beginTransaction();
        try {
            $alreadyLinked = MasterPTDRoadSegment::query()
                ->where('PTDID', $data['PTDID'])
                ->whereIn('SegmentID', $data['SegmentIDs'])
                ->pluck('SegmentID')
                ->all();

            $toInsert = array_values(array_diff($data['SegmentIDs'], $alreadyLinked));

            foreach ($toInsert as $segmentId) {
                MasterPTDRoadSegment::create([
                    'PTDID' => $data['PTDID'],
                    'SegmentID' => $segmentId,
                    'IsActive' => true,
                    'CreatedBy' => $createdBy,
                    'CreatedDate' => $now,
                ]);
            }

            DB::commit();

            $message = count($toInsert)
                ? count($toInsert).' Road Segment berhasil ditautkan.'
                : 'Semua Road Segment yang dipilih sudah terhubung sebelumnya.';

            return redirect()->route('ptd-road-segment-master.index')
                ->with('success', $message);
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterPTDRoadSegment $ptd_road_segment_master)
    {
        $ptdRoadSegment = $ptd_road_segment_master;
        $ptds = MasterPTD::orderBy('PTDShortName')->get(['PTDID', 'PTDShortName', 'PTDCode']);
        $segments = MasterRoadSegment::orderBy('SegmentName')->get(['SegmentID', 'SegmentName', 'SegmentCode']);

        return view('master-data.ptd-road-segment.edit', compact('ptdRoadSegment', 'ptds', 'segments'));
    }

    public function update(UpdateMasterPTDRoadSegmentRequest $request, MasterPTDRoadSegment $ptd_road_segment_master)
    {
        $data = $request->validated();
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $duplicate = MasterPTDRoadSegment::query()
                ->where('PTDID', $data['PTDID'])
                ->where('SegmentID', $data['SegmentID'])
                ->where('PTD_RoadSegmentID', '!=', $ptd_road_segment_master->PTD_RoadSegmentID)
                ->exists();

            if ($duplicate) {
                return back()->withInput()
                    ->with('error', 'Kombinasi PTD dan Road Segment sudah ada.');
            }

            $ptd_road_segment_master->update($data);
            DB::commit();

            return redirect()->route('ptd-road-segment-master.index')
                ->with('success', 'Relasi PTD - Road Segment berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterPTDRoadSegment $ptd_road_segment_master)
    {
        DB::beginTransaction();
        try {
            $ptd_road_segment_master->IsActive = !$ptd_road_segment_master->IsActive;
            $ptd_road_segment_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $ptd_road_segment_master->UpdatedDate = now();
            $ptd_road_segment_master->save();
            DB::commit();

            $message = $ptd_road_segment_master->IsActive
                ? 'Relasi berhasil diaktifkan.'
                : 'Relasi berhasil dinonaktifkan.';

            return redirect()->route('ptd-road-segment-master.index')
                ->with('success', $message);
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah status: '.$e->getMessage());
        }
    }
}
