<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Task List'))</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Header -->
    @include('layouts.components.header')
    
    <!-- Conteúdo Principal -->
    <main class="main-container fade-in">
        <!-- Alertas (sucesso/erro) -->
        @include('layouts.components.alerts')
        
        <!-- Breadcrumb (opcional) -->
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif
        
        <!-- Título da Página -->
        @hasSection('page-header')
            <div class="page-header mb-4">
                @yield('page-header')
            </div>
        @endif
        
        <!-- Conteúdo da Página -->
        <div class="content">
            @yield('content')
        </div>
    </main>
    
    <!-- Footer -->
    @include('layouts.components.footer')
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personalizado -->
    <script>
        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Task List App carregado');
            
            // Auto-dismiss alerts após 5 segundos
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Confirmação para ações destrutivas
            const deleteForms = document.querySelectorAll('form[data-confirm]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm(this.getAttribute('data-confirm') || 'Tem certeza?')) {
                        e.preventDefault();
                        return false;
                    }
                });
            });
            
            // Tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // Funções utilitárias
        window.TaskList = {
            showToast(type, message) {
                const toastEl = document.createElement('div');
                toastEl.className = `toast align-items-center text-white bg-${type} border-0`;
                toastEl.setAttribute('role', 'alert');
                toastEl.setAttribute('aria-live', 'assertive');
                toastEl.setAttribute('aria-atomic', 'true');
                
                toastEl.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                `;
                
                document.body.appendChild(toastEl);
                const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                toast.show();
                
                toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
            },
            
            formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('pt-BR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        };
    </script>
    
    <!-- Scripts específicos da página -->
    @stack('scripts')
</body>
</html>