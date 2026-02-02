@extends('layouts.app')

@section('content')
<div class="container-pro" style="padding: 4rem 0;">
    
    {{-- En-tête : Titre + Bouton Ajouter --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--ink);">Administration</h1>
            <p style="color: var(--muted);">Gérez vos projets portfolio ici.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary" style="text-decoration: none;">
            + Ajouter un projet
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tableau des projets --}}
    <div style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <tr>
                    <th style="text-align: left; padding: 1.5rem; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Titre (FR)</th>
                    <th style="text-align: left; padding: 1.5rem; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Titre (EN)</th>
                    <th style="text-align: right; padding: 1.5rem; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.3s;" onmouseover="this.style.background='#fdfbf7'" onmouseout="this.style.background='transparent'">
                    
                    <td style="padding: 1.5rem; font-weight: 600; color: var(--ink);">
                        {{ $project->title_fr }}
                    </td>
                    
                    <td style="padding: 1.5rem; color: #64748b;">
                        {{ $project->title_en }}
                    </td>

                    <td style="padding: 1.5rem; text-align: right;">
                        <div style="display: inline-flex; gap: 1rem;">
                            {{-- Bouton Modifier --}}
                            <a href="{{ route('admin.projects.edit', $project->id) }}" 
                               style="color: #d946ef; font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                                Modifier
                            </a>
                            {{-- NOUVEAU : Bouton Voir --}}
                            <a href="{{ route('admin.projects.show', $project) }}" 
                               style="color: #d946ef; font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                                Voir
                            </a>

                            {{-- Formulaire Supprimer --}}
                            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="background: none; border: none; color: #ef4444; font-weight: 600; cursor: pointer; font-size: 0.9rem;">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="padding: 3rem; text-align: center; color: var(--muted);">
                        Aucun projet pour le moment. Commencez par en ajouter un !
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection