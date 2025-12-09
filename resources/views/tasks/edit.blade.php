@extends('layouts.app')

@section('title', 'Editar: ' . $task->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tarefas</a></li>
    <li class="breadcrumb-item"><a href="{{ route('tasks.show', $task->id) }}">{{ Str::limit($task->title, 20) }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Editar</li>
@endsection

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2 mb-1">
                <i class="bi bi-pencil-square me-2"></i>Editar Tarefa
            </h1>
            <p class="text-muted mb-0">Atualize os dados desta tarefa</p>
        </div>
        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline-secondary btn-custom">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
@endsection

@section('content')
    @include('tasks.partials.form', [
        'action' => route('tasks.update', $task->id),
        'method' => 'PUT',
        'task' => $task
    ])
@endsection