<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function halamanAntrianSisduk()
    {
        return view('smart-governance.admin.sisduk');
    }

    public function halamanSuperSisduk()
    {
        return view('smart-governance.admin.super');
    }

    public function halamanAdminUtama()
    {
        return view('smart-governance.admin.layouts.admin');
    }

    public function halamanAntrianPedas()
    {
        return redirect()->route('pedas.index');
    }

    public function halamanDashboard()
    {
        return view('smart-governance.admin.dashboard');
    }
}
