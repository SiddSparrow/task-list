<footer class="mt-5 pt-4 border-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-muted">
                    <i class="bi bi-check2-square me-2"></i>{{ config('app.name', 'Task List') }}
                </h5>
                <p class="text-muted small">
                    Sistema simples de gerenciamento de tarefas desenvolvido com Laravel.
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-muted small mb-0">
                    <i class="bi bi-code-slash me-1"></i> Laravel {{ app()->version() }}
                    • <i class="bi bi-calendar me-1"></i> {{ date('Y') }}
                </p>
                <p class="text-muted small">
                    <i class="bi bi-github me-1"></i>
                    <a href="https://github.com" class="text-decoration-none text-muted" target="_blank">
                        Código fonte
                    </a>
                </p>
            </div>
        </div>
    </div>
</footer>