@extends('app.layouts.template')

@section('title', 'Produtos')

@section('content')
<div class="container-fluid px-4 py-4">

    <!-- Cabeçalho -->
    <div class="card mb-4 border-0">
        <div class="card-body py-4 d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3">
            <div class="flex-grow-1">
                <h2 class="h4 fw-bold mb-1"><i class="fas fa-cubes me-2"></i> Meus Produtos</h2>
                <p class="text-muted mb-0">Gerencie seus itens do catálogo.</p>
            </div>
            <div class="d-flex gap-2 ms-md-auto">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Novo produto
                </a>
            </div>
        </div>
    </div>

    <!-- Lista -->
    <div class="card border-0">
        <div class="card-body p-0">
            @if ($products->count() > 0)
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:72px;">Img</th>
                                <th>Nome</th>
                                <th class="text-nowrap">Criado em</th>
                                <th class="text-nowrap">Atualizado em</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="rounded" style="width:52px;height:52px;object-fit:cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center rounded" style="width:52px;height:52px;background:rgba(148,163,184,.12);">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td class="text-muted">
                                        {{ $product->created_at->format('d/m/Y') }} <span class="text-muted">às</span> {{ $product->created_at->format('H:i') }}
                                    </td>
                                    <td class="text-muted">
                                        {{ $product->updated_at->format('d/m/Y') }} <span class="text-muted">às</span> {{ $product->updated_at->format('H:i') }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-light me-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-primary me-1">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este produto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($products->hasPages())
                    <div class="p-3">
                        {{ $products->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            @else
                <div class="p-5 text-center">
                    <i class="fas fa-box-open fa-2x mb-2 text-muted"></i>
                    <p class="text-muted mb-3">Nenhum produto encontrado.</p>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Cadastrar primeiro produto
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
