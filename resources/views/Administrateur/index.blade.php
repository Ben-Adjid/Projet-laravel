@extends('layouts.template')

@section('content')
<div class="container">
    <h1>Liste des administrateurs</h1>

    {{-- Message succès --}}
    @if(session('success_message'))
        <div class="alert alert-success">{{ session('success_message') }}</div>
    @endif

    <a href="{{ route('admin.create') }}" class="btn btn-primary mb-3">Ajouter un administrateur</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <
        <tbody>
            @forelse($admins as $admin)
                <tr>
                    <td>{{ $admin->id }}</td>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>
                        <a href="{{ route('admin.edit', $admin->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('admin.destroy', $admin->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cet administrateur ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Aucun administrateur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
