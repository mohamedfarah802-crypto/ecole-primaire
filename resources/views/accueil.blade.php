@extends('layouts.main')

@section('content')

{{-- Hero Section --}}
<div class="p-5 mb-4 rounded-3 text-white" style="background-color: #0d6efd;">
    <div class="container-fluid py-3 d-flex align-items-center gap-4">
        <div>
            <h1 class="display-5 fw-bold">Bienvenue à notre École Primaire</h1>
            <p class="col-md-8 fs-4">Un espace d'apprentissage, de créativité et d'épanouissement pour vos enfants.</p>
            <a href="/contact" class="btn btn-light btn-lg">Contactez-nous</a>
        </div>
        <img src="{{ asset('images/OLS6AP0.jpg') }}" class="rounded-3" style="max-height: 250px; object-fit: cover;" alt="École">
    </div>
</div>

{{-- Articles --}}
<h2 class="mb-4">Actualités</h2>
<div class="row">
    <div class="col-md-4">
        <x-article
            image="{{ asset('images/OLS6AP0.jpg') }}"
            titre="Rentrée scolaire 2024"
            texte="La rentrée scolaire aura lieu le 2 septembre 2024. Nous accueillons tous nos élèves avec joie."
            url="#"
        />
    </div>
    <div class="col-md-4">
        <x-article
            image="{{ asset('images/OLS6AP0.jpg') }}"
            titre="Activités parascolaires"
            texte="Découvrez nos nouvelles activités parascolaires : sport, arts plastiques et musique."
            url="#"
        />
    </div>
    <div class="col-md-4">
        <x-article
            titre="Réunion des parents"
            texte="Une réunion des parents est prévue le 15 octobre 2024. Votre présence est indispensable."
            url="#"
        />
    </div>
</div>

@endsection
