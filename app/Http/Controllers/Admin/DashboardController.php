<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {

        $totalLeads = 0;

        return view('admin.dashboard', compact('totalLeads'));
    }
}