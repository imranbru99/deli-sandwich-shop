@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ryehold offers counter sandwiches, catering platters, boxed lunches, specialty rye builds, wholesale cold cuts, and private lunch drops across Brooklyn.</p>
        <div class="grid-3">
            @foreach([
                ['counter-sandwich','Counter Sandwich','https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=1600&q=80'],
                ['catering-platter','Catering Platter','https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=1600&q=80'],
                ['boxed-lunch','Boxed Lunch','https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-rye-build','Specialty Rye Build','https://images.unsplash.com/photo-1603048297172-c92544798d5a?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cold-cuts','Wholesale Cold Cuts','https://images.unsplash.com/photo-1550507992-205951d6754a?auto=format&fit=crop&w=1600&q=80'],
                ['private-lunch-drop','Private Lunch Drop','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80'],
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
