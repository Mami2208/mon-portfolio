@extends('layouts.app')

@section('content')
<div class="container-pro" style="padding: 6rem 0; display: flex; justify-content: center;">
    
    <div style="background: white; padding: 3rem; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); width: 100%; max-width: 500px;">
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--ink);">Créer un compte</h1>
            <p style="color: var(--muted);">Rejoignez l'administration du portfolio.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Nom</label>
                <input type="text" name="name" required autofocus
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                @error('name') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Mot de passe</label>
                <input type="password" name="password" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
            </div>

            <button type="submit" class="btn btn-primary" 
                    style="width: 100%; border: none; padding: 14px; font-size: 1.1rem; cursor: pointer;">
                S'inscrire
            </button>
            
            <div style="text-align: center; margin-top: 1rem;">
                <a href="{{ route('login') }}" style="color: #64748b; font-size: 0.9rem;">Déjà un compte ? Se connecter</a>
            </div>
        </form>
    </div>
</div>
@endsection