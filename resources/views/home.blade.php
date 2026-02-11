@extends('layout')
@section('title', 'Accueil - Cours en Ligne')
@section('content')
    <div class="text-center mb-5">
        <h1 class="display-4">Bienvenue sur Cours en Ligne</h1>
        <p class="lead">Votre plateforme d'apprentissage numérique</p>
    </div>
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="card-title">À propos de notre plateforme</h2>
                    <p class="card-text">
                        Bienvenue sur notre site de cours en ligne ! Nous offrons une variété de cours 
                        conçus pour vous aider à développer vos compétences dans différents domaines. 
                        Que vous soyez débutant ou expert, vous trouverez des ressources adaptées 
                        à votre niveau.
                    </p>
                    <p class="card-text">
                        Notre mission est de rendre l'éducation accessible à tous, partout et à tout moment. 
                        Rejoignez notre communauté d'apprenants passionnés et commencez votre parcours 
                        d'apprentissage dès aujourd'hui.
                    </p>
                    <a href="{{ url('/courses') }}" class="btn btn-primary">Découvrir nos cours</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">📚 Cours Variés</h5>
                    <p class="card-text">Des cours dans plusieurs domaines d'expertise</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">👨‍🏫 Experts Qualifiés</h5>
                    <p class="card-text">Apprenez avec des professionnels expérimentés</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">⏱️ Apprentissage Flexible</h5>
                    <p class="card-text">Apprenez à votre rythme, quand vous voulez</p>
                </div>
            </div>
        </div>
    </div>
@endsection
