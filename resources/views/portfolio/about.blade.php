@extends('layouts.app')

@section('content')
<section class="about-section">
    <div class="container-pro">

        {{-- ========================================== --}}
        {{-- EN-TÊTE DE LA SECTION                      --}}
        {{-- ========================================== --}}
        <div class="about-header">
            <h2>{{ __('portfolio.about_title') }} <span style="color:var(--pink)">.</span></h2>
            <p>{{ __('portfolio.about_subtitle') }}</p>
        </div>

        {{-- ========================================== --}}
        {{-- GRILLE DES 3 CARTES (Pastel & Modernes)    --}}
        {{-- ========================================== --}}
        <div class="about-grid">

            <div class="glass-card card-soft-purple">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3>{{ __('portfolio.about_card1_title') }}</h3>
                <p>{{ __('portfolio.about_card1_desc') }}</p>
            </div>

            <div class="glass-card card-soft-blue">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <h3>{{ __('portfolio.about_card2_title') }}</h3>
                <p>{{ __('portfolio.about_card2_desc') }}</p>
            </div>

            <div class="glass-card card-soft-pink">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3>{{ __('portfolio.about_card3_title') }}</h3>
                <p>{{ __('portfolio.about_card3_desc') }}</p>
            </div>

        </div>

        {{-- ========================================== --}}
        {{-- SECTION COMPÉTENCES STRUCTURÉE (Colonnes)  --}}
        {{-- ========================================== --}}
        <div class="skills-container">
            
            <h3 class="skills-title-main">{{ __('portfolio.skills_title') }}</h3>

            <div class="skills-grid">

                <div class="skill-column col-backend">
                    <div class="skill-header">
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                        </div>
                        <h4>Backend & Data</h4>
                    </div>
                    <div class="skill-list">
                        <span class="tech-tag">Laravel</span>
                        <span class="tech-tag">PHP </span>
                        <span class="tech-tag">Spring Boot</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">PostgreSQL</span>
                        <span class="tech-tag">API REST</span>
                    </div>
                </div>

                <div class="skill-column col-frontend">
                    <div class="skill-header">
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <h4>Frontend & UI</h4>
                    </div>
                    <div class="skill-list">
                        <span class="tech-tag">React.js</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">Tailwind CSS</span>
                        <span class="tech-tag">Bootstrap</span>
                        <span class="tech-tag">HTML5 / CSS3</span>
                        <span class="tech-tag">Figma</span>
                    </div>
                </div>

                <div class="skill-column col-tools">
                    <div class="skill-header">
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <h4>Outils & DevOps</h4>
                    </div>
                    <div class="skill-list">
                        <span class="tech-tag">Git / GitHub</span>
                        <span class="tech-tag">Docker</span>
                        <span class="tech-tag">Postman</span>
                        <span class="tech-tag">UML / Merise</span>
                        <span class="tech-tag">Agile / Scrum</span>
                        <span class="tech-tag">VS Code</span>
                         <span class="tech-tag">Oracle</span>
                        
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection