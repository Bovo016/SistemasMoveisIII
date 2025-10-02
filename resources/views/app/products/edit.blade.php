@extends('app.layouts.template')

@section('title', 'Editar Produto')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card mb-4 border-0">
        <div class="card-body py-4 d-flex align-items-center gap-3">
            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-light">
                <i class="fas fa-chevron-left me-2"></i> Voltar
            </a>
            <div>
                <h2 class="h4 fw-bold mb-1"><i class="fas fa-pen-to-square me-2"></i> Editar produto</h2>
                <p class="text-muted mb-0">Atualize as informações do item.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pré-visualização -->
        <div class="col-lg-4">
            <div class="card h-100 border-0">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mb-3" style="max-height:280px; object-fit:contain;">
                    @else
                        <div class="py-5">
                            <i class="fas fa-image fa-3x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Sem imagem</p>
                        </div>
                    @endif
                    <div class="small text-muted mt-3">
                        Criado em {{ $product->created_at->format('d/m/Y') }} às {{ $product->created_at->format('H:i') }}<br>
                        Atualizado em {{ $product->updated_at->format('d/m/Y') }} às {{ $product->updated_at->format('H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário -->
        <div class="col-lg-8">
            <div class="card border-0">
                <div class="card-body p-4">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="form-label small text-uppercase"><i class="fas fa-tag me-2"></i> Nome do produto</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block mt-2"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label small text-uppercase"><i class="fas fa-images me-2"></i> Imagem do produto</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback d-block mt-2"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-light"><i class="fas fa-ban me-2"></i> Cancelar</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk me-2"></i> Salvar alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection