@extends('layouts.template')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1>Configurations</h1>
    <a href="{{ route('configurations.create') }}" class="btn btn-primary">Ajouter une configuration</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Valeur</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($configurations as $config)
            <tr>
                <td>{{ $config->id }}</td>
                <td>{{ $config->type === 'PAYMENT_DATE' ? 'Date de paiement mensuel' : $config->type }}</td>
                <td>{{ $config->type === 'PAYMENT_DATE' ? 'le '.$config->value.' de chaque mois' : $config->value }}</td>
                <td>
                    <form action="{{ route('configurations.destroy', $config->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Aucune configuration trouvée</td></tr>
        @endforelse
    </tbody>
</table>

{{ $configurations->links() }}
@endsection
