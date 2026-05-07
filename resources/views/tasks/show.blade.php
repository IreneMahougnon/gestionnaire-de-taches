@extends('layouts.app')

@section('content')

<div class="container">
    <h1>{{ $task->titre }}</h1>

    <div class="card mt-4">
        <div class="card-body">

            <p><strong>Description :</strong> {{ $task->description ?? 'Aucune description' }}</p>

            <p><strong>Statut :</strong> 
                @if($task->statut == 'a_faire')
                    <span class="badge bg-secondary">À faire</span>
                @elseif($task->statut == 'en_cours')
                    <span class="badge bg-warning">En cours</span>
                @else
                    <span class="badge bg-success">Terminé</span>
                @endif
            </p>

            <p><strong>Deadline :</strong> {{ $task->deadline ? $task->deadline->format('d/m/Y') : 'Aucune' }}</p>

            <p><strong>Créée le :</strong> {{ $task->created_at->format('d/m/Y') }}</p>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

@endsection