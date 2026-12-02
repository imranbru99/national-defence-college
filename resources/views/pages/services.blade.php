@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ndccrest offers National Security Skills Diagnostic, Geopolitical Analytics Coaching, Grand Strategy Literacy Block, NDC Campus Study Lab, Senior Leadership Cohort, and Course Director Progress Review across New Delhi, Gurgaon, Noida, Faridabad & Delhi NCR.</p>
        <div class="grid-3">
            @foreach([
                ['national-security-skills-diagnostic','National Security Skills Diagnostic','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['geopolitical-analytics-coaching','Geopolitical Analytics Coaching','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['grand-strategy-literacy-block','Grand Strategy Literacy Block','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['ndc-campus-study-lab','NDC Campus Study Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['senior-leadership-cohort','Senior Leadership Cohort','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['course-director-progress-review','Course Director Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
