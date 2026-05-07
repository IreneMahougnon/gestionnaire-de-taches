@extends('layouts.app')

@section('content')

<div class="container" >
    <h1>Nouvelle tâche</h1>

    <form action="{{ route('tasks.store') }}" method="POST" >
        @csrf

        <div class="mb-3">
            <label for="">Titre</label>
            <input type="text" name="titre" class="form-control" required >
        </div>

        <div class="mb-3">
            <label for="">Description</label>
            <textarea  name="description" class="form-control" rows="4" ></textarea>
        </div>

        <div class="mb-3">
            <label for="">Statut</label>
            <select name="statut" class="form-control" id="">
                <option value="a_faire">A faire</option>
                <option value="en_cours">En cours</option>
                <option value="termine">Terminé</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="">Deadline</label>
            <input type="date" name="deadline" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Annuler</a>

    </form>

</div>

@endsection