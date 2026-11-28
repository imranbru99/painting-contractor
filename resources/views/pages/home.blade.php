@extends('layouts.app')

@section('title', 'Chromatide Painting')
@section('meta_description', 'Interior and exterior painting for Nashville homes — scrapes, primers, and sheen choices that survive humidity, with every room tracked from sample to final walkthrough.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Chromatide<br>Painting</h1>
        <p>Interior and exterior painting for Nashville homes — scrapes, primers, and sheen choices that survive humidity, with every room tracked from sample to final walkthrough.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a color consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View painting services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Chromatide handles interior repaints, exterior siding and trim, cabinet refinishing, color consults, deck staining, and new-construction punch painting across Davidson County.</p>
        <div class="grid-3">
            @foreach([
                ['interior-repaint','Interior Repaint','Rooms with prep, primer, and sheen schedules.','https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1600&q=80'],
                ['exterior-paint','Exterior Paint','Siding and trim timed to weather windows.','https://images.unsplash.com/photo-1589939705385-ef14d9b2c0d2?auto=format&fit=crop&w=1600&q=80'],
                ['color-consult','Color Consult','Samples in real Nashville light.','https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Nashville homeowners hire Chromatide</h2>
        <p class="lede">Painters who treat prep, primer, and humidity as the job — not a race to the second coat.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Prep-first crews</h3>
                <p>Scraping, caulk, and primer before color so peel does not return with summer humidity.</p>
            </div>
            <div class="panel">
                <h3>Color in real light</h3>
                <p>Samples viewed in Tennessee daylight and evening lamps before gallons are ordered.</p>
            </div>
            <div class="panel">
                <h3>ERP-run rooms</h3>
                <p>Room scopes, sheens, and invoices live on one job record for owners and PMs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Chromatide ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>15</strong> Open jobs</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>110</strong> Gallon lots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
