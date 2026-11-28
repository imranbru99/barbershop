@extends('layouts.app')

@section('title', 'Ridgefade Barbers')
@section('meta_description', 'Denver fades, beard work, and hot-towel shaves with clipper notes on every ticket — so your next chair visit is a refinement, not a restart.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgefade<br>Barbers</h1>
        <p>Denver fades, beard work, and hot-towel shaves with clipper notes on every ticket — so your next chair visit is a refinement, not a restart.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a barber chair</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See barber services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgefade handles skin fades, classic cuts, beard trims, hot-towel shaves, kids cuts, and lineup cleanups across Denver LoDo and RiNo.</p>
        <div class="grid-3">
            @foreach([
                ['skin-taper-fade','Skin / Taper Fade','Guard maps saved for consistent grow-outs.','https://images.unsplash.com/photo-1585747860715-2ba37e789b80?auto=format&fit=crop&w=1600&q=80'],
                ['classic-cut','Classic Cut','Scissor shape with clean necklines.','https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80'],
                ['hot-towel-shave','Hot-Towel Shave','Traditional prep and calm aftercare.','https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver sits with Ridgefade</h2>
        <p class="lede">Barbers who treat fade maps, beard lines, and chair timing as craft — tracked for the next visit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fade memory</h3>
                <p>Guard maps and photos stay on your ticket for consistent grow-outs.</p>
            </div>
            <div class="panel">
                <h3>Chair discipline</h3>
                <p>Slots paced for real fade time — not packed books that run an hour late.</p>
            </div>
            <div class="panel">
                <h3>Shop ERP</h3>
                <p>Retail, blades, and appointments live in one Filament stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgefade ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open chairs</div>
                    <div class="metric"><strong>$41k</strong> Month book</div>
                    <div class="metric"><strong>96</strong> Product SKUs</div>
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
