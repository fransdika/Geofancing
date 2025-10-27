<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;
use Throwable;

class PlanController extends Controller
{
    public function index()
    {
        return view('map');
    }

    public function mapRadius()
    {
        return view('mapRadius');
    }

    public function mapTilerRadius()
    {
        return view('mapTilerRadius');
    } 

    public function mapGuide()
    {
        return view('mapGuide');
    }

    public function getMarkersDB($ptd_id)
    {
        $ptd_id= explode(',', $ptd_id);
        
        if ($ptd_id==0 || count($ptd_id)>1) {
            $data=[];
        }else{
            $sql="SELECT * FROM F_MHR_M_RMP_getLatestPtd($ptd_id[0])";
            // echo $sql;
            $data = DB::select($sql);
        }
        // $data = DB::select("SELECT * FROM ptd_latlong");
        return response()->json($data);
    }

    public function getPtd()
    {
        $sql="SELECT * from F_MHR_M_RMP_getComparisonPTDPlanActual()";
        $data = DB::select($sql);
        return response()->json($data);
    }

    public function markersActual($ptd_id)
    {
        $sql="SELECT * FROM F_MHR_M_RMP_getActualByPTD($ptd_id)";
        $data = DB::select($sql);
        return response()->json($data);
    }



    public function getRoadSegmentPTDs($ptd)
    {
        $ptd_ex=explode('_', $ptd);

        if (count($ptd_ex)>1) {
            $data=[];
            $dataActual=[];
            $status=0;
        }else{
            $sql="
            SELECT * FROM   [dbo].[F_MHR_M_RMP_getRoadSegment]($ptd_ex[0])
            ";
            $status=1;        
            if (count(explode(',',$ptd_ex[0]))>1) {
                $data=[];
                $dataActual=[];
                $status=0;
            }else{
                $data = DB::select($sql);
                $sqlActual="SELECT TOP 3 ActualID AS id,TrDate AS Date, WayPointName AS RoadSegment, mostRoute AS MostRoute, CountLoader AS JumlahLoader,Loader 
                FROM MHR_M_RMP_ActualSummary 
                WHERE PTDID=$ptd ORDER BY MostRoute DESC
                ";
                $dataActual = DB::select($sqlActual);
            }

        }


        $r['data'] = $data;
        $r['dataActual'] = $dataActual;
        $r['func'] = 'loadRoadSegmentPtd';
        $r['status'] = $status;
        return view('plan-ptd.ajax_ptd', $r);
    } 

    public function getRoadSegmentPlan($id)
    {
        // $sql="SELECT ROW_NUMBER() OVER(ORDER BY PTD) AS ID,PTD FROM header GROUP BY PTD"
        $sql="SELECT DISTINCT a.SegmentID,SegmentName AS RoadSegment FROM MHR_M_RMP_PTD_RoadSegment a INNER JOIN  MHR_M_RMP_RoadSegment b ON a.SegmentID=b.SegmentID
        WHERE PTDID=$id
        ";
        $data = DB::select($sql);
        return response()->json($data);
    }



    public function getUnit()
    {

        return response()->json([
            ['LAT' => 115.493, 'LNG' => -2.22422, 'Unit' => 'Unit 1'],
            ['LAT' => 115.481, 'LNG' => -2.23006, 'Unit' => 'Unit 2'],
        ]);
    }
    public function drawObject()
    {

        return view('drawMap', []);
    }

    public function getUnitSupport($radius,$latitude,$longitude)
    {
        $data = DB::select("SELECT * FROM getUnitSupport($radius,$latitude,$longitude)");
        return response()->json($data);
    }



    // ##################################################################### CRUD ######################################################


    public function indexPtd()
    {
        $blobBaseUrl = config('app.blob_base_url');
        return view('plan-ptd.ptdMasterSetUp',['blobBaseUrl' => env('BLOB_BASE_URL')]);
        // return view('ptdMasterSetUpCurveLine');
    }




