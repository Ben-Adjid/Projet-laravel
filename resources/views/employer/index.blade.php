@extends('layouts.template')

@section('content')
<div class="row g-3 mb-4 align-items-center justify-content-between">
    <div class="col-auto">
        <h1 class="app-page-title mb-0">Employers</h1>
    </div>
    <div class="col-auto">
        <div class="page-utilities">
            <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
                <div class="col-auto">
                    <form class="table-search-form row gx-1 align-items-center" method="GET" action="{{ route('employer.index') }}">
                        <div class="col-auto">
                            <input type="text" name="search" class="form-control" placeholder="Search">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn app-btn-secondary">Search</button>
                        </div>
                    </form>
                </div>
                <div class="col-auto">
                    <select class="form-select w-auto">
                        <option selected value="all">All</option>
                        <option value="week">This week</option>
                        <option value="month">This month</option>
                        <option value="3months">Last 3 months</option>
                    </select>
                </div>
                <div class="col-auto">
                    <a class="btn app-btn-secondary" href="{{ route('employer.create') }}">
                        Ajouter Employer
                    </a>
                </div>
            </div>

            {{-- Messages de succès et d'erreur --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <strong>Succès !</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <strong>Erreur !</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="tab-content" id="orders-table-tab-content">
    <div class="tab-pane fade show active" id="orders-all" role="tabpanel">
        <div class="app-card app-card-orders-table shadow-sm mb-5">
            <div class="app-card-body">
                <div class="table-responsive">
                    <table class="table app-table-hover mb-0 text-left">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Departement</th>
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Salaire</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employers as $employer)
                                <tr>
                                    <td>{{ $employer->id }}</td>
                                    <td>{{ $employer->departement->name ?? 'Non défini' }}</td>
                                    <td>{{ $employer->nom }}</td>
                                    <td>{{ $employer->prenom }}</td>
                                    <td>{{ $employer->email }}</td>
                                    <td>{{ $employer->contact }}</td>
                                    <td><span class="badge bg-success">{{ $employer->montant_journalier * 31 }} Euro</span></td>
                                    <td>
                                        <a class="btn-sm app-btn-secondary" href="{{ route('employer.edit', $employer->id) }}">Editer</a>

                                        <form action="{{ route('employer.destroy', $employer->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sm app-btn-danger"
                                                onclick="return confirm('Êtes-vous sûr de vouloir retirer cet employé ?')">
                                                Retirer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">Aucun employé ajouté</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <nav class="app-pagination">
            {{ $employers->links() }}
        </nav>
    </div>
</div>

<style>
    .app-btn-danger {
        background-color: #dc3545;
        color: white;
        border: 1px solid #dc3545;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        cursor: pointer;
    }

    .app-btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }

    td:last-child {
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>
@endsection
