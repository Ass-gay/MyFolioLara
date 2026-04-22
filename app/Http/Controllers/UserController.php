<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Competence;
use App\Models\Entreprise;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Recuperer la premier Utulisateur
        $user = User::first();

        // Recuperer Les Experiences actives avec leurs entreprises
        $experiences = Experience::with('entreprise')->where('etat', 'Actif')->orderBy('created_at', 'desc')->get();


        // Recuperer Les Formations actives avec leurs entreprises
        $formations = Formation::with('entreprise')->where('etat', 'Actif')->orderBy('created_at', 'desc')->get();


        // Recuperer Les Projets actives de type projet avec leurs Categorie et competence
        $projets = Projet::with(['categorie', 'competences'])->where('etat', 'Actif')->where('type', 'Projet')->orderBy('created_at', 'desc')->get();


        // Recuperer Les Projets actives de type Service avec leurs Categorie et competence
        $services = Projet::with(['categorie', 'competences'])->where('etat', 'Actif')->where('type', 'Service')->orderBy('created_at', 'desc')->get();


        // Recuperer Les Competences Technique
        $competenceTechniques = Competence::where('etat', 'Actif')->where('type', 'Technique')->orderBy('nom', 'desc')->get();


        // Recuperer Les Competences Soft skills
        $competenceSoftSkills = Competence::where('etat', 'Actif')->where('type', 'Soft skills')->orderBy('nom', 'desc')->get();


        // Recuperer Touts les Competences
        $competences = Competence::where('etat', 'Actif')->orderBy('nom', 'desc')->get();


        // Recuperer Touts les Entreprises
        $entreprises = Entreprise::where('etat', 'Actif')->orderBy('nom', 'desc')->get();

        // Recuperer Touts les Entreprises
        $categories = Categorie::orderBy('nom', 'asc')->get();


        return view('welcome', compact(
            'user',
            'experiences',
            'formations',
            'projets',
            'services',
            'competenceTechniques',
            'competenceSoftSkills',
            'competences',
            'entreprises',
            'categories',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
