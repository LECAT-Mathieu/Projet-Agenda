<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Agenda;

class AgendaController extends Controller
{
    // Fonction pour afficher la page d'agenda + barre de progression
    public function index()
    {
        $user = Auth::user()->user_id;
        $agendaCour = Agenda::where('user_id', $user)->where('termine', 0)->get();
        $agendaTermine = Agenda::where('user_id', $user)->where('termine', 1)->get();

        //calcul pour obtenir le pourcentage de tache terminé
        $compteurs = Agenda::where('user_id', $user)->get();
        $total = $compteurs->count();
        $partielle = $agendaTermine->count();
        $pourcentage = $partielle/$total * 100;

        return view('frontOffice_Agenda', compact('agendaCour','agendaTermine','pourcentage'));
    }

    // Fonction pour créer une tâche
    public function create(Request $request)
    {
        $user = Auth::user()->user_id;
        $request['user_id'] = $user;
        $request['termine'] = 0 ; 


        $validatedData = $request->validate([
            'titre' => 'required|string',
            'description' => 'required|string',
            'echeance' => 'required|date',
            'priorite' => 'required|string',
            'user_id' => 'required|int',
            'termine' => 'required|boolean'
        ]);

        Agenda::create($validatedData);
        return redirect()->route('agenda');

    }

    // Fonction pour définir une tache comme terminé
    public function termine($id)
    {
        Agenda::where('id_agenda', $id)->update(['termine' => 1]);
        return redirect()->route('agenda');
    }

    // Fonction pour annulé une tache terminé
    public function enfaitenon($id)
    {
        Agenda::where('id_agenda', $id)->update(['termine' => 0]);
        return redirect()->route('agenda');
    }

    // Fonction pour supprimé une tache terminé
    public function destroy($id)
    {
        $id = Agenda::find($id);
        $id->delete();
        return redirect()->route('agenda');
    }

    //Fonction pour recherche une tâche
    public function recherche(Request $request)
    {
        $resultat = Agenda::where('titre', $request->recherche)->first();
        return view('frontOffice_Recherche', compact('resultat'));
    }

    // Fonction pour trié par priorité
    public function priorite()
    {
        $user = Auth::user()->user_id;
        $agendaCour = Agenda::where('user_id', $user)->where('termine', 0)->orderBy('priorite','asc')->get();
        $agendaTermine = Agenda::where('user_id', $user)->where('termine', 1)->orderBy('priorite','asc')->get();

        //calcul pour obtenir le pourcentage de tache terminé
        $compteurs = Agenda::where('user_id', $user)->get();
        $total = $compteurs->count();
        $partielle = $agendaTermine->count();
        $pourcentage = $partielle/$total * 100;

        return view('frontOffice_Agenda', compact('agendaCour','agendaTermine','pourcentage'));
    }

    // Fonction pour trié par échéance
    public function echeance()
    {
        $user = Auth::user()->user_id;
        $agendaCour = Agenda::where('user_id', $user)->where('termine', 0)->orderBy('echeance','asc')->get();
        $agendaTermine = Agenda::where('user_id', $user)->where('termine', 1)->orderBy('echeance','asc')->get();

        //calcul pour obtenir le pourcentage de tache terminé
        $compteurs = Agenda::where('user_id', $user)->get();
        $total = $compteurs->count();
        $partielle = $agendaTermine->count();
        $pourcentage = $partielle/$total * 100;

        return view('frontOffice_Agenda',compact('agendaCour','agendaTermine','pourcentage'));
    }
}
