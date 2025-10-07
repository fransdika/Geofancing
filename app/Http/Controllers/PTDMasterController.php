<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMasterPTDRequest;
use App\Http\Requests\UpdateMasterPTDRequest;
use App\Models\MasterPTD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PTDMasterController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));
        $status = $request->get('status'); // all|active|inactive

        $query = MasterPTD::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('PTDCode', 'like', "%$q%")
                  ->orWhere('PTDShortName', 'like', "%$q%")
                  ->orWhere('PTDLongName', 'like', "%$q%");
            });
        }

        if ($status === 'active') {
            $query->where('IsActive', 1);
        } elseif ($status === 'inactive') {
            $query->where('IsActive', 0);
        }

        $ptds = $query->orderBy('PTDCode')->paginate(10)->withQueryString();

        return view('master-data.ptd.index', compact('ptds', 'q', 'status'));
    }

    public function create()
    {
        $ptd = new MasterPTD([ 'IsActive' => true ]);
        return view('master-data.ptd.create', compact('ptd'));
    }

    public function store(StoreMasterPTDRequest $request)
    {
        $data = $request->validated();
        $data['PTDCode'] = $this->generateCode($data['PTDShortName'] ?? '');
        $data['IsActive'] = $data['IsActive'] ?? true;
        $data['CreatedBy'] = optional(auth()->user())->name ?? 'system';

        DB::beginTransaction();
        try {
            // Pastikan kode unik (dibentuk dari short name)
            if (MasterPTD::where('PTDCode', $data['PTDCode'])->exists()) {
                return back()->withInput()->with('error', 'Kode PTD (dari Nama Singkat) sudah digunakan.');
            }
            MasterPTD::create($data);
            DB::commit();
            return redirect()->route('ptd-master.index')
                ->with('success', 'Master PTD berhasil dibuat.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: '.$e->getMessage());
        }
    }

    public function edit(MasterPTD $ptd_master)
    {
        return view('master-data.ptd.edit', [ 'ptd' => $ptd_master ]);
    }

    public function update(UpdateMasterPTDRequest $request, MasterPTD $ptd_master)
    {
        $data = $request->validated();
        $data['PTDCode'] = $this->generateCode($data['PTDShortName'] ?? '');
        $data['UpdatedBy'] = optional(auth()->user())->name ?? 'system';
        $data['UpdatedDate'] = now();

        DB::beginTransaction();
        try {
            // Pastikan kode unik selain record ini
            $exists = MasterPTD::where('PTDCode', $data['PTDCode'])
                ->where('PTDID', '!=', $ptd_master->PTDID)
                ->exists();
            if ($exists) {
                return back()->withInput()->with('error', 'Kode PTD (dari Nama Singkat) sudah digunakan.');
            }
            $ptd_master->update($data);
            DB::commit();
            return redirect()->route('ptd-master.index')
                ->with('success', 'Master PTD berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: '.$e->getMessage());
        }
    }

    // Tidak ada hard delete — toggle IsActive
    public function destroy(MasterPTD $ptd_master)
    {
        DB::beginTransaction();
        try {
            $ptd_master->IsActive = !$ptd_master->IsActive;
            $ptd_master->UpdatedBy = optional(auth()->user())->name ?? 'system';
            $ptd_master->UpdatedDate = now();
            $ptd_master->save();
            DB::commit();

            $msg = $ptd_master->IsActive ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->route('ptd-master.index')
                ->with('success', "Master PTD berhasil $msg.");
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
        $status = $request->input('status'); // optional filter

        $columns = [
            0 => 'PTDCode',
            1 => 'PTDShortName',
            2 => 'PTDLongName',
            3 => 'SiteID',
            4 => 'IsActive',
        ];
        $orderCol = $columns[$orderColIdx] ?? 'PTDCode';

        $base = MasterPTD::query();

        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function ($w) use ($search) {
                $w->where('PTDCode', 'like', "%$search%")
                  ->orWhere('PTDShortName', 'like', "%$search%")
                  ->orWhere('PTDLongName', 'like', "%$search%");
            });
        }
        if ($status === 'active') {
            $base->where('IsActive', 1);
        } elseif ($status === 'inactive') {
            $base->where('IsActive', 0);
        }

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function (MasterPTD $m) {
            return [
                'PTDCode' => $m->PTDCode,
                'PTDShortName' => $m->PTDShortName,
                'PTDLongName' => $m->PTDLongName,
                'SiteID' => $m->SiteID,
                'IsActive' => $m->IsActive,
                'id' => $m->PTDID,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    private function generateCode(string $shortName): string
    {
        // Sama persis dengan PTDShortName, hanya dibatasi 50 karakter sesuai kolom
        $code = (string) $shortName;
        if ($code === '') {
            $code = 'PTD';
        }
        return mb_substr($code, 0, 50);
    }
}
