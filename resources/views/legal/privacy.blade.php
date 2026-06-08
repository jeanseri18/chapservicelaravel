@extends('layouts.legal')

@section('title', 'Politique de confidentialité')
@section('meta_description', 'Politique de confidentialité de Service Chap — protection des données personnelles.')

@section('content')
    <h1>Politique de confidentialité</h1>
    <p class="legal-updated">Dernière mise à jour : {{ config('legal.last_updated') }}</p>

    @foreach (config('legal.privacy') as $section)
        <section class="legal-section">
            <h2>{{ $section['title'] }}</h2>
            <p>{{ $section['body'] }}</p>
        </section>
    @endforeach
@endsection
