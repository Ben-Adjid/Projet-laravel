@extends('layouts.template')

@section('content')
    <h1 class="app-page-title">Ajout d'une configuration</h1>
    <hr class="mb-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('configurations.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="type" class="form-label">Type</label>
        <select name="type" id="type" class="form-control" required>
            <option value=""></option>
            <option value="PAYMENT_DATE">Date de paiement</option>
            <option value="APP_NAME">Nom de l'application</option>
            <option value="DEVELOPPER_NAME">Équipe de développement</option>
            <option value="Autre option">Autre option</option>
        </select>
        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label for="value" class="form-label">Valeur</label>
        <input type="text" name="value"  class="form-control" required>
        @error('value')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

@endsection
