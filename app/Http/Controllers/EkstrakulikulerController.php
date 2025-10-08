<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakulikuler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class EkstrakulikulerController extends Controller
{
   public function index(): \Illuminate\Contracts\View\View {
        $ekstrakulikulers = Ekstrakulikuler::all();

        return view('ekstrakulikuler', compact('ekstrakulikulers'));
    }
}