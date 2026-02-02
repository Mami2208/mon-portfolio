@extends('layouts.app')

@section('content')
<div class="container-pro">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: var(--ink);">Ajouter un projet</h1>
        <a href="{{ route('admin.projects.index') }}" style="color: #64748b; text-decoration: none;">&larr; Retour à la liste</a>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
        
        {{-- CORRECTION ICI : admin.projects.store --}}
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Titres --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Titre (FR)</label>
                    <input type="text" name="title_fr" value="{{ old('title_fr') }}" required>
                </div>
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Titre (EN)</label>
                    <input type="text" name="title_en" value="{{ old('title_en') }}" required>
                </div>
            </div>

            {{-- Descriptions --}}
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Description (FR)</label>
                <textarea name="description_fr" rows="4" required>{{ old('description_fr') }}</textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Description (EN)</label>
                <textarea name="description_en" rows="4" required>{{ old('description_en') }}</textarea>
            </div>

            {{-- Techs & Image --}}
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Technologies (séparées par des virgules)</label>
                <input type="text" name="technologies" value="{{ old('technologies') }}" placeholder="Ex: Laravel, VueJS, Tailwind">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Image du projet</label>
                <input type="file" name="image" style="padding: 10px; border: 1px dashed #cbd5e1;">
            </div>

            {{-- Liens --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 2rem;">
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Lien GitHub</label>
                    <input type="url" name="github_link" value="{{ old('github_link') }}">
                </div>
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:600;">Lien Démo</label>
                    <input type="url" name="demo_link" value="{{ old('demo_link') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">
                Enregistrer le projet
            </button>
        </form>
    </div>
</div>
@endsection