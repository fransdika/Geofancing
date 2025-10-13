<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterPitRequest;
use App\Http\Requests\UpdateMasterPitRequest;
use App\Models\MasterPit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PitMasterController extends Controller
{
    public function index()
    {
        return view('master-data.pit.index');
    }

    public function create()
    {
        $pit = new MasterPit(['IsActive' => true]);
        return view('master-data.pit.create', compact('pit'));
    }

    public function store(StoreMasterPitRequest $request)
    {
        $data = $request->validated();
        $data['PitCode'] = $this->codeFromDescription($data['PitDescription'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterPit::create($data);
            DB::commit();
            return redirect()->route('pit-master.index')->with('success', 'Master Pit berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterPit $pit_master)
    {
        return view('master-data.pit.edit', ['pit' => $pit_master]);
    }

    public function update(UpdateMasterPitRequest $request, MasterPit $pit_master)
    {
        $data = $request->validated();
        $data['PitCode'] = $this->codeFromDescription($data['PitDescription'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $pit_master->update($data);
            DB::commit();
            return redirect()->route('pit-master.index')->with('success', 'Master Pit berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterPit $pit_master)
    {
        DB::beginTransaction();
        try {
            $pit_master->IsActive = !$pit_master->IsActive;
            $pit_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $pit_master->UpdatedDate = now();
            $pit_master->save();
            DB::commit();
            $msg = $pit_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('pit-master.index')->with('success', "Master Pit berhasil $msg.");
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
            0 => 'PitCode',
            1 => 'PitDescription',
            2 => 'SiteID',
            3 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'PitCode';

        $base = MasterPit::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('PitCode', 'like', "%$search%")
                  ->orWhere('PitDescription', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterPit $m){
            return [
                'PitID' => $m->PitID,
                'PitCode' => $m->PitCode,
                'PitDescription' => $m->PitDescription,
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

    private function codeFromDescription(string $desc): string
    {
        $code = (string) $desc;
        if ($code === '') { $code = 'PIT'; }
        return mb_substr($code, 0, 50);
    }
}
