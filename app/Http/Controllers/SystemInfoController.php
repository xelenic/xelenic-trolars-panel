<?php

namespace App\Http\Controllers;

use App\Services\SystemInfoService;
use Illuminate\Http\Request;

class SystemInfoController extends Controller
{

    public function index(SystemInfoService $systemInfo)
    {
        $info = $systemInfo->getAllInfo();
        return view('system.index', compact('info'));
    }

    public function api(SystemInfoService $systemInfo)
    {
        return response()->json($systemInfo->getAllInfo());
    }
}
