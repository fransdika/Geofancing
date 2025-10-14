<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Schema;


class PerformanceController extends Controller
{
    public function index()
    {
        return view('mapTilerRadius');
    } 
}
