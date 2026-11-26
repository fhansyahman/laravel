<li class="timeline-item">
    <div class="timeline-dot"></div>
    <div class="timeline-content">
        <p class="meta">{{ $exp['start'] }} — {{ $exp['end'] }} · {{ $exp['location'] }}</p>
        <h3>{{ $exp['role'] }}</h3>
        <p class="sub">{{ $exp['company'] }} <span class="badge">{{ $exp['type'] }}</span></p>
        <p>{{ $exp['summary'] }}</p>
        <div class="tags">
            @foreach ($exp['tags'] as $tag)
                <span class="tag">{{ $tag }}</span>
            @endforeach
        </div>
        <a href="{{ route('experience.show', $exp['slug']) }}" class="link">Lihat detail &rarr;</a>
    </div>
</li>
