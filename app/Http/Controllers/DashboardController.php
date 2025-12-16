<?php

namespace App\Http\Controllers;

use App\Services\SystemInfoService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index(SystemInfoService $systemInfo)
    {
        $systemInfo = $systemInfo->getAllInfo();
        
        return view('dashboard', compact('systemInfo'));
    }
}
