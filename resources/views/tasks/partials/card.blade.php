{{-- resources/views/tasks/partials/card.blade.php --}}
<div class="card task-card h-100 {{ $task->is_completed ? 'border-success' : '' }}">
    <div class="card-body d-flex flex-column">
        <!-- Cabeçalho do Card -->
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h5 class="card-title {{ $task->is_completed ? 'text-decoration-line-through text-muted' : 'fw-bold' }}">
                {{ $task->title }}
            </h5>
            <span class="badge-custom {{ $task->is_completed ? 'bg-success' : 'bg-warning' }}">
                <i class="bi {{ $task->is_completed ? 'bi-check-circle' : 'bi-clock' }} me-1"></i>
                {{ $task->is_completed ? 'Concluída' : 'Pendente' }}
            </span>
        </div>
        
        <!-- Descrição (se houver) -->
        @if($task->description)
            <p class="card-text flex-grow-1 text-muted mb-3">
                {{ Str::limit($task->description, 150) }}
            </p>
        @else
            <div class="flex-grow-1 mb-3">
                <p class="text-muted fst-italic small">
                    <i class="bi bi-info-circle me-1"></i>Sem descrição
                </p>
            </div>
        @endif
        
        <!-- Metadados -->
        <div class="task-meta text-muted small mb-3">
            <div class="d-flex justify-content-between">
                <span>
                    <i class="bi bi-calendar me-1"></i>
                    {{ $task->created_at->format('d/m/Y') }}
                </span>
                <span>
                    <i class="bi bi-clock me-1"></i>
                    {{ $task->created_at->format('H:i') }}
                </span>
            </div>
        </div>
        
        <!-- Ações -->
        <div class="d-flex gap-2 mt-auto">
            <a href="{{ route('tasks.show', $task->id) }}" 
               class="btn btn-outline-primary btn-sm flex-fill"
               data-bs-toggle="tooltip"
               title="Ver detalhes">
                <i class="bi bi-eye"></i>
                <span class="d-none d-md-inline">Ver</span>
            </a>
            
            <a href="{{ route('tasks.edit', $task->id) }}" 
               class="btn btn-outline-secondary btn-sm flex-fill"
               data-bs-toggle="tooltip"
               title="Editar tarefa">
                <i class="bi bi-pencil"></i>
                <span class="d-none d-md-inline">Editar</span>
            </a>
            
            <form action="{{ route('tasks.destroy', $task->id) }}" 
                  method="POST" 
                  class="d-inline flex-fill"
                  data-confirm="Tem certeza que deseja excluir esta tarefa?">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="btn btn-outline-danger btn-sm w-100"
                        data-bs-toggle="tooltip"
                        title="Excluir tarefa">
                    <i class="bi bi-trash"></i>
                    <span class="d-none d-md-inline">Excluir</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.task-card {
    transition: all 0.3s ease;
    border: 1px solid #dee2e6;
}
.task-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}
</style>