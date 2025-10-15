<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\frontOffice_User_Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;

class UserController extends Controller
{
    public function index()
    {
        return view('frontOffice_Connexion');
    }

    public function store(frontOffice_User_Request $request)
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);
        return redirect()->route('homepage')->with('success','Nouveau Compte Crée');
    }

    public function connexion(Request $request)
    {
        $request->validate([
            'identifiant' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifiant = $request->identifiant;
        $password = $request->password;

        $user = User::where('identifiant', $identifiant)->first();

        if($user && Hash::check($password, $user->password))
        {
            Auth::login($user);
            $request->session()->regenerate();
            $test = Auth::check();
            $test = Auth::user()->identifiant ;
            //dd($test);
            return redirect()->route('homepage');
        }
    }
    // Deconnecter l'utilisateur
    public function deconnexion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('homepage')->with('succes','Vous êtes bien déconnecté.');
    }
}
