@extends('layouts.app')

@section('title', 'Nova Tarefa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tarefas</a></li>
    <li class="breadcrumb-item active" aria-current="page">Nova Tarefa</li>
@endsection

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2 mb-1">
                <i class="bi bi-plus-circle me-2"></i>Criar Nova Tarefa
            </h1>
            <p class="text-muted mb-0">Adicione uma nova tarefa à sua lista</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-custom">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
@endsection

@section('content')
    @include('tasks.partials.form', [
        'action' => route('tasks.store'),
        'method' => 'POST'
    ])
@endsection