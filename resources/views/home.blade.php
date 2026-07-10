@extends('layouts.app')

@section('title', 'Hassan Saif | Full Stack Laravel Developer')

@section('content')

    <!-- 1. Hero Section -->
    @include('partials.hero')

    <!-- 2. About Section -->
    @include('partials.about')

    <!-- 3. Skills Section -->
    @include('partials.skills')

    <!-- 4. Projects Showcase Section -->
    <section id="projects" class="section projects-section">
        @include('partials.floating-icon', ['name' => 'html', 'top' => '10%', 'right' => '5%', 'size' => '5.5rem', 'rotation' => '-12deg'])
        @include('partials.floating-icon', ['name' => 'git', 'bottom' => '10%', 'left' => '6%', 'size' => '4.5rem', 'rotation' => '18deg'])
        @include('partials.floating-icon', ['name' => 'php', 'top' => '45%', 'left' => '4%', 'size' => '3.5rem', 'rotation' => '25deg'])
        @include('partials.floating-icon', ['name' => 'js', 'bottom' => '45%', 'right' => '8%', 'size' => '4rem', 'rotation' => '-15deg'])
        @include('partials.floating-icon', ['name' => 'laravel', 'top' => '30%', 'right' => '12%', 'size' => '5rem', 'rotation' => '20deg'])

        <div class="container">
            <!-- Section Title -->
            <h2 class="section-title">Projects Showcase</h2>
            
            <div class="projects-container">
                @foreach($projects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Experience Section -->
    @include('partials.experience')

    <!-- 6. Education Section -->
    @include('partials.education')

    <!-- 7. Contact Section -->
    @include('partials.contact')

@endsection
