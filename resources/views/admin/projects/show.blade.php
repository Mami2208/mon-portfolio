@extends('layouts.app')

@section('content')
<div class="container-pro">
    
    {{-- En-tête : Titre et Boutons --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Détails du projet</h1>
            <a href="{{ route('admin.projects.index') }}" class="btn-action btn-neutral">
                &larr; Retour à la liste
            </a>
        </div>
        
        <div class="action-btn-group">
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-action btn-edit">
                Modifier le projet
            </a>
            
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete">
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- Carte Principale --}}
    <div class="card-detail">
        <div class="project-grid">
            
            {{-- COLONNE GAUCHE : Médias & Métadonnées --}}
            <div>
                {{-- Image --}}
                <div class="project-image-container">
                    @if($project->image)
                        <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title_fr }}">
                    @else
                        <div class="no-image-placeholder">
                            Pas d'image disponible
                        </div>
                    @endif
                </div>

                {{-- Technologies --}}
                <div style="margin-bottom: 2rem;">
                    <h3 class="meta-title">Technologies</h3>
                    <div style="display: flex; flex-wrap: wrap;">
                        @foreach(explode(',', $project->technologies) as $tech)
                            <span class="tech-pill">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Liens --}}
                <div>
                    <h3 class="meta-title">Liens externes</h3>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        @if($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" class="project-link">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                                Voir sur GitHub
                            </a>
                        @endif

                        @if($project->demo_link)
                            <a href="{{ $project->demo_link }}" target="_blank" class="project-link" style="color: var(--primary);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                Voir la démo live
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- COLONNE DROITE : Contenu Texte --}}
            <div>
                {{-- Bloc Français --}}
                <div style="margin-bottom: 2.5rem;">
                    <h2 class="section-title">
                        {{ $project->title_fr }} 
                        <span class="lang-badge fr">FR</span>
                    </h2>
                    <div class="project-description">
                        {{ $project->description_fr }}
                    </div>
                </div>

                <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 2rem 0;">

                {{-- Bloc Anglais --}}
                <div>
                    <h2 class="section-title">
                        {{ $project->title_en }}
                        <span class="lang-badge en">EN</span>
                    </h2>
                    <div class="project-description en-text">
                        {{ $project->description_en }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection