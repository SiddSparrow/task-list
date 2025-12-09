@extends('layouts.app')

@section('title', $task->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tarefas</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($task->title, 30) }}</li>
@endsection

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2 mb-1">Detalhes da Tarefa</h1>
            <p class="text-muted mb-0">Visualize todos os detalhes desta tarefa</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary btn-custom">
                <i class="bi bi-pencil-square me-1"></i>Editar
            </a>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-custom">
                <i class="bi bi-arrow-left me-1"></i>Voltar
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <!-- Card Principal -->
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="h3 mb-2">{{ $task->title }}</h2>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge-custom {{ $task->is_completed ? 'bg-success' : 'bg-warning' }}">
                                <i class="bi {{ $task->is_completed ? 'bi-check-circle-fill' : 'bi-clock-fill' }} me-1"></i>
                                {{ $task->is_completed ? 'Concluída' : 'Pendente' }}
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-hash"></i> ID: {{ $task->id }}
                            </small>
                        </div>
                    </div>
                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" 
                                class="btn btn-custom {{ $task->is_completed ? 'btn-warning' : 'btn-success' }}">
                            <i class="bi {{ $task->is_completed ? 'bi-arrow-counterclockwise' : 'bi-check2-circle' }} me-1"></i>
                            {{ $task->is_completed ? 'Reabrir Tarefa' : 'Marcar como Concluída' }}
                        </button>
                    </form>
                </div>
                
                <!-- Descrição -->
                <div class="mb-5">
                    <h5 class="text-muted mb-3 border-bottom pb-2">
                        <i class="bi bi-card-text me-2"></i>Descrição
                    </h5>
                    @if($task->description)
                        <div class="p-4 bg-light rounded">
                            <p style="white-space: pre-line; line-height: 1.8;">{{ $task->description }}</p>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-info-circle display-6 text-muted mb-3 d-block"></i>
                            <p class="text-muted fs-5">Esta tarefa não possui uma descrição detalhada.</p>
                        </div>
                    @endif
                </div>
                
                <!-- Ações -->
                <div class="d-flex flex-column flex-md-row gap-3 pt-4 border-top">
                    <a href="{{ route('tasks.edit', $task->id) }}" 
                       class="btn btn-primary btn-custom flex-fill">
                        <i class="bi bi-pencil-square me-2"></i>
                        Editar Tarefa
                    </a>
                    
                    <form action="{{ route('tasks.destroy', $task->id) }}" 
                          method="POST" 
                          class="d-inline flex-fill"
                          data-confirm="Tem certeza que deseja excluir esta tarefa? Esta ação não pode ser desfeita.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-custom w-100">
                            <i class="bi bi-trash3 me-2"></i>
                            Excluir Tarefa
                        </button>
                    </form>
                    
                    <a href="{{ route('tasks.index') }}" 
                       class="btn btn-outline-secondary btn-custom flex-fill">
                        <i class="bi bi-list-ul me-2"></i>
                        Ver Todas as Tarefas
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Card de Metadados -->
            <div class="card-custom p-4 mb-4">
                <h5 class="text-muted mb-4">
                    <i class="bi bi-info-circle me-2"></i>Informações
                </h5>
                
                <div class="mb-4">
                    <h6 class="text-muted small mb-2">
                        <i class="bi bi-calendar-plus me-1"></i>Criada em
                    </h6>
                    <p class="h5">{{ $task->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="mb-4">
                    <h6 class="text-muted small mb-2">
                        <i class="bi bi-clock-history me-1"></i>Última atualização
                    </h6>
                    <p class="h5">{{ $task->updated_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="mb-4">
                    <h6 class="text-muted small mb-2">Tempo decorrido</h6>
                    <p class="h5">
                        @php
                            $diff = $task->created_at->diff(now());
                            $days = $diff->days;
                            $hours = $diff->h;
                        @endphp
                        @if($days > 0)
                            {{ $days }} dia{{ $days > 1 ? 's' : '' }}
                        @elseif($hours > 0)
                            {{ $hours }} hora{{ $hours > 1 ? 's' : '' }}
                        @else
                            Menos de 1 hora
                        @endif
                    </p>
                </div>
                
                <hr class="my-4">
                
                <!-- Ações Rápidas -->
                <div class="d-grid gap-2">
                    <a href="{{ route('tasks.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Criar Nova Tarefa
                    </a>
                    <button onclick="window.history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-return-left me-1"></i>Voltar
                    </button>
                </div>
            </div>
            
            <!-- Card de Status -->
            <div class="card-custom p-4">
                <h5 class="text-muted mb-4">
                    <i class="bi bi-graph-up me-2"></i>Status
                </h5>
                
                <div class="progress mb-3" style="height: 25px;">
                    @php
                        $totalTasks = \App\Models\Task::count();
                        $completedPercentage = $totalTasks > 0 ? (\App\Models\Task::where('is_completed', true)->count() / $totalTasks * 100) : 0;
                    @endphp
                    <div class="progress-bar bg-success" 
                         role="progressbar" 
                         style="width: {{ $completedPercentage }}%"
                         aria-valuenow="{{ $completedPercentage }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        {{ number_format($completedPercentage, 1) }}%
                    </div>
                </div>
                
                <div class="text-center">
                    <p class="mb-1">
                        <span class="badge bg-success">{{ \App\Models\Task::where('is_completed', true)->count() }}</span>
                        <span class="text-muted ms-2">Concluídas</span>
                    </p>
                    <p class="mb-0">
                        <span class="badge bg-warning">{{ \App\Models\Task::where('is_completed', false)->count() }}</span>
                        <span class="text-muted ms-2">Pendentes</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection