<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class PortfolioController extends Controller
{
    // Page d'accueil
    public function home()
    {
        // On prend les 3 derniers projets pour l'accueil
        $projects = Project::latest()->take(3)->get(); 
        return view('portfolio.home', compact('projects'));
    }

    // Page À propos
    public function about()
    {
        return view('portfolio.about');
    }

    // Page Projets (Tous les projets)
    public function projects()
    {
        $projects = Project::latest()->get();
        return view('portfolio.projects', compact('projects'));
    }

    // Page Contact (Affichage)
    public function contact()
    {
        return view('portfolio.contact');
    }

    // Gestion de la langue
    public function lang($locale)
    {
        if (!in_array($locale, ['fr', 'en'])) {
            $locale = 'fr';
        }

        Session::put('locale', $locale);
        App::setLocale($locale);

        return redirect()->back();
    }

    // Traitement du formulaire de contact
    // J'ai renommé cette fonction 'sendMessage' pour correspondre à votre erreur
    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Pour l’instant on ne stocke pas, on affiche juste un message de succès
        // Assurez-vous d'avoir la clé de traduction 'portfolio.contact_success' ou mettez un texte brut
        $message = __('portfolio.contact_success') ?? 'Message envoyé avec succès !';

        return back()->with('success', $message);
    }
}