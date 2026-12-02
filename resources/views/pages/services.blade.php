@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bakepassforge offers Pastry Fundamentals Diagnostic, Baker\'s Percentage Coaching, Patisserie Literacy Block, Rivoli Pastry Lab, Pastry Apprentice Cohort, and Head Pastry Chef Progress Review across Paris, Le Marais, Saint-Germain, Montmartre & Île-de-France.</p>
        <div class="grid-3">
            @foreach([
                ['pastry-fundamentals-diagnostic','Pastry Fundamentals Diagnostic','https://images.unsplash.com/photo-1486427944686-cd93b05968e5?auto=format&fit=crop&w=1600&q=80'],
                ['bakers-percentage-coaching','Baker\'s Percentage Coaching','https://images.unsplash.com/photo-1555507036-ab1f40345b14?auto=format&fit=crop&w=1600&q=80'],
                ['patisserie-literacy-block','Patisserie Literacy Block','https://images.unsplash.com/photo-1460314896344-92e4e0d0e33c?auto=format&fit=crop&w=1600&q=80'],
                ['rivoli-pastry-lab','Rivoli Pastry Lab','https://images.unsplash.com/photo-1578985545068-cfe736f9bf85?auto=format&fit=crop&w=1600&q=80'],
                ['pastry-apprentice-cohort','Pastry Apprentice Cohort','https://images.unsplash.com/photo-1571115764595-5dd28266ffeb?auto=format&fit=crop&w=1600&q=80'],
                ['head-pastry-chef-progress-review','Head Pastry Chef Progress Review','https://images.unsplash.com/photo-1509440159596-024158877bc5?auto=format&fit=crop&w=1600&q=80'],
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
