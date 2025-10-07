<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterSiteRequest;
use App\Http\Requests\UpdateMasterSiteRequest;
use App\Models\MasterSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SiteMasterController extends Controller
{
    public function index()
    {
        return view('master-data.site.index');
    }

    public function create()
    {
        $site = new MasterSite(['IsActive' => true]);
        return view('master-data.site.create', compact('site'));
    }

    public function store(StoreMasterSiteRequest $request)
    {
        $data = $request->validated();
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            // Pastikan PK tidak bentrok meski sudah divalidasi
            if (MasterSite::where('SiteID', $data['SiteID'])->exists()) {
                return back()->withInput()->with('error', 'SiteID sudah digunakan.');
            }
            // Pastikan nama unik
            if (MasterSite::where('SiteName', $data['SiteName'])->exists()) {
                return back()->withInput()->with('error', 'Nama Site sudah digunakan.');
            }

            MasterSite::create($data);
            DB::commit();
            return redirect()->route('site-master.index')->with('success', 'Master Site berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterSite $site_master)
    {
        return view('master-data.site.edit', ['site' => $site_master]);
    }

    public function update(UpdateMasterSiteRequest $request, MasterSite $site_master)
    {
        $data = $request->validated();
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        // Jangan mengubah PK
        unset($data['SiteID']);

        DB::beginTransaction();
        try {
            // Unik nama selain record ini
            $exists = MasterSite::where('SiteName', $data['SiteName'])
                ->where('SiteID', '!=', $site_master->SiteID)
                ->exists();
            if ($exists) {
                return back()->withInput()->with('error', 'Nama Site sudah digunakan.');
            }

            $site_master->update($data);
            DB::commit();
            return redirect()->route('site-master.index')->with('success', 'Master Site berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    // Toggle aktif/nonaktif (tanpa hard delete)
    public function destroy(MasterSite $site_master)
    {
        DB::beginTransaction();
        try {
            $site_master->IsActive = !$site_master->IsActive;
            $site_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $site_master->UpdatedDate = now();
            $site_master->save();
            DB::commit();

            $msg = $site_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('site-master.index')->with('success', "Master Site berhasil $msg.");
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah status: '.$e->getMessage());
        }
    }

    // DataTables server-side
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
            0 => 'SiteID',
            1 => 'SiteName',
            2 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'SiteID';

        $base = MasterSite::query();
        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function($w) use ($search){
                $w->where('SiteID', 'like', "%$search%")
                  ->orWhere('SiteName', 'like', "%$search%");
            });
        }
        if ($status === 'active') $base->where('IsActive', 1);
        if ($status === 'inactive') $base->where('IsActive', 0);

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = $rows->map(function(MasterSite $m){
            return [
                'SiteID' => $m->SiteID,
                'SiteName' => $m->SiteName,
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
}

