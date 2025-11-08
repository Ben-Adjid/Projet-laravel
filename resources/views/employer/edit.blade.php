@extends('layouts.template')

@section('content')
    <h1 class="app-page-title">Employers</h1>
    <hr class="mb-4">
    
    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Succès !</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4 settings-section">
        <div class="col-12 col-md-4">
            <h3 class="section-title">Édition</h3>
            <div class="section-intro">Éditer un employé</div>
        </div>
        <div class="col-12 col-md-8">
            <div class="app-card app-card-settings shadow-sm p-4">
                <div class="app-card-body">
                    <form method="POST" action="{{ route('employer.update', $employer) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="departement_id" class="form-label">Département</label>
                            <select name="departement_id" id="departement_id" class="form-control">
                                <option value="">Sélectionner un département</option>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->id }}"
                                        {{ $employer->departement_id == $departement->id ? 'selected' : '' }}>
                                        {{ $departement->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departement_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom"
                                placeholder="Entrer le nom de l'employé" value="{{ $employer->nom }}" required>
                            @error('nom')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom"
                                placeholder="Entrer le prénom de l'employé" value="{{ $employer->prenom }}" required>
                            @error('prenom')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Entrer l'email de l'employé" value="{{ $employer->email }}">
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="contact" class="form-label">Contact</label>
                            <input type="text" class="form-control" id="contact" name="contact"
                                placeholder="Entrer le contact de l'employé" value="{{ $employer->contact }}">
                            @error('contact')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="montant_journalier" class="form-label">Montant Journalier</label>
                            <input type="number" class="form-control" id="montant_journalier" name="montant_journalier"
                                placeholder="Entrer le montant journalier" value="{{ $employer->montant_journalier }}">
                            @error('montant_journalier')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn app-btn-primary">Mettre à jour</button>
                        <a href="{{ route('employer.index') }}" class="btn btn-secondary">Retour à la liste</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection