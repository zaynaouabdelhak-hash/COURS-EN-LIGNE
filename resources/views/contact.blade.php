@extends('layout')
@section('title', 'Contact - Cours en Ligne')
@section('content')
    <div class="container mt-5">
   
    <div class="row justify-content-center text-center mb-5">
        <div class="col-12">
            <h1 class="display-4">Contactez-nous</h1>
        </div>
    </div>
    <div class="row justify-content-center">
        <div>
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="card-title text-center mb-4">Formulaire de contact</h2>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="name" placeholder="Votre nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control" id="email" placeholder="votre@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet</label>
                            <select class="form-select" id="subject" required>
                                <option value="" selected disabled>Choisissez un sujet</option>
                                <option value="info">Informations sur les cours</option>
                                <option value="technical">Support technique</option>
                                <option value="billing">Question de facturation</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Votre message..." required></textarea>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="newsletter">
                            <label class="form-check-label" for="newsletter">
                                Je souhaite recevoir la newsletter
                            </label>
                        </div>  
                        <button type="submit" class="btn btn-primary w-100 py-2">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<section>
    <div class="row justify-content-center"> 
    <div >
        <div >
            <div class="card-body text-center"> 
                <h2 class="card-title">Informations de contact</h2>
                <div class="d-flex align-items-center mb-3 justify-content-center"> 
                    <div class=" text-white rounded-circle p-3 me-3">
                        📧
                    </div>
                    <div>
                        <h5>Email</h5>
                        <p class="mb-0">contactez@gmail.com</p>
                    </div>
                </div>
                
                <!-- Téléphone -->
                <div class="d-flex align-items-center mb-3 justify-content-center"> 
                    <div class=" text-white rounded-circle p-3 me-3">
                        📞
                    </div>
                    <div>
                        <h5>Téléphone</h5>
                        <p class="mb-0">+212 655 349809</p>
                    </div>
                </div>
                
                <!-- Adresse -->
                <div class="d-flex align-items-center justify-content-center"> 
                    <div class="text-white rounded-circle p-3 me-3">
                        📍
                    </div>
                    <div>
                        <h5>Adresse</h5>
                        <p class="mb-0">929 lot izdihar<br>4004 Marrakech, Maroc</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
   
@endsection