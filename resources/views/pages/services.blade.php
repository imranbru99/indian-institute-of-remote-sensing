@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Iirsspan offers Geospatial Skills Diagnostic, RS Analytics Coaching, Sensor Literature Review Block, Kalidas Road Lab Studio, Graduate Geospatial Cohort, and Program Chair Progress Review across Dehradun, Sahastradhara, Clement Town, Doon Valley & Uttarakhand.</p>
        <div class="grid-3">
            @foreach([
                ['geospatial-skills-diagnostic','Geospatial Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['rs-analytics-coaching','RS Analytics Coaching','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['sensor-literature-review-block','Sensor Literature Review Block','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['kalidas-road-lab-studio','Kalidas Road Lab Studio','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-geospatial-cohort','Graduate Geospatial Cohort','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['program-chair-progress-review','Program Chair Progress Review','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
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
