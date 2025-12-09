{{-- resources/views/components/pagination-responsive.blade.php --}}
@props(['paginator'])

@if ($paginator->hasPages())
    @php
        // Função helper para detectar mobile
        function isMobileUserAgent() {
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            return preg_match('/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent);
        }
        
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        
        // Definir quantas páginas mostrar baseado no user agent
        $isMobile = isMobileUserAgent();
        $start = $isMobile ? max(1, $current - 1) : max(1, $current - 2);
        $end = $isMobile ? min($last, $current + 1) : min($last, $current + 2);
    @endphp
    
    <nav class="pagination-responsive" aria-label="Paginação">
        {{-- Informações gerais (visível em desktop) --}}
        <div class="pagination-info d-none d-md-block text-center mb-3">
            <span class="text-muted">
                Página <strong>{{ $paginator->currentPage() }}</strong> 
                de <strong>{{ $paginator->lastPage() }}</strong>
                • 
                <strong>{{ $paginator->total() }}</strong> tarefas
            </span>
        </div>
        
        {{-- Informações mobile --}}
        <div class="pagination-mobile-info d-md-none text-center mb-3">
            <small class="text-muted">
                <strong>{{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</strong>
                • {{ $paginator->total() }} tarefas
            </small>
        </div>
        
        {{-- Navegação Desktop --}}
        <ul class="pagination pagination-desktop d-none d-md-flex justify-content-center">
            {{-- Primeira página --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-double-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}" title="Primeira página">
                        <i class="bi bi-chevron-double-left"></i>
                    </a>
                </li>
            @endif

            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Anterior</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                        Anterior
                    </a>
                </li>
            @endif

            {{-- Mostra "..." no início se necessário --}}
            @if ($start > 1)
                <li class="page-item disabled d-none d-md-block">
                    <span class="page-link">...</span>
                </li>
            @endif
            
            {{-- Números das páginas --}}
            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $current)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($page) }}">
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endfor

            {{-- Mostra "..." no final se necessário --}}
            @if ($end < $last)
                <li class="page-item disabled d-none d-md-block">
                    <span class="page-link">...</span>
                </li>
            @endif

            {{-- Próximo --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                        Próximo
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Próximo</span>
                </li>
            @endif

            {{-- Última página --}}
            @if ($current == $last)
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-double-right"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($last) }}" title="Última página">
                        <i class="bi bi-chevron-double-right"></i>
                    </a>
                </li>
            @endif
        </ul>
        
        {{-- Navegação Mobile (simplificada) --}}
        <div class="pagination-mobile d-md-none">
            <div class="row g-2">
                {{-- Anterior --}}
                <div class="col-4">
                    @if ($paginator->onFirstPage())
                        <button class="btn btn-outline-secondary w-100 disabled" disabled>
                            <i class="bi bi-chevron-left me-1"></i>Anterior
                        </button>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-chevron-left me-1"></i>Anterior
                        </a>
                    @endif
                </div>
                
                {{-- Seletor de página --}}
                <div class="col-4">
                    <div class="dropdown-center">
                        <button class="btn btn-light w-100 dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            {{ $current }}
                        </button>
                        <ul class="dropdown-menu w-100">
                            @for ($page = 1; $page <= $last; $page++)
                                <li>
                                    <a class="dropdown-item {{ $page == $current ? 'active' : '' }}"
                                       href="{{ $paginator->url($page) }}">
                                        Página {{ $page }}
                                    </a>
                                </li>
                            @endfor
                        </ul>
                    </div>
                </div>
                
                {{-- Próximo --}}
                <div class="col-4">
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-primary w-100">
                            Próximo<i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    @else
                        <button class="btn btn-outline-secondary w-100 disabled" disabled>
                            Próximo<i class="bi bi-chevron-right ms-1"></i>
                        </button>
                    @endif
                </div>
            </div>
            
            {{-- Indicadores de página (mobile) --}}
            <div class="text-center mt-3">
                <div class="d-flex justify-content-center">
                    @for ($i = 1; $i <= min(5, $last); $i++)
                        <div class="page-indicator mx-1 {{ $i == $current ? 'active' : '' }}"></div>
                    @endfor
                    {{-- @if ($last > 5)
                        <span class="text-muted ms-1">+{{ $last - 5 }}</span>
                    @endif --}}
                </div>
            </div>
        </div>
        
        {{-- Itens por página (desktop only) --}}
        @if(request('per_page') || $paginator->perPage() != 15)
            <div class="text-center mt-3 d-none d-md-block">
                <small class="text-muted">
                    Mostrando {{ $paginator->perPage() }} itens por página
                    <a href="{{ url()->current() }}" class="ms-2">
                        <i class="bi bi-x-circle"></i> Redefinir
                    </a>
                </small>
            </div>
        @endif
    </nav>
@endif

<style>
/* Estilos gerais */
.pagination-responsive {
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

/* Desktop */
.pagination-desktop .page-link {
    padding: 10px 16px;
    margin: 0 3px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    color: #495057;
    font-weight: 500;
    transition: all 0.2s;
    min-width: 45px;
    text-align: center;
}

.pagination-desktop .page-link:hover {
    background-color: #4361ee;
    color: white;
    border-color: #4361ee;
    transform: translateY(-1px);
}

.pagination-desktop .page-item.active .page-link {
    background-color: #4361ee;
    border-color: #4361ee;
    color: white;
}

.pagination-desktop .page-item.disabled .page-link {
    color: #adb5bd;
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

/* Mobile */
.pagination-mobile .btn {
    padding: 10px 5px;
    font-size: 0.85rem;
    border-radius: 8px;
    white-space: nowrap;
}

.pagination-mobile .dropdown-toggle {
    font-weight: 600;
    background: white;
    border: 1px solid #dee2e6;
}

.pagination-mobile .dropdown-menu {
    max-height: 200px;
    overflow-y: auto;
}

.pagination-mobile .page-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #dee2e6;
    transition: all 0.3s;
}

.pagination-mobile .page-indicator.active {
    background-color: #4361ee;
    transform: scale(1.3);
}

/* Media Queries para celular */
@media (max-width: 768px) {
    .pagination-responsive {
        padding: 15px;
        margin: 0 -15px;
        border-radius: 0;
        border-top: 1px solid #e9ecef;
        box-shadow: none;
    }
    
    .pagination-mobile .btn {
        padding: 12px 5px;
        font-size: 0.8rem;
    }
    
    .pagination-mobile .btn i {
        font-size: 0.9rem;
    }
    
    /* Ajuste para telas muito pequenas */
    @media (max-width: 360px) {
        .pagination-mobile .btn {
            font-size: 0.75rem;
            padding: 10px 3px;
        }
        
        .pagination-mobile .btn i {
            font-size: 0.8rem;
        }
        
        .pagination-mobile-info {
            font-size: 0.8rem;
        }
    }
}

/* Media Queries para tablets */
@media (min-width: 769px) and (max-width: 992px) {
    .pagination-desktop .page-link {
        padding: 8px 12px;
        margin: 0 2px;
        min-width: 40px;
        font-size: 0.9rem;
    }
    
    .pagination-info {
        font-size: 0.9rem;
    }
}

/* Animações */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.pagination-responsive {
    animation: fadeIn 0.3s ease-out;
}

/* Acessibilidade */
.pagination-desktop .page-link:focus,
.pagination-mobile .btn:focus {
    outline: 2px solid #4361ee;
    outline-offset: 2px;
}

/* Estado de loading */
.pagination-loading {
    opacity: 0.6;
    pointer-events: none;
}
</style>