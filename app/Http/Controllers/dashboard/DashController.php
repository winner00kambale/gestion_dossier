<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Attribution;
use App\Models\OMP;
use App\Models\Prevenu;
use App\Models\RE;
use Attribute;
use Illuminate\Http\Request;

class DashController extends Controller
{
    public function index(){
        $officiers = OMP::count();
        $prevenus = Prevenu::count();
        $atrib = Attribution::count();
        $dossiers = RE::count();
        return view('dashBoard.index.index', compact('officiers','prevenus','atrib','dossiers'));
    }

    public function getRapport(){
        return view('rapports.index');
    }
}
