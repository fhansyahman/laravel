<article class="edu-card">
    <div class="edu-period">{{ $edu['start'] }} — {{ $edu['end'] }}</div>
    <div class="edu-body">
        <h3>{{ $edu['institution'] }}</h3>
        <p class="sub">{{ $edu['degree'] }} · {{ $edu['location'] }}</p>
        @isset($edu['description'])
            <p>{{ $edu['description'] }}</p>
        @endisset
    </div>
    @isset($edu['gpa'])
        <div class="edu-gpa">
            <span>IPK</span>
            <strong>{{ $edu['gpa'] }}</strong>
        </div>
    @endisset
</article>
