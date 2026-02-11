@extends('layout')

@section('title', 'Nos Cours - Cours en Ligne')

@section('content')
    <div class="text-center mb-5">
        <h1 class="display-4">Nos Cours</h1>
        <p class="lead">Découvrez notre sélection de cours passionnants</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Tous nos cours</h2>
                  
                    <p class="card-text">
                        Nos cours comprennent des vidéos, des exercices pratiques, 
                        des quiz et un accès à une communauté d'apprenants.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="text-center mb-4">Liste de nos cours populaires</h2>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Développement Web Full Stack</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">HTML, CSS, JavaScript, PHP, MySQL</h5>
                    <ul class="list-unstyled">
                        <li>✅ Durée : 60 heures</li>
                        <li>✅ Niveau : Débutant à Intermédiaire</li>
                        <li>✅ Projets pratiques : 5</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <span class="badge bg-success">Nouveau</span>
                    <span class="float-end fw-bold">200dh</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Data Science avec Python</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Python,java , Matplotlib, Machine Learning</h5>
                    <ul class="list-unstyled">
                        <li>✅ Durée : 80 heures</li>
                        <li>✅ Niveau : Intermédiaire à Avancé</li>
                        <li>✅ Projets pratiques : 7</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <span class="badge bg-warning text-dark">Populaire</span>
                    <span class="float-end fw-bold">500dh</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Management</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Gestion des entreprises , comptabilité</h5>
                    <ul class="list-unstyled">
                        <li>✅ Durée : 45 heures</li>
                        <li>✅ Niveau : Tous niveaux</li>
                        <li>✅ Projets pratiques : 4</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <span class="badge bg-info">Limité</span>
                    <span class="float-end fw-bold">200dh</span>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <div class="alert alert-info">
            <h5>💡 Plus de cours à venir !</h5>
            <p class="mb-0">
                Nous ajoutons régulièrement de nouveaux cours. 
                <a href="{{ url('/contact') }}" class="alert-link">Contactez-nous</a> 
                pour suggérer un sujet qui vous intéresse !
            </p>
        </div>
    </div>
@endsection
