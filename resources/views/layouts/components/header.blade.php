<header class="mb-5 margin-bottom-mobile">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded-bottom shadow">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-square me-2"></i>
                <span class="fw-bold">{{ config('app.name', 'Task List') }}</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}" 
                           href="{{ route('tasks.index') }}">
                            <i class="bi bi-list-check me-1"></i> Minhas Tarefas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}" 
                           href="{{ route('tasks.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Nova Tarefa
                        </a>
                    </li>
                </ul>
                
                <!-- Estatísticas (opcional) -->
                <div class="d-flex align-items-center text-light">
                    <small class="me-3">
                        <i class="bi bi-check2-circle text-success me-1"></i>
                        {{ \App\Models\Task::where('is_completed', true)->count() }} concluídas
                    </small>
                    <small>
                        <i class="bi bi-clock text-warning me-1"></i>
                        {{ \App\Models\Task::where('is_completed', false)->count() }} pendentes
                    </small>
                </div>
            </div>
        </div>
    </nav>
</header>