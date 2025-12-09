@extends('layouts.app')

@section('title', 'Minhas Tarefas')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Tarefas</li>
@endsection

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2 mb-1">
                <i class="bi bi-list-check me-2"></i>Minhas Tarefas
            </h1>
            <p class="text-muted mb-0">
                Gerencie suas tarefas diárias
                @if($tasks->total())
                    <span class="badge bg-primary ms-2 ml-cel">{{ $tasks->total() }} tarefas</span>
                @endif
            </p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-custom">
            <i class="bi bi-plus-circle me-1"></i>Nova Tarefa
        </a>
    </div>
@endsection

@section('content')
    <!-- Filtros (opcional) -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card-custom p-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <select class="form-select" id="filterStatus">
                            <option value="">Todos os status</option>
                            <option value="is_completed">Concluídas</option>
                            <option value="pending">Pendentes</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   id="searchTasks" 
                                   placeholder="Buscar por título ou descrição...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mt-cel">
            <div class="card-custom p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Resumo</h6>
                        <small class="text-muted">Estatísticas</small>
                    </div>
                    <div class="text-end">
                        <div class="text-success">
                            <i class="bi bi-check2-circle"></i>
                            {{ $completedCount }}
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-clock"></i>
                            {{ $pendingCount }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lista de Tarefas -->
    @if($tasks->isEmpty())
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-inbox display-1 text-muted"></i>
            </div>
            <h3 class="text-muted">Nenhuma tarefa encontrada</h3>
            <p class="text-muted mb-4">Comece criando sua primeira tarefa!</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-custom">
                <i class="bi bi-plus-circle me-2"></i>Criar Primeira Tarefa
            </a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($tasks as $task)
                <div class="col">
                    @include('tasks.partials.card', ['task' => $task])
                </div>
            @endforeach
        </div>
        
        <!-- Paginação -->
        @if($tasks->hasPages())
            <div class="mt-5">
                @include('layouts.components.pagination', ['paginator' => $tasks])
            </div>
        @endif
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filtro por status
        const filterStatus = document.getElementById('filterStatus');
        filterStatus.addEventListener('change', function() {
            const status = this.value;
            let url = new URL(window.location.href);
            
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            
            window.location.href = url.toString();
        });
        
        // Busca (simples - recarrega a página)
        const searchInput = document.getElementById('searchTasks');
        let searchTimeout;
        
        searchInput.addEventListener('keyup', function(e) {
            clearTimeout(searchTimeout);
            
            if (e.key === 'Enter') {
                performSearch();
                return;
            }
            
            searchTimeout = setTimeout(performSearch, 500);
        });
        
        function performSearch() {
            const query = searchInput.value.trim();
            let url = new URL(window.location.href);
            
            if (query) {
                url.searchParams.set('search', query);
            } else {
                url.searchParams.delete('search');
            }
            
            window.location.href = url.toString();
        }
    });
</script>
@endpush