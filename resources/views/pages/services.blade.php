@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Chromatide handles interior repaints, exterior siding and trim, cabinet refinishing, color consults, deck staining, and new-construction punch painting across Davidson County.</p>
        <div class="grid-3">
            @foreach([
                ['interior-repaint','Interior Repaint','https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1600&q=80'],
                ['exterior-paint','Exterior Paint','https://images.unsplash.com/photo-1589939705385-ef14d9b2c0d2?auto=format&fit=crop&w=1600&q=80'],
                ['cabinet-refinish','Cabinet Refinish','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80'],
                ['color-consult','Color Consult','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['deck-stain','Deck Stain','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['new-build-punch','New Build Punch Painting','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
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
