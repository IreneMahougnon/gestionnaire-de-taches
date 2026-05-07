@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Modifier la tâche</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" value="{{ $task->titre }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4">{{ $task->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Statut</label>
            <select name="statut" class="form-control">
                <option value="a_faire" {{ $task->statut == 'a_faire' ? 'selected' : '' }}>À faire</option>
                <option value="en_cours" {{ $task->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="termine" {{ $task->statut == 'termine' ? 'selected' : '' }}>Terminé</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Deadline</label>
            <input type="date" name="deadline" class="form-control" value="{{ $task->deadline ? $task->deadline->format('Y-m-d') : '' }}">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>

@endsection