<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Option;

class EtudiantController extends Controller
{
    //
    public function createEtudiant(Request $request)
{
    $validation = $request->validate([
        'Nom' => 'required',
        'Prenom' => 'required',
        'Ville' => 'required',
        'Sexe' => 'required',
        'codopt' => 'required',
        'Datnais' => 'required'
    ]);

    if ($validation) {
        $etudiant = new Etudiant();
        $etudiant->Nom = $request->Nom;
        $etudiant->Prenom = $request->Prenom;
        $etudiant->Ville = $request->Ville;
        $etudiant->Sexe = $request->Sexe;
        $etudiant->codopt = $request->codopt; 
        $etudiant->Datnais = $request->Datnais;

        $etudiant->save();
        session()->flash('success', 'Étudiant enregistré avec succès');

        return redirect('/')->with('success'); 
    } else {
        return back()->withErrors($validation); 
    }
}


    public function MyOption(){
        $options =Option::all();
        return view('welcome',compact('options'));
    }
    // public function MyOption1(){
       
    //     return view('recherche',compact('myoptions'));
    // }
    public function read(){
        $etudiants =Etudiant::all();
        $myoptions =Option::all();
        return view('recherche',compact('etudiants','myoptions'));
    }
    public function read1(){
        $etudiants =Etudiant::all();
        $myoptions =Option::all();
        return view('index',compact('etudiants','myoptions'));
    }
    
    public function search(Request $request)
{
    
    $keyword = $request->input('codopt');
    $myoptions =Option::all();
    $etudiants = Etudiant::where('codopt', 'LIKE', "%$keyword%")->get();;

    return view('recherche',compact('etudiants','myoptions'));
}
    public function search1(Request $request)
{
    
    $keyword = $request->input('codopt');
    $myoptions =Option::all();
    $etudiants = Etudiant::where('codopt', 'LIKE', "%$keyword%")->get();;

    return view('index',compact('etudiants','myoptions'));
}
}
