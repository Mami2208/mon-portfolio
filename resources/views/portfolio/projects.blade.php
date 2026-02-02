@extends('layouts.app')

@section('content')
<section class="projects-section">
    <div class="container-pro">
        
        <div class="projects-header">
            <h2>{{ __('portfolio.btn_projects') }} <span style="color:var(--pink)">.</span></h2>
            <p style="color:var(--muted); max-width:600px; margin: 0 auto;">
                Une sélection de mes travaux récents.
            </p>
        </div>

        <div class="projects-grid">
            @forelse($projects as $project)
                <div class="project-card">
                    
                    <div>
                        <h3>
                            {{ app()->getLocale() === 'fr' ? $project->title_fr : $project->title_en }}
                        </h3>

                        <p class="project-desc">
                            {{ app()->getLocale() === 'fr' ? $project->description_fr : $project->description_en }}
                        </p>

                        @if($project->technologies)
                            <div class="project-tags">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="tech-badge">{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="project-links">
                        @if($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" class="link-btn link-github">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                                Code
                            </a>
                        @endif

                        @if($project->demo_link)
                            <a href="{{ $project->demo_link }}" target="_blank" class="link-btn link-demo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                Demo
                            </a>
                        @endif
                    </div>

                </div>
            @empty
                <div style="text-align:center; grid-column: 1 / -1; color: var(--muted);">
                    <p>Aucun projet publié pour le moment.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection