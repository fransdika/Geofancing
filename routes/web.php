<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MapController;
use App\Http\Controllers\PTDMasterController;
use App\Http\Controllers\SiteMasterController;
use App\Http\Controllers\RoadMasterController;
use App\Http\Controllers\DisposalMasterController;
use App\Http\Controllers\RoadSegmentMasterController;
use App\Http\Controllers\WaypointMasterController;
use App\Http\Controllers\PitMasterController;
use App\Http\Controllers\EquipmentMasterController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PTDRoadSegmentMasterController;
use App\Http\Controllers\BoundaryController;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/', [MapController::class, 'index']);
Route::get('/api/markers', [MapController::class, 'getMarkers']);
Route::get('/api/markersDB/{ptd_id}', [MapController::class, 'getMarkersDB']);
Route::get('/api/units', [MapController::class, 'getUnit']);
Route::get('/api/ptds', [MapController::class, 'getPtd']);
Route::get('/draw', [MapController::class, 'drawObject']);
Route::get('/mapRadius', [MapController::class, 'mapRadius']);
Route::get('/mapCurvePolyline', [MapController::class, 'mapCurvePolyline']);
Route::get('/mapTilerRadius', [MapController::class, 'mapTilerRadius']);
Route::get('/ptdMasterSetUp', [MapController::class, 'indexPtd']);
Route::get('/mapGuide', [MapController::class, 'mapGuide']);
Route::get('/api/getUnitSupport/{radius}/{lat}/{lng}', [MapController::class, 'getUnitSupport']);

// CRUD
Route::get('/api/getRoadSegmentPTDs/{ptd}', [MapController::class, 'getRoadSegmentPTDs']);
Route::get('/api/getRoadSegmentMaster', [MapController::class, 'getRoadSegmentMaster']);
Route::get('/api/getPTDActual/{ptd}', [MapController::class, 'getPTDActual']);
Route::get('/api/markersActual/{ptd}', [MapController::class, 'markersActual']);
Route::get('/api/getRoadSegmentPlan/{id}', [MapController::class, 'getRoadSegmentPlan']);



Route::redirect('/', '/ptdMasterSetUp');


// END CRUD


Route::get('/mapTiles', function () {
    return view('mapTiles');
});


Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/test-db', function () {
    try {
        $result = DB::select('SELECT * FROM ptd_latlong');
        return response()->json($result);
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});



Route::post('/save-geojson', function (Request $request) {
    $data = $request->input('geojson');

    $json = json_encode($data);

    file_put_contents(storage_path('app/public/map_data.json'), $json);

    return response()->json(['message' => 'Saved successfully']);
});


// Place data route BEFORE resource to avoid being captured by {ptd_master}
Route::get('ptd-master/data', [PTDMasterController::class, 'data'])->name('ptd-master.data');
Route::resource('ptd-master', PTDMasterController::class);

// Master Site routes (data before resource to avoid show conflict)
Route::get('site-master/data', [SiteMasterController::class, 'data'])->name('site-master.data');
Route::resource('site-master', SiteMasterController::class);

// Master Road routes
Route::get('road-master/data', [RoadMasterController::class, 'data'])->name('road-master.data');
Route::resource('road-master', RoadMasterController::class);

// Master Disposal routes
Route::get('disposal-master/data', [DisposalMasterController::class, 'data'])->name('disposal-master.data');
Route::resource('disposal-master', DisposalMasterController::class);

// Master Road Segment routes
Route::get('road-segment-master/data', [RoadSegmentMasterController::class, 'data'])->name('road-segment-master.data');
Route::resource('road-segment-master', RoadSegmentMasterController::class);

// Master PTD - Road Segment routes
Route::get('ptd-road-segment-master/data', [PTDRoadSegmentMasterController::class, 'data'])->name('ptd-road-segment-master.data');
Route::resource('ptd-road-segment-master', PTDRoadSegmentMasterController::class);

// Master Waypoint routes
Route::get('waypoint-master/data', [WaypointMasterController::class, 'data'])->name('waypoint-master.data');
Route::resource('waypoint-master', WaypointMasterController::class);

// Master Pit routes
Route::get('pit-master/data', [PitMasterController::class, 'data'])->name('pit-master.data');
Route::resource('pit-master', PitMasterController::class);

// Master Equipment routes
Route::get('equipment-master/data', [EquipmentMasterController::class, 'data'])->name('equipment-master.data');
Route::resource('equipment-master', EquipmentMasterController::class);



//########################################################################### From ERD ###########################################################################

// Route::get('/', [MapController::class, 'index']);
// Route::get('/api/ptd-plan-markers', [PlanController::class, 'getMarkers']);
Route::get('/api/ptd-plan-markersDB/{ptd_id}', [PlanController::class, 'getMarkersDB']);
Route::get('/api/ptd-plan-ptds', [PlanController::class, 'getPtd']);

Route::get('/ptd-plan', [PlanController::class, 'indexPtd']);
Route::get('/mapGuide', [PlanController::class, 'mapGuide']);


// CRUD
Route::get('/api/ptd-plan-getRoadSegmentPTDs/{ptd}', [PlanController::class, 'getRoadSegmentPTDs']);
Route::get('/api/ptd-plan-getRoadSegmentMaster', [PlanController::class, 'getRoadSegmentMaster']);
Route::get('/api/ptd-plan-getPTDActual/{ptd}', [PlanController::class, 'getPTDActual']);
Route::get('/api/ptd-plan-markersActual/{ptd}', [PlanController::class, 'markersActual']);
Route::get('/api/ptd-plan-getRoadSegmentPlan/{id}', [PlanController::class, 'getRoadSegmentPlan']);


//########################################################################### From ERD ###########################################################################


// Create Boundaries sample:


Route::get('/boundaries', [BoundaryController::class, 'index'])->name('boundaries.index');
Route::get('/api/boundaries', [BoundaryController::class, 'list'])->name('boundaries.list');
Route::post('/api/boundaries', [BoundaryController::class, 'save'])->name('boundaries.save');
