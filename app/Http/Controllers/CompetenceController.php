<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompetenceRequest;
use App\Http\Requests\UpdateCompetenceRequest;
use Illuminate\Http\Request;
use App\Models\Competence;



class CompetenceController extends Controller
{
    /**
     * Afficher la liste des competences
     */
    public function index()
    {
        $competences = Competence::withCount('projets')->get();
        return view("pages.admin.competence.liste", compact('competences'));
    }

    /**
     * Ajouter une competence dans la base de donnes
     */
    public function store(StoreCompetenceRequest $request)
    {
        $data = $request->validated();
        Competence::create($data);
        return redirect()->route('competences.liste')->with('success', 'Competence Ajouter avec succes');
    }

    /**
     * Modifier une competence dans la base de donnes
     */
    public function update(UpdateCompetenceRequest $request, Competence $competence)
    {
        $data = $request->validated();
        $competence->update($data);
        return redirect()->route('competences.liste')->with('success', 'Competence Mise a jour avec succes');
    }

    /**
     * Dasactiver une competence dans la base de donnes(Actif->inactif)
     */
    public function destroy(Competence $competence)
    {
        $competence->update(['etat' => 'Inactif']);
        return redirect()->route('competences.liste')->with('success', 'Competence Desactiver avec succes');
    }

    /**
     * Activer une competence dans la base de donnes(Inactif->Actif)
     */
    public function activate(Competence $competence)
    {
        $competence->update(['etat' => 'Actif']);
        return redirect()->route('competences.liste')->with('success', 'Competence Activer avec succes');
    }
}
