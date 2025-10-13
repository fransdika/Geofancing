<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterEquipmentRequest;
use App\Http\Requests\UpdateMasterEquipmentRequest;
use App\Models\MasterEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class EquipmentMasterController extends Controller
{
    public function index()
    {
        return view('master-data.equipment.index');
    }

    public function create()
    {
        $equipment = new MasterEquipment(['IsActive' => true]);
        return view('master-data.equipment.create', compact('equipment'));
    }

    public function store(StoreMasterEquipmentRequest $request)
    {
        $data = $request->validated();
        $data['EquipmentCode'] = $this->codeFromDescription($data['EquipmentDescription'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            MasterEquipment::create($data);
            DB::commit();
            return redirect()->route('equipment-master.index')->with('success', 'Master Equipment berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterEquipment $equipment_master)
    {
        return view('master-data.equipment.edit', ['equipment' => $equipment_master]);
    }

    public function update(UpdateMasterEquipmentRequest $request, MasterEquipment $equipment_master)
    {
        $data = $request->validated();
        $data['EquipmentCode'] = $this->codeFromDescription($data['EquipmentDescription'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            $equipment_master->update($data);
            DB::commit();
            return redirect()->route('equipment-master.index')->with('success', 'Master Equipment berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    public function destroy(MasterEquipment $equipment_master)
    {
        DB::beginTransaction();
        try {
            $equipment_master->IsActive = !$equipment_master->IsActive;
            $equipment_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $equipment_master->UpdatedDate = now();
            $equipment_master->save();
            DB::commit();
            $msg = $equipment_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('equipment-master.index')->with('success', "Master Equipment berhasil $msg.");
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
            0 => 'EquipmentCode',
            1 => 'EquipmentDescription',
            2 => 'Hierarchy',
            3 => 'SiteID',
            4 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'EquipmentCode';

        $base = MasterEquipment::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('EquipmentCode', 'like', "%$search%")
                  ->orWhere('EquipmentDescription', 'like', "%$search%")
                  ->orWhere('Hierarchy', 'like', "%$search%")
                  ->orWhere('SiteID', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterEquipment $m){
            return [
                'EquipmentID' => $m->EquipmentID,
                'EquipmentCode' => $m->EquipmentCode,
                'EquipmentDescription' => $m->EquipmentDescription,
                'Hierarchy' => $m->Hierarchy,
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
        if ($code === '') { $code = 'EQUIPMENT'; }
        return mb_substr($code, 0, 50);
    }
}

