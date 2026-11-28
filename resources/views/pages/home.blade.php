@extends('layouts.app')

@section('title', 'Scoopnest Creamery')
@section('meta_description', 'Hand-churned pints, gelato flights, and party catering for Portland — every batch logged with dairy lot, sugar cut, and freezer lane.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Scoopnest<br>Creamery</h1>
        <p>Hand-churned pints, gelato flights, and party catering for Portland — every batch logged with dairy lot, sugar cut, and freezer lane.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a scoop consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View ice cream services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scoopnest offers counter scoops, pint sales, gelato flights, birthday catering, wholesale cases, and custom flavor R&D across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['counter-scoops','Counter Scoops','Seasonal flavors with allergen notes.','https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1600&q=80'],
                ['party-catering','Party Catering','Scoop bars with staffing on one job.','https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Cold-chain cases for cafes and markets.','https://images.unsplash.com/photo-1501443762994-82bd026d4b70?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland scoops Scoopnest</h2>
        <p class="lede">A creamery that treats freezer inventory and event timing like production ops — so your party pint arrives cold and on time.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-tracked batches</h3>
                <p>Every flavor run logs dairy lot, churn window, and freezer lane before it hits the case.</p>
            </div>
            <div class="panel">
                <h3>Event-ready catering</h3>
                <p>Scoops, toppings, and staffing hours sit on one job record — not a sticky note.</p>
            </div>
            <div class="panel">
                <h3>ERP-run shop</h3>
                <p>Pints, cones, and wholesale cases stay visible for restock and catering holds.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Scoopnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open flavors</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>180</strong> Pints on hand</div>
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
