@extends('layouts.app')

@section('title', $experience['role'] . ' — ' . $profile['name'])

@section('content')
    <section class="section detail">
        <div class="container narrow">
            <a href="{{ route('home') }}#pengalaman" class="link back">&larr; Kembali ke semua pengalaman</a>

            <p class="eyebrow">{{ $experience['type'] }}</p>
            <h1 class="detail-title">{{ $experience['role'] }}</h1>

            <dl class="detail-meta">
                <div><dt>Perusahaan</dt><dd>{{ $experience['company'] }}</dd></div>
                <div><dt>Periode</dt><dd>{{ $experience['start'] }} — {{ $experience['end'] }}</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $experience['location'] }}</dd></div>
            </dl>

            <h2 class="detail-sub">Yang saya kerjakan</h2>
            <ul class="bullets bullets-lg">
                @foreach ($experience['highlights'] as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>

            <h2 class="detail-sub">Bidang</h2>
            <div class="tags">
                @foreach ($experience['tags'] as $tag)
                    <span class="tag">{{ $tag }}</span>
                @endforeach
            </div>

            @if (count($others))
                <h2 class="detail-sub">Pengalaman lainnya</h2>
                <div class="card-grid">
                    @foreach ($others as $other)
                        <a href="{{ route('experience.show', $other['slug']) }}" class="card card-link">
                            <p class="meta">{{ $other['start'] }} — {{ $other['end'] }}</p>
                            <h3>{{ $other['role'] }}</h3>
                            <p class="sub">{{ $other['company'] }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
