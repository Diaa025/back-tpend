<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salarie;

class SalarieController extends Controller
{
    public function AfficherListeSalaries(){
        
        $salaries = Salarie::with('service')->withCount('utilisations')->get();
        return view("salaries.index", compact("salaries"));
    }
    public function consulterDetails($id){
        $salarie = Salarie::findOrFail($id);
        
        
        $utilisations = $salarie->utilisations()
                                ->with('voiture')
                                ->orderBy('dateDebutUtilisation', 'desc')
                                ->get();
                                
        return view("salaries.details", compact("salarie", "utilisations"));
    }
}
