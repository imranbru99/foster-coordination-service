@extends('layouts.app')

@section('title', 'Kinpath Foster Coordination')
@section('meta_description', 'Match foster homes, track placements, and keep shelter partners aligned — intakes, medical holds, and transport windows live on one ERP case file.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kinpath<br>Foster Coordination</h1>
        <p>Match foster homes, track placements, and keep shelter partners aligned — intakes, medical holds, and transport windows live on one ERP case file.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request foster matching</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View coordination services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kinpath coordinates foster matching, medical-hold placements, transport logistics, supply kits, partner onboarding, and aftercare check-ins across Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['foster-matching','Foster Matching','Capacity-aware matches for dogs, cats, and specialty needs.','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
                ['medical-hold-placement','Medical-Hold Placement','Quiet recovery homes with med calendars.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['supply-kit-staging','Supply Kit Staging','Food, crates, and meds ready before placement day.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why shelters call Kinpath</h2>
        <p class="lede">Coordinators who treat home capacity, medical holds, and transport as one system — not scattered group chats.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Match-first intake</h3>
                <p>We screen capacity, species, and medical needs before proposing a home.</p>
            </div>
            <div class="panel">
                <h3>Placement logistics</h3>
                <p>Transport windows, supply kits, and check-ins stay on the case record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run partners</h3>
                <p>Shelter partners see status without chasing texts across three apps.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kinpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Open cases</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>112</strong> Supply kits</div>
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
