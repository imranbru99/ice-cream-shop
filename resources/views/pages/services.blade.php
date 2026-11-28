@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scoopnest offers counter scoops, pint sales, gelato flights, birthday catering, wholesale cases, and custom flavor R&D across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['counter-scoops','Counter Scoops','https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1600&q=80'],
                ['pint-sales','Pint Sales','https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1600&q=80'],
                ['gelato-flight','Gelato Flight','https://images.unsplash.com/photo-1501443762994-82bd026d4b70?auto=format&fit=crop&w=1600&q=80'],
                ['party-catering','Party Catering','https://images.unsplash.com/photo-1557142046-c704a3adf364?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1600&q=80'],
                ['flavor-rd','Flavor R&D','https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1600&q=80'],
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
