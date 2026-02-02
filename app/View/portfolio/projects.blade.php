@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-6">{{ __('portfolio.projects_title') }}</h2>

<div class="grid md:grid-cols-2 gap-6">
    @foreach($projects as $project)
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold">
                {{ app()->getLocale() === 'fr' ? $project->title_fr : $project->title_en }}
            </h3>

            <p class="text-gray-600 mt-2">
                {{ app()->getLocale() === 'fr' ? $project->description_fr : $project->description_en }}
            </p>

            @if($project->technologies)
                <p class="mt-2 text-sm text-gray-500">
                    <b>Tech:</b> {{ $project->technologies }}
                </p>
            @endif

            <div class="mt-4 flex gap-4">
                @if($project->github_link)
                    <a href="{{ $project->github_link }}" class="text-blue-600">GitHub</a>
                @endif
                @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" class="text-blue-600">Demo</a>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
