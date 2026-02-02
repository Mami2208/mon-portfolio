@extends('layouts.app')

@section('content')
<div class="container-pro" style="padding: 4rem 0; max-width: 900px;">
    
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: var(--ink);">Modifier le projet</h1>
        <p style="color: var(--muted);">Mettez à jour les informations de : <strong>{{ $project->title_fr }}</strong></p>
    </div>

    {{-- Attention à la route : projects.update --}}
    <form action="{{ route('.amin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" 
          style="background: white; padding: 3rem; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.05);">
        @csrf
        @method('PUT') {{-- Indispensable pour la modification --}}

        {{-- Section Titres (2 colonnes) --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Titre (FR)</label>
                <input type="text" name="title_fr" value="{{ $project->title_fr }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Titre (EN)</label>
                <input type="text" name="title_en" value="{{ $project->title_en }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">
            </div>
        </div>

        {{-- Section Descriptions --}}
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Description (FR)</label>
            <textarea name="description_fr" rows="4" required 
                      style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">{{ $project->description_fr }}</textarea>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Description (EN)</label>
            <textarea name="description_en" rows="4" required 
                      style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">{{ $project->description_en }}</textarea>
        </div>

        {{-- Section Technologies --}}
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Technologies</label>
            <input type="text" name="technologies" value="{{ $project->technologies }}"
                   style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">
        </div>

        {{-- Section Liens (2 colonnes) --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Lien GitHub</label>
                <input type="url" name="github_link" value="{{ $project->github_link }}"
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Lien Démo</label>
                <input type="url" name="demo_link" value="{{ $project->demo_link }}"
                       style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; outline: none;">
            </div>
        </div>

        {{-- Section Image (Avec prévisualisation) --}}
        <div style="margin-bottom: 2rem; background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px dashed #cbd5e1;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Image du projet (Laisser vide pour ne pas changer)</label>
            <input type="file" name="image" accept="image/*" style="margin-bottom: 1rem;">
            
            @if($project->image)
                <div style="margin-top: 10px;">
                    <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 5px;">Image actuelle :</p>
                    <img src="{{ asset('storage/'.$project->image) }}" alt="Aperçu" 
                         style="max-width: 150px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                </div>
            @endif
        </div>

        {{-- Bouton Submit --}}
        <button type="submit" class="btn btn-primary" 
                style="width: 100%; border: none; padding: 14px; font-size: 1.1rem; cursor: pointer;">
            Mettre à jour le projet
        </button>

    </form>
</div>
@endsection