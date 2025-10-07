<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterDisposalRequest;
use App\Http\Requests\UpdateMasterDisposalRequest;
use App\Models\MasterDisposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DisposalMasterController extends Controller
{
    public function index()
    {
        return view('master-data.disposal.index');
    }

    public function create()
    {
        $disposal = new MasterDisposal(['IsActive' => true]);
        return view('master-data.disposal.create', compact('disposal'));
    }

    public function store(StoreMasterDisposalRequest $request)
    {
        $data = $request->validated();
        $data['DispCode'] = $this->deriveCodeFromDescription($data['DispDescription'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterDisposal::create($data);
            DB::commit();
            return redirect()->route('disposal-master.index')->with('success', 'Master Disposal berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterDisposal $disposal_master)
    {
        return view('master-data.disposal.edit', ['disposal' => $disposal_master]);
    }

    public function update(UpdateMasterDisposalRequest $request, MasterDisposal $disposal_master)
    {
        $data = $request->validated();
        $data['DispCode'] = $this->deriveCodeFromDescription($data['DispDescription'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $disposal_master->update($data);
            DB::commit();
            return redirect()->route('disposal-master.index')->with('success', 'Master Disposal berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterDisposal $disposal_master)
    {
        DB::beginTransaction();
        try {
            $disposal_master->IsActive = !$disposal_master->IsActive;
            $disposal_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $disposal_master->UpdatedDate = now();
            $disposal_master->save();
            DB::commit();

            $msg = $disposal_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('disposal-master.index')->with('success', "Master Disposal berhasil $msg.");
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
            0 => 'DispCode',
            1 => 'DispDescription',
            2 => 'SiteID',
            3 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'DispCode';

        $base = MasterDisposal::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('DispCode', 'like', "%$search%")
                  ->orWhere('DispDescription', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterDisposal $m){
            return [
                'DispID' => $m->DispID,
                'DispCode' => $m->DispCode,
                'DispDescription' => $m->DispDescription,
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
        // Sama persis dengan description (name), potong ke 50 char
        $code = (string) $desc;
        if ($code === '') { $code = 'DISPOSAL'; }
        return mb_substr($code, 0, 50);
    }
}
