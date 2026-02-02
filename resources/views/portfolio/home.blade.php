@extends('layouts.app')

@section('content')
<section class="home-section">
    
    <div style="position: absolute; top: -50px; left: -50px; width: 300px; height: 300px; background: #f3e8ff; filter: blur(80px); border-radius: 50%; z-index: 0;"></div>
    <div style="position: absolute; bottom: 50px; right: -50px; width: 400px; height: 400px; background: #fce7f3; filter: blur(80px); border-radius: 50%; z-index: 0;"></div>

    <div class="home-container">
        
        <div class="home-text">
            
            <div class="badge-modern">
                <span class="badge-dot"></span>
                {{ __('portfolio.badge') }}
            </div>

            <h1>
                {{ __('portfolio.hero_title_1') }} <br> 
                <span class="gradient-text">{{ __('portfolio.hero_title_2') }}</span>
            </h1>
            
            <p>
                {{ __('portfolio.hero_desc') }}
            </p>
            
            <div class="home-buttons">
                <a href="{{ route('projects') }}" class="btn btn-primary">{{ __('portfolio.btn_projects') }}</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">{{ __('portfolio.btn_contact') }}</a>
            </div>
        </div>

        <div class="home-image">
            <div class="img-wrapper">
                <img src="{{ asset('img/profile.jpeg') }}" alt="Mame Penda Diaw">
            </div>
        </div>

    </div>
</section>
@endsection