@extends('layouts.app')

@section('content')
<section class="contact-section" style="padding: 4rem 0;">
    <div class="container-pro">
        
        <div class="contact-header" style="text-align: center; margin-bottom: 3rem;">
            <h2 style="font-size: 2.5rem; font-weight: 800; color: var(--ink);">
                Me Contacter <span style="color:var(--pink)">.</span>
            </h2>
            <p style="color:var(--muted); margin-top: 0.5rem;">
                Un projet ? Une question ? N'hésitez pas à m'écrire.
            </p>
        </div>

        <div class="contact-wrapper" style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem; background: #fff; border-radius: 24px; padding: 3rem; box-shadow: 0 10px 40px rgba(0,0,0,0.05);">
            
            {{-- COLONNE GAUCHE : INFOS --}}
            <div class="contact-info">
                <h3 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--ink);">Restons en contact</h3>
                <p style="color: #64748b; line-height: 1.6; margin-bottom: 2rem;">
                    Je suis actuellement disponible pour des opportunités de stage ou d'alternance.
                </p>

                <div class="info-item" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="icon-circle" style="width: 45px; height: 45px; background: #f3e8ff; color: #9333ea; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.85rem; color: #94a3b8; font-weight: 600;">Email</span>
                        <a href="mailto:ton.email@example.com" style="color: var(--ink); text-decoration: none; font-weight: 600;">mamependadiaw176@gmail.com</a>
                    </div>
                </div>

                <div class="info-item" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="icon-circle" style="width: 45px; height: 45px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.85rem; color: #94a3b8; font-weight: 600;">Localisation</span>
                        <span style="color: var(--ink); font-weight: 600;">Dakar, Sénégal</span>
                    </div>
                </div>

                {{-- Réseaux Sociaux --}}
                <div style="margin-top: 2rem;">
                    <a href="https://www.linkedin.com/in/mame-penda-diaw-4775952a2/" target="_blank" style="margin-right: 15px; color: #94a3b8; transition: color 0.3s; font-weight: 600; text-decoration: none;" 
                       onmouseover="this.style.color='#0077b5'" 
                       onmouseout="this.style.color='#94a3b8'">
                        LinkedIn
                    </a>

                    <a href="https://github.com/Mami2208" target="_blank" style="color: #94a3b8; transition: color 0.3s; font-weight: 600; text-decoration: none;" 
                       onmouseover="this.style.color='#333'" 
                       onmouseout="this.style.color='#94a3b8'">
                        GitHub
                    </a>
                </div>

            {{-- COLONNE DROITE : FORMULAIRE --}}
            <div class="contact-form">
                
                @if(session('success'))
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label for="name" style="display: block; font-size: 0.9rem; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Nom complet</label>
                        <input type="text" name="name" id="name" required 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none; transition: border 0.3s;"
                               onfocus="this.style.borderColor='#f472b6'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" style="display: block; font-size: 0.9rem; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" name="email" id="email" required 
                               style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none; transition: border 0.3s;"
                               onfocus="this.style.borderColor='#f472b6'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="message" style="display: block; font-size: 0.9rem; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Message</label>
                        <textarea name="message" id="message" rows="5" required 
                                  style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none; transition: border 0.3s; resize: vertical;"
                                  onfocus="this.style.borderColor='#f472b6'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                    </div>

                    <button type="submit" 
                            style="background: linear-gradient(135deg, var(--violet) 0%, var(--pink) 100%); color: white; padding: 14px 28px; border: none; border-radius: 50px; font-weight: 600; cursor: pointer; transition: transform 0.2s; width: 100%;">
                        Envoyer le message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

{{-- Petit CSS responsive interne pour gérer le mobile --}}
<style>
    @media (max-width: 768px) {
        .contact-wrapper {
            grid-template-columns: 1fr !important;
            padding: 2rem !important;
        }
    }
</style>
@endsection