    public function getRoadSegmentMaster(Request $request)
    {
        $sql="SELECT RoadSegment,RoadDetailSegment,CONVERT(DECIMAL(16,8),latitude) AS latitude,CONVERT(DECIMAL(16,8),longitude) AS longitude,ISNULL(Elevasi,0) AS Elevasi,RouteX,RouteY FROM header WHERE Latitude IS NOT NULL  AND Longitude IS NOT NULL  GROUP BY RoadSegment,RoadDetailSegment,latitude,longitude,Elevasi,RouteX,RouteY";
        $data = DB::select($sql);
        $r['data'] = $data;
        $r['func'] = 'loadRoadSegmentMaster';
        $r['ptd_id'] = $request->ptd_id;
        return view('plan-ptd.ajax_ptd', $r);
    }
    public function getPTDActual($ptd)
    {
        $sql="SELECT * FROM ptdActual WHERE PtdName='$ptd' ORDER BY id";
        // echo $sql;
        $data = DB::select($sql);
        $r['data'] = $data;
        $r['func'] = 'ptd_actual';
        return view('ptd_actual', $r);
    }


    public function GetActualDetail($ptd_id)
    {
        // $sql="SELECT * FROM GetLatestActualPTD($ptd_id)";
        $sql="SELECT SegmentName AS RoadSegment,WaypointName AS WayPoint,RouteNumber,LatitudeSnap AS Latitude,LongitudeSnap AS Longitude FROM MHR_M_RMP_ActualWaypoint WHERE ActualID='$ptd_id'  ";
        $data = DB::select($sql);
        return response()->json($data);
    }




