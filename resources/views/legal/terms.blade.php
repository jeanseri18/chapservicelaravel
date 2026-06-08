@extends('layouts.legal')

@section('title', "Conditions générales d'utilisation")
@section('meta_description', "Conditions générales d'utilisation (CGU) de l'application Service Chap.")

@section('content')
    <h1>Conditions générales d'utilisation</h1>
    <p class="legal-updated">Dernière mise à jour : {{ config('legal.last_updated') }}</p>

    @foreach (config('legal.terms') as $section)
        <section class="legal-section">
            <h2>{{ $section['title'] }}</h2>
            <p>{{ $section['body'] }}</p>
        </section>
    @endforeach
@endsection
