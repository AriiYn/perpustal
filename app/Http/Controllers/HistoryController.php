<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class HistoryController extends Controller
{
    public function showActivityLogs()
    {
        $logs = ActivityLog::with('user')->latest()->get();
        return view('admin.history.index', compact('logs'));
    }
}
