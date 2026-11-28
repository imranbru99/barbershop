@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgefade handles skin fades, classic cuts, beard trims, hot-towel shaves, kids cuts, and lineup cleanups across Denver LoDo and RiNo.</p>
        <div class="grid-3">
            @foreach([
                ['skin-taper-fade','Skin / Taper Fade','https://images.unsplash.com/photo-1585747860715-2ba37e789b80?auto=format&fit=crop&w=1600&q=80'],
                ['classic-cut','Classic Cut','https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80'],
                ['beard-trim','Beard Trim','https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80'],
                ['hot-towel-shave','Hot-Towel Shave','https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1600&q=80'],
                ['kids-cut','Kids Cut','https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=1600&q=80'],
                ['lineup-cleanup','Lineup Cleanup','https://images.unsplash.com/photo-1493256338651-d82f7acb2b38?auto=format&fit=crop&w=1600&q=80'],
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
