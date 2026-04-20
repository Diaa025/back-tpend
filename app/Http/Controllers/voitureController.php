<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voiture;

class VoitureController extends Controller
{
    public function AfficherListeVoitures(){
        $voitures = Voiture::all();
        return view('index', compact('voitures'));
    }
    public function AjouterVoiture(){
        $validated = request()->validate([
            'matricule' => 'required|unique:voiture,matricule',
            'marque' => 'required',
            'couleur' => 'required',
            'dateMiseEnCirculation' => 'required|date',
        ]);
        Voiture::create($validated);
        return redirect()->route('voiture.index');
    }
    public function destroy($matricule){
        $voiture = Voiture::findOrFail($matricule);
        $voiture->delete();
        return redirect()->route('voiture.index');
    }
}
