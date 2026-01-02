<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class adminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

//     public function generate($kode)
// {
//     return QrCode::size(200)->generate(url('/verify/' . $kode));
// }
}