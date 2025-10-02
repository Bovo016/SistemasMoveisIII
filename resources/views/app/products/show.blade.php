@extends('app.layouts.template')

@section('title', 'Visualizar Produto')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card mb-4 border-0">
        <div class="card-body py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-light">
                    <i class="fas fa-chevron-left me-2"></i> Voltar
                </a>
                <div>
                    <h2 class="h4 fw-bold mb-1"><i class="fas fa-eye me-2"></i> Produto</h2>
                    <p class="text-muted mb-0">Visualização e ações rápidas.</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary"><i class="fas fa-pen me-2"></i> Editar</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Excluir este produto?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger"><i class="fas fa-trash me-2"></i> Excluir</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Imagem -->
        <div class="col-lg-5">
            <div class="card h-100 border-0">
                <div class="card-body d-flex align-items-center justify-content-center">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height:420px; object-fit:contain;">
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-image fa-3x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Sem imagem</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detalhes -->
        <div class="col-lg-7">
            <div class="card h-100 border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">{{ $product->name }}</h3>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(148,163,184,.08);">
                                <div><i class="fas fa-calendar-plus text-success"></i></div>
                                <div class="small">
                                    <div class="text-muted">Criado em</div>
                                    <div>{{ $product->created_at->format('d/m/Y') }} às {{ $product->created_at->format('H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(148,163,184,.08);">
                                <div><i class="fas fa-rotate text-primary"></i></div>
                                <div class="small">
                                    <div class="text-muted">Atualizado em</div>
                                    <div>{{ $product->updated_at->format('d/m/Y') }} às {{ $product->updated_at->format('H:i') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                            <i class="fas fa-pen me-2"></i> Editar
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-light">
                            <i class="fas fa-list me-2"></i> Voltar para a lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection