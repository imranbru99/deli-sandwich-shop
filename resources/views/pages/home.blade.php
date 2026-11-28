@extends('layouts.app')

@section('title', 'Ryehold Deli')
@section('meta_description', 'Stacked sandwiches, catering platters, and lunch rush tickets for Brooklyn — meats, breads, and pickup windows tracked like a serious counter.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ryehold<br>Deli</h1>
        <p>Stacked sandwiches, catering platters, and lunch rush tickets for Brooklyn — meats, breads, and pickup windows tracked like a serious counter.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order catering</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View deli services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ryehold offers counter sandwiches, catering platters, boxed lunches, specialty rye builds, wholesale cold cuts, and private lunch drops across Brooklyn.</p>
        <div class="grid-3">
            @foreach([
                ['counter-sandwich','Counter Sandwich','Daily bread with timed rush tickets.','https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=1600&q=80'],
                ['catering-platter','Catering Platter','Protein counts locked before slice.','https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=1600&q=80'],
                ['boxed-lunch','Boxed Lunch','Office boxes with dietary flags.','https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Brooklyn holds for Ryehold</h2>
        <p class="lede">A deli that publishes bread bake times and catering cutoffs — so office lunches arrive sliced and on time.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Honest lunch tickets</h3>
                <p>Rush tickets get timestamps so you know when the sandwich leaves the board.</p>
            </div>
            <div class="panel">
                <h3>Catering cutoffs</h3>
                <p>Platters lock protein counts before the morning slice — not mid-rush.</p>
            </div>
            <div class="panel">
                <h3>ERP-run counter</h3>
                <p>Meats, breads, and wraps stay visible for restock and catering holds.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ryehold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Catering holds</div>
                    <div class="metric"><strong>$74k</strong> Pipeline</div>
                    <div class="metric"><strong>120</strong> Loaves/week</div>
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
