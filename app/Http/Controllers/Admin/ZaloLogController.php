<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZaloLog;

class ZaloLogController extends Controller
{
    public function index()
    {
        return view('admin.zalo-logs', ['rows' => ZaloLog::latest()->paginate(30)]);
    }
}