    public function saveActualPlan(Request $request)
    {
        // 1) Validate minimal input
        $validated = $request->validate([
            'id'      => 'required|integer',
            'site_id' => 'nullable|integer',
            'date'    => 'nullable|date', // yyyy-mm-dd
        ]);

        $idPtdActual = (int) $validated['id'];
        $siteId      = (int) ($validated['site_id'] ?? 2010);
        $asOfDate    = $validated['date'] ?? Carbon::now('Asia/Singapore')->toDateString();

        try {
            DB::beginTransaction();

            // ✅ Use parameter placeholders; let PDO quote the date properly
            // echo "EXEC SP_MHR_M_RMP_SavePtdActual @IdPtdActual = $idPtdActual, @SiteId = $siteId , @AsOfDate = '$asOfDate'";
            $rows = DB::select(
                'EXEC SP_MHR_M_RMP_SavePtdActual @IdPtdActual = ?, @SiteId = ?, @AsOfDate = ?',
                [$idPtdActual, $siteId, $asOfDate]
            );

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Sync completed successfully',
                'result'  => $rows[0] ?? null,
            ], 200);

        } catch (QueryException $qe) {
            DB::rollBack();

            $sqlState   = $qe->errorInfo[0] ?? null;
            $driverCode = isset($qe->errorInfo[1]) ? (int)$qe->errorInfo[1] : null;
            $driverMsg  = $qe->errorInfo[2] ?? $qe->getMessage();

            \Log::error('SavePtdActual failed (QueryException)', [
                'id'         => $idPtdActual,
                'site_id'    => $siteId,
                'as_of_date' => $asOfDate,
                'sqlstate'   => $sqlState,
                'driverCode' => $driverCode,
                'message'    => $driverMsg,
            ]);

            return response()->json([
                'status' => 0,
                'message' => 'Failed to sync header',
                'error'   => [
                    'sqlstate'   => $sqlState,
                    'driverCode' => $driverCode,
                    'message'    => $driverMsg,
                ],
            ], 500);

        } catch (Throwable $e) {
            DB::rollBack();

            \Log::error('SavePtdActual failed (Throwable)', [
                'id'         => $idPtdActual,
                'site_id'    => $siteId,
                'as_of_date' => $asOfDate,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 0,
                'message' => 'Failed to sync header',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    public function SavePtd(Request $request)
    {
        // Accept either {items:[...]} or raw [...]
        $items = $request->input('items', $request->all());
        if (!is_array($items) || empty($items)) {
            return response()->json(['ok'=>false,'error'=>'Send { "items": [...] } or raw JSON array'], 400);
        }

        // Coerce & normalize
        $norm = array_map(function ($r) {
            $f8 = fn($v) => ($v === '' || $v === null) ? null : (float)str_replace(',', '.', (string)$v);
            $f2 = fn($v) => ($v === '' || $v === null) ? null : round((float)$v, 2);

            $empty  = $f2($r['BudgetSpeedEmpty']  ?? null) ?? 0.0;
            $loaded = $f2($r['BudgetSpeedLoaded'] ?? null) ?? 0.0;
            $avg    = $f2($r['BudgetSpeedAVG']    ?? null);
            if ($avg === null) $avg = round(($empty + $loaded) / 2, 2);

            return [
                // master-ish
                'SiteID'       => (int)($r['SiteId'] ?? $r['SiteID'] ?? 0),
                'Date'         => $r['Date'] ?? Carbon::now('Asia/Singapore')->toDateString(),
                'PTDName'      => trim((string)($r['PTD'] ?? '')),
                'PTDLongName'  => trim((string)($r['PTDLongName'] ?? ($r['PTD'] ?? ''))),

                // detail-ish
                'RoadSegment'  => $r['RoadSegment'] ?? null,   // label only; RoadID stays NULL unless you map it
                'Waypoints'    => $r['Waypoints']   ?? null,   // code; WaypointID stays NULL unless you map it
                'RouteNumber'  => isset($r['RouteNumber']) ? (int)$r['RouteNumber'] : null,
                'RoutePointX'  => $f8($r['RouteX'] ?? null),
                'RoutePointY'  => $f8($r['RouteY'] ?? null),
                'Latitude'     => $f8($r['Latitude'] ?? null),
                'Longitude'    => $f8($r['Longitude'] ?? null),
                'Elevasi'      => $f2($r['Elevasi'] ?? null),
                'BSE'          => $empty,
                'BSL'          => $loaded,
                'BSAVG'        => $avg,
                'PTDSegmentID' => $r['PTDSegmentID'] ?? null,
                'WaypointID'   => $r['WayPointID'] ?? null
            ];
        }, $items);

      

        // Ensure one PTD + Date
        $ptdName = $norm[0]['PTDName'];
        $date    = $norm[0]['Date'];
        $waypoint_baru=[];
        foreach ($norm as $i => $r) {
            if ($r['PTDName'] !== $ptdName || $r['Date'] !== $date) {
                return response()->json([
                    'ok'=>false,
                    'error'=>"All rows must share the same PTD ('$ptdName') and Date ('$date'). Mismatch at index $i."
                ], 422);
            }
            if ($r['WaypointID']==-1) {
                $waypoint_baru[$i]=$r;
            }
        }
        $siteId = (int)$norm[0]['SiteID'];

        // Resolve PTD master (adjust if your canonical name field differs)
        $ptd = DB::table('MHR_M_RMP_PTD')
            ->select('PTDID','PTDCode','PTDShortName')
            ->where(function($q) use ($ptdName) {
                $q->where('PTDShortName', $ptdName)
                  ->orWhere('PTDLongName', $ptdName);
            })
            ->first();

        if (!$ptd) {
            return response()->json([
                'ok'=>false,
                'error'=>"PTD master not found for '$ptdName' (match on PTDShortName/PTDLongName)"
            ], 422);
        }

        // If you have mapping tables for RoadID/WaypointID, hook them up here:
        $resolveRoadId = fn($code) => $code !== null ? (int)$code : null;
        $resolveWaypointId = fn($code) => $code !== null ? (int)$code : null;


        try {
            DB::beginTransaction();

            // 2) Insert MASTER (PTDHeaderID is IDENTITY → use insertGetId)
            $createdBy = auth()->user()->name ?? 'system';

            // insert and get waypoint
            foreach ($waypoint_baru as $keywp => $valuewp) {
                $waypointId = DB::table('MHR_M_RMP_Waypoint')->insertGetId([
                'SiteID'        => $siteId,
                'WayPointCode'  => $valuewp['Waypoints'],
                'WayPointName'  => $valuewp['Waypoints'],
                'SegmentID'     => $valuewp['PTDSegmentID'],
                'RoutePointX'   => $valuewp['RoutePointX'],
                'RoutePointY'   => $valuewp['RoutePointY'],
                'Latitude'      => $valuewp['Latitude'],
                'Longitude'     => $valuewp['Longitude'],
                'Elevasi'       => $valuewp['Elevasi'],
                'IsActive'      => 1,
                'CreatedBy'     => $createdBy,
                ], 'WayPointID');
                $norm[$keywp]['WaypointID']=$waypointId;

            }

            // 1) Delete existing plan for this PTDID + Date
            $oldHeaderIds = DB::table('MHR_M_RMP_PlanPTDHeader')
                ->where('PTDID', $ptd->PTDID)
                ->where('Date', $date)
                ->pluck('PTDHeaderID')->all();

            if (!empty($oldHeaderIds)) {
                foreach (array_chunk($oldHeaderIds, 1000) as $chunk) {
                    DB::table('MHR_M_RMP_PlanPTDDetailSegment')->whereIn('PTDHeaderID', $chunk)->delete();
                }
                foreach (array_chunk($oldHeaderIds, 1000) as $chunk) {
                    DB::table('MHR_M_RMP_PlanPTDHeader')->whereIn('PTDHeaderID', $chunk)->delete();
                }
            }

           

            $headerId = DB::table('MHR_M_RMP_PlanPTDHeader')->insertGetId([
                'SiteID'        => $siteId,
                'Date'          => $date,
                'PTDID'         => $ptd->PTDID,
                'PTDCode'       => $ptd->PTDCode,
                'PTDShortName'  => $ptd->PTDShortName,
                'RouteGroup'    => null,
                'RouteStsGroup' => null,
                'IsActive'      => 1,
                'CreatedBy'     => $createdBy,
                // CreatedDate has a DEFAULT (sysutcdatetime())
            ], 'PTDHeaderID');

            // 3) Build details
            $nowUtc = now('UTC')->format('Y-m-d H:i:s.u');

            $detailRows = array_map(function ($r) use ($siteId, $headerId, $createdBy, $nowUtc, $resolveRoadId, $resolveWaypointId) {
                return [
                    // PTDDetailID omitted IF your table has IDENTITY or DEFAULT; see note below
                    'SiteID'        => $siteId,
                    'PTDHeaderID'   => $headerId,
                    'RoadID'        => $resolveRoadId($r['RoadSegment']),
                    'DispID'        => null,
                    'PitID'         => null,
                    'PTDSegmentID'  => $resolveWaypointId($r['PTDSegmentID']),
                    'WaypointID'    => $resolveWaypointId($r['WaypointID']),
                    'CycleTravelEmptyLoaded' => null,
                    'RoutePointX'   => $r['RoutePointX'],
                    'RoutePointY'   => $r['RoutePointY'],
                    'Latitude'      => $r['Latitude'],
                    'Longitude'     => $r['Longitude'],
                    'BudgetSpeedEmpty'  => $r['BSE'],
                    'BudgetSpeedLoaded' => $r['BSL'],
                    'BudgetSpeedAVG'    => $r['BSAVG'],
                    'Elevasi'       => $r['Elevasi'],
                    'RouteNumber'   => (string)($r['RouteNumber'] ?? ''),
                    'IsActive'      => 1,
                    'CreatedBy'     => $createdBy,
                    'CreatedDate'   => $nowUtc,
                ];
            }, $norm);
            // echo "<pre>";
            // print_r($detailRows);
            
            // echo "</pre>";
            // die();

            // 4) Insert details in safe chunks (avoid 2,100 params)
            $colsPerRow     = count($detailRows ? array_keys($detailRows[0]) : []);
            $maxRowsPerBatch= max(1, intdiv(2100, max(1, $colsPerRow)));
            $batchSize      = min(500, $maxRowsPerBatch);

            foreach (array_chunk($detailRows, $batchSize) as $chunk) {
                DB::table('MHR_M_RMP_PlanPTDDetailSegment')->insert($chunk);
            }

            DB::commit();
            // echo "<pre>";
            // print_r($detailRows);
            // echo "</pre>";
            // die();

            return response()->json([
                'status' => 1,
                'message' => 'Saved master-detail successfully',
                'PTDHeaderID' => $headerId,
                'inserted_detail' => count($detailRows),
                'ptd' => [
                    'PTDID' => $ptd->PTDID,
                    'PTDCode' => $ptd->PTDCode,
                    'PTDShortName' => $ptd->PTDShortName,
                ],
                'date' => $date,
            ], 200);

        } catch (QueryException $qe) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'DB error',
                'sqlstate' => $qe->errorInfo[0] ?? null,
                'driver_code' => $qe->errorInfo[1] ?? null,
                'error' => $qe->errorInfo[2] ?? $qe->getMessage(),
            ], 500);

        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Unexpected error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    private function extractItems(Request $request)
    {
        // a) If sent correctly: { items: [...] }
        $items = $request->input('items');

        // b) If items is a JSON string: "{...}"
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $items = $decoded;
            }
        }

        // c) If items missing, maybe raw body is the array itself: [...]
        if (!is_array($items)) {
            $raw = $request->getContent(); // raw JSON body
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                // Support either {items:[...]} or just [...]
                if (isset($decoded['items'])) {
                    $items = $decoded['items'];
                } else {
                    $items = $decoded; // assume it’s the array directly
                }
            }
        }

        return $items;
    }

    private function normalize(array $r)
    {
        $nn = function ($v) {
            if ($v === null) return null;
            if (is_string($v) && strtoupper($v) === 'NULL') return null;
            return $v;
        };
        $toInt = function ($v) {
            return ($v === null || $v === '' || strtoupper((string)$v) === 'NULL') ? null : (int)$v;
        };
        $toFloat = function ($v) {
            return ($v === null || $v === '' || strtoupper((string)$v) === 'NULL') ? null : (float)$v;
        };

        $now         = \Carbon\Carbon::now('Asia/Singapore');
        $nowDate     = $now->toDateString();          // YYYY-MM-DD
        $nowDateTime = $now->format('Y-m-d H:i:s.v'); // YYYY-MM-DD HH:MM:SS.mmm

        // start from the original item so we KEEP all keys (Budget*, Elevasi, Waypoints, etc.)
        $out = $r;

        // override/normalize fields you care about
        $out['SiteId']      = isset($r['SiteId']) ? (string)$r['SiteId'] : '';
        $out['Date']        = $nowDate;
        $out['PTD']         = $nn($r['PTD'] ?? null);
        $out['PTDLongName'] = $nn($r['PTDLongName'] ?? null);
        $out['PTDKey']      = $nn($r['PTDKey'] ?? null);
        $out['RoadSegment'] = $nn($r['RoadSegment'] ?? null);
        $out['RoadDetailSegment'] = $nn($r['Waypoints'] ?? null);

        $out['RouteNumber']   = $toInt($r['RouteNumber'] ?? null);
        $out['RouteX']        = $toFloat($r['RouteX'] ?? null);
        $out['RouteY']        = $toFloat($r['RouteY'] ?? null);
        $out['Latitude']      = $toFloat($r['Latitude'] ?? null);
        $out['Longitude']     = $toFloat($r['Longitude'] ?? null);
        $out['Status']        = $nn($r['Status'] ?? null);
        $out['RouteGroup']    = $toInt($r['RouteGroup'] ?? null);
        $out['RouteStsGroup'] = $toInt($r['RouteStsGroup'] ?? null);
        $out['StatusChange']  = $toInt($r['StatusChange'] ?? null);

        $out['LoadUtcDate'] = $nowDateTime;
        $out['CreateDate']  = $nowDateTime;
        $out['ModifDate']   = null;

        // explicitly normalize budgets if present (but KEEP provided values)
        if (array_key_exists('BudgetSpeedEmpty', $out)) {
            $out['BudgetSpeedEmpty'] = $toFloat($out['BudgetSpeedEmpty']);
        }
        if (array_key_exists('BudgetSpeedLoaded', $out)) {
            $out['BudgetSpeedLoaded'] = $toFloat($out['BudgetSpeedLoaded']);
        }
        if (array_key_exists('BudgetSpeedAVG', $out)) {
            $out['BudgetSpeedAVG'] = $toFloat($out['BudgetSpeedAVG']);
        } else {
            if ($out['BudgetSpeedEmpty'] !== null && $out['BudgetSpeedLoaded'] !== null) {
                $out['BudgetSpeedAVG'] = ($out['BudgetSpeedEmpty'] + $out['BudgetSpeedLoaded']) / 2;
            }
        }

        // normalize name casing if you sometimes send Waypoints/waypoints
        if (isset($out['Waypoints']) && !isset($out['waypoints'])) {
            $out['waypoints'] = $out['Waypoints'];
        }

        return $out;
    }
}
