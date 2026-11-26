@extends('layouts.app')

@section('content')
    {{-- HERO --}}
{{-- HERO --}}
<section class="hero">
    <div class="container hero-grid">
        
        {{-- KOLOM KIRI: Teks & Tombol --}}
        <div class="hero-text">
            <p class="eyebrow">{{ $profile['title'] }} · {{ $profile['location'] }}</p>
            <h1 class="hero-title">Halo, saya <em>{{ $profile['name'] }}</em>.</h1>
            <p class="lead">{{ $profile['summary'] }}</p>
            <div class="hero-actions">
                <a href="#pengalaman" class="btn btn-primary">Lihat Pengalaman</a>
                <a href="mailto:{{ $profile['email'] }}" class="btn btn-ghost">Hubungi Saya</a>
            </div>
            
            {{-- Jika kotak statistik ingin tetap ada di kiri bawah teks, pindahkan <dl> ke sini --}}
        </div>

        {{-- KOLOM KANAN: Foto Besar --}}
        <div class="hero-photo">
            {{-- Ganti URL di bawah dengan link foto Anda --}}
            <img src="https://i.ibb.co.com/spbHMcWz/Whats-App-Image-2026-06-17-at-16-26-48-fotor-bg-remover-20260704142-png-1783103082448-1.jpg" alt="Foto {{ $profile['name'] }}" class="profile-img">
        </div>

        {{-- KOTAK STATISTIK (Posisi Bebas, bisa ditaruh di kiri bawah atau dihapus jika tidak muat) --}}
        {{-- Jika ingin tetap ada, letakkan di dalam div hero-text di atas --}}
        <dl class="stats">
            @foreach ($stats as $label => $value)
                <div class="stat">
                    <dt>{{ $label }}</dt>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
            <div class="stat">
                <dt>IPK</dt>
                <dd>{{ $education[0]['gpa'] ?? '-' }}</dd>
            </div>
        </dl>

    </div>
</section>

    {{-- PENDIDIKAN --}}
    <section class="section" id="pendidikan">
        <div class="container">
            <div class="section-head">
                <span class="section-num">01</span>
                <h2>Pendidikan</h2>
            </div>
            <div class="edu-list">
                @foreach ($education as $edu)
                    @include('portfolio.partials.education-card', ['edu' => $edu])
                @endforeach
            </div>
        </div>
    </section>

    {{-- PENGALAMAN --}}
    <section class="section section-alt" id="pengalaman">
        <div class="container">
            <div class="section-head">
                <span class="section-num">02</span>
                <h2>Pengalaman Profesional</h2>
            </div>
            <ol class="timeline">
                @forelse ($experiences as $exp)
                    @include('portfolio.partials.experience-item', ['exp' => $exp])
                @empty
                    <li class="muted">Belum ada data pengalaman.</li>
                @endforelse
            </ol>
        </div>
    </section>

    {{-- ORGANISASI --}}
    <section class="section" id="organisasi">
        <div class="container">
            <div class="section-head">
                <span class="section-num">03</span>
                <h2>Organisasi &amp; Kepanitiaan</h2>
            </div>
            <div class="card-grid">
                @foreach ($organizations as $org)
                    <article class="card">
                        <p class="meta">{{ $org['period'] }}</p>
                        <h3>{{ $org['name'] }}</h3>
                        <p class="sub">{{ $org['role'] }} · {{ $org['org'] }}</p>
                        <ul class="bullets">
                            @foreach ($org['highlights'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KEAHLIAN & SERTIFIKASI --}}
    <section class="section section-alt" id="keahlian">
        <div class="container two-col">
            <div>
                <div class="section-head">
                    <span class="section-num">04</span>
                    <h2>Keahlian</h2>
                </div>
                @foreach ($skills as $group => $items)
                    <div class="skill-group">
                        <h3>{{ $group }}</h3>
                        <div class="tags">
                            @foreach ($items as $item)
                                <span class="tag">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div>
                <div class="section-head">
                    <span class="section-num">05</span>
                    <h2>Sertifikasi</h2>
                </div>
                <ul class="cert-list">
                    @foreach ($certifications as $cert)
                        <li>
                            <div>
                                <strong>{{ $cert['name'] }}</strong>
                                <span class="muted">{{ $cert['issuer'] }} · {{ $cert['year'] }}</span>
                            </div>
                            @if (!empty($cert['url']))
                                <a href="{{ $cert['url'] }}" target="_blank" rel="noopener" class="link">Lihat &rarr;</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
