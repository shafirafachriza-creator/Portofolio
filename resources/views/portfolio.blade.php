@extends('layouts.app')

@section('content')

<section class="hero" id="home">
    <div class="hero-lavender-strip"></div>

    {{-- KOTAK KIRI BESAR — ganti isi div ini dengan <img> saat foto sudah ada --}}
    <div class="hero-photo-left">
        <img src="{{ asset('images/foto1.jpg') }}" alt="Foto 1">
    </div>

    {{-- KOTAK KANAN KECIL — ganti isi div ini dengan <img> saat foto sudah ada --}}
    <div class="hero-photo-right">
        <img src="{{ asset('images/foto2.jpg') }}" alt="Foto 2">
    </div>
{{-- Baris 1 — di luar hero-text-block, z-index sendiri --}}
<div class="hero-title-main">PORTOFOLIO</div>

{{-- Baris echo 2,3,4 --}}
<div class="hero-text-block">
    <span class="hero-line hero-line-echo">OFOLIO</span>
    <span class="hero-line hero-line-echo">OFO</span>
    <span class="hero-line hero-line-echo">OFOLIO</span>
</div>
</section>

<section class="about" id="profile">
    <div class="about-inner">
        <div class="about-left">
            <div class="about-label">Hi!</div>
            <h2 class="about-name">
                I'm Shafira<br>
                Nur Fachriza
            </h2>
            <p class="about-bio">{{ $about['bio'] }}</p>
        </div>
        <div class="about-right">
            <div class="about-photo-wrapper">
                <img src="{{ asset('images/profil.jpg') }}" alt="Shafira Nur Fachriza">
            </div>
            <div class="contact-card">
                <h4 class="contact-title">Contact</h4>
                <ul class="contact-list">
                    @foreach($about['contact'] as $item)
                    <li class="contact-item">
                        <span class="contact-icon">{{ $item['icon'] }}</span>
                        <span>{{ $item['value'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="timeline-section" id="education">
    <div class="section-header">
        <h2 class="section-title">Education</h2>
    </div>
    <div class="timeline">
        @foreach($education as $edu)
        <div class="timeline-item">
            <span class="timeline-year">{{ $edu['year'] }}</span>
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h3 class="timeline-title">{{ $edu['title'] }}</h3>
                <p class="timeline-sub">{{ $edu['subtitle'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="timeline-section experience-section" id="experience">
    <div class="section-header">
        <h2 class="section-title">Experience</h2>
    </div>
    <div class="timeline">
        @foreach($experience as $exp)
        <div class="timeline-item">
            <span class="timeline-year">{{ $exp['year'] }}</span>
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h3 class="timeline-title">{{ $exp['title'] }}</h3>
                <p class="timeline-sub">{{ $exp['subtitle'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="projects-section" id="projects">
    <div class="projects-header">
        <h2 class="projects-title">MY PROJECT</h2>
    </div>
    <div class="projects-grid">
        @foreach($projects as $project)
        <div class="project-card">
           <div class="project-thumb" style="background-color: {{ $project['color'] }}">
                <div class="project-thumb-inner">
                    <span class="project-icon">{{ $project['icon'] }}</span>
                </div>
            </div>
            <div class="project-info">
                <h3 class="project-name">{{ $project['name'] }}</h3>
                <p class="project-desc">{{ $project['description'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection