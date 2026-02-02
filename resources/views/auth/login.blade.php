@extends('layouts.app')

@section('content')
<div class="container-pro" style="padding: 6rem 0; display: flex; justify-content: center;">
    
    <div style="background: white; padding: 3rem; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); width: 100%; max-width: 450px;">
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--ink);">Bon retour !</h1>
            <p style="color: var(--muted);">Connectez-vous pour gérer votre portfolio.</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" required autofocus
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Mot de passe</label>
                <input type="password" name="password" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary" 
                    style="width: 100%; border: none; padding: 14px; font-size: 1.1rem; cursor: pointer;">
                Se connecter
            </button>
        </form>
    </div>
</div>
@endsection