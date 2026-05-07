@extends('layouts.app')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des tâches</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Nouvelle tâche</a>
    </div>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Deadline</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>{{ $task->titre }}</td>
                        <td>{{ $task->deadline ?? 'Aucune' }}</td>
                        <td>{{ $task->statut }}</td>
                        <td>
                           <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm" >Voir</a>
                           <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm" >Modifier</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" btn-sm>Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucune tâche pour le moment</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection