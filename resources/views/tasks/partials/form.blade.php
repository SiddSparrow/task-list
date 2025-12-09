{{-- resources/views/tasks/partials/form.blade.php --}}
<form action="{{ $action }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @if(isset($task) && $task->id)
        @method('PUT')
    @endif
    
    <div class="row">
        <div class="col-md-8">
            <div class="card-custom p-4 mb-4">
                <!-- Título -->
                <div class="mb-4">
                    <label for="title" class="form-label fw-bold">
                        <i class="bi bi-card-heading me-1"></i>Título da Tarefa *
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg @error('title') is-invalid @enderror" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $task->title ?? '') }}"
                           placeholder="Ex: Reunião com cliente"
                           required
                           autofocus>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Dê um nome claro e objetivo para sua tarefa.</div>
                </div>
                
                <!-- Descrição -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">
                        <i class="bi bi-card-text me-1"></i>Descrição
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="6"
                              placeholder="Descreva os detalhes da tarefa...">{{ old('description', $task->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Adicione detalhes, observações ou instruções importantes.</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card-custom p-4 mb-4">
                <!-- Status -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-toggle-on me-1"></i>Status
                    </h6>
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               role="switch" 
                               id="is_completed" 
                               name="is_completed" 
                               value="1"
                               {{ old('is_completed', $task->is_completed ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_completed">
                            Tarefa Concluída
                        </label>
                    </div>
                    <div class="form-text">Marque quando a tarefa estiver finalizada.</div>
                </div>
                
                <!-- Ações -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-custom">
                        <i class="bi bi-save me-1"></i>
                        {{ isset($task) && $task->id ? 'Atualizar Tarefa' : 'Criar Tarefa' }}
                    </button>
                    
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-custom">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancelar
                    </a>
                </div>
                
                <!-- Metadados (somente para edição) -->
                @if(isset($task) && $task->id)
                    <hr class="my-4">
                    <div class="text-muted small">
                        <p class="mb-1">
                            <i class="bi bi-calendar-plus me-1"></i>
                            Criada em: {{ $task->created_at->format('d/m/Y H:i') }}
                        </p>
                        @if($task->updated_at != $task->created_at)
                            <p class="mb-0">
                                <i class="bi bi-clock-history me-1"></i>
                                Atualizada em: {{ $task->updated_at->format('d/m/Y H:i') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</form>

<script>
    // Validação do formulário
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.needs-validation');
        forms.forEach(form => {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>