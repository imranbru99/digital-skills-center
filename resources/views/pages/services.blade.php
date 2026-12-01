@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pixelpath offers Digital Skills Admissions, UX & Media Career Tracks, Design Studio Labs, Employer Placement Desk, Advising & Registrar, and Continuing Digital Education pathways across Atlanta, Decatur, Sandy Springs, Marietta & Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['digital-skills-admissions','Digital Skills Admissions','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['ux-media-career-tracks','UX & Media Career Tracks','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['design-studio-labs','Design Studio Labs','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['employer-placement-desk','Employer Placement Desk','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['advising-registrar','Advising & Registrar','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-digital-education','Continuing Digital Education','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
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
