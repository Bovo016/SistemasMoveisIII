@extends('app.layouts.template')

@section('title', 'Novo Produto')

@section('content')
<div class="screen-neo container-fluid px-4 py-4">
    <!-- HERO / TOP BAR -->
    <div class="neo-hero rounded-3 p-4 mb-4 position-relative overflow-hidden">
        <div class="d-flex align-items-start align-items-md-center flex-column flex-md-row gap-3">
            <a href="{{ route('products.index') }}" class="btn btn-ghost back-pill">
                <i class="fas fa-chevron-left me-2"></i> Voltar
            </a>

            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="neo-badge">Cadastro</span>
                    <h1 class="h3 mb-0 fw-semibold d-flex align-items-center">
                        <i class="fas fa-box-open me-2"></i>
                        Criar novo produto
                    </h1>
                </div>
                <p class="text-muted mt-2 mb-0">Preencha as informações para adicionar um item ao catálogo.</p>
            </div>

            <div class="neo-steps ms-md-auto">
                <span class="step active"></span>
                <span class="step"></span>
                <span class="step"></span>
            </div>
        </div>
        <div class="bg-shape-1"></div>
        <div class="bg-shape-2"></div>
    </div>

    <!-- FORM CARD -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="neo-card border-0 rounded-4">
                <div class="neo-card-body p-4 p-md-5">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm" novalidate>
                        @csrf

                        <!-- NAME -->
                        <div class="mb-4">
                            <label for="name" class="form-label small text-uppercase neo-label">
                                <i class="fas fa-tag me-2"></i> Nome do produto
                            </label>
                            <input
                                type="text"
                                class="neo-input @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Ex.: Camiseta Oversized Neo"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-circle-exclamation me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- IMAGE -->
                        <div class="mb-4">
                            <label for="image" class="form-label small text-uppercase neo-label">
                                <i class="fas fa-images me-2"></i> Imagem do produto
                            </label>

                            <input
                                type="file"
                                class="d-none @error('image') is-invalid @enderror"
                                id="image"
                                name="image"
                                accept="image/*"
                            >

                            <div class="neo-droparea" id="dropZone" onclick="document.getElementById('image').click()">
                                <div class="upload-default" id="uploadDefault">
                                    <i class="fas fa-cloud-arrow-up fa-2x mb-2"></i>
                                    <h6 class="mb-1">Selecione ou arraste aqui</h6>
                                    <p class="text-muted mb-0">JPG, PNG, GIF • até 2MB</p>
                                </div>

                                <div class="upload-preview d-none" id="uploadPreview">
                                    <img id="preview-img" class="img-fluid rounded-3 shadow-sm" alt="Pré-visualização">
                                    <div class="preview-actions mt-3 d-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-danger rounded-pill" onclick="removeImage()">
                                            <i class="fas fa-xmark me-1"></i> Remover
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-light rounded-pill" onclick="document.getElementById('image').click()">
                                            <i class="fas fa-arrows-rotate me-1"></i> Trocar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @error('image')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-circle-exclamation me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- ACTIONS -->
                        <div class="d-flex flex-column flex-md-row gap-2 gap-md-3 justify-content-end pt-4 mt-2 border-top border-0">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-light rounded-pill px-4">
                                <i class="fas fa-ban me-2"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 neo-shadow">
                                <i class="fas fa-floppy-disk me-2"></i> Salvar produto
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- FOOT HINT -->
            <div class="text-center text-muted small mt-3">
                <i class="fas fa-shield-heart me-1"></i> Apenas aparência alterada. Lógica do app intacta.
            </div>
        </div>
    </div>
</div>

<style>
/* Escopo para não vazar estilos */
.screen-neo{ --neo-bg:#0b1120; --neo-card:#0f172a; --neo-border:rgba(148,163,184,.18);
    --neo-text:#e5e7eb; --neo-muted:#9aa4b2; --neo-primary:#8b5cf6; --neo-primary-2:#7c3aed; --neo-accent:#22c55e; }

.screen-neo :where(.text-muted){ color:var(--neo-muted) !important; }

.neo-hero{
    background: radial-gradient(900px 300px at -10% -20%, rgba(139,92,246,.25), transparent),
                radial-gradient(700px 240px at 110% -10%, rgba(34,197,94,.18), transparent),
                linear-gradient(180deg, #0b1120 0%, #0c1322 100%);
    border: 1px solid var(--neo-border);
    color: var(--neo-text);
    position: relative;
}
.neo-badge{
    display:inline-block; font-size:.75rem; letter-spacing:.08em; text-transform:uppercase;
    padding:.35rem .6rem; border-radius:999px; color:#c3bff5; background:rgba(139,92,246,.14);
    border:1px solid rgba(139,92,246,.35);
}
.neo-steps .step{
    display:inline-block; width:8px; height:8px; border-radius:50%;
    background:rgba(148,163,184,.35); margin-left:.35rem;
}
.neo-steps .step.active{ background:linear-gradient(135deg, var(--neo-primary), var(--neo-primary-2)); box-shadow:0 0 0 2px rgba(139,92,246,.25); }
.bg-shape-1,.bg-shape-2{ position:absolute; filter:blur(60px); opacity:.35; pointer-events:none; }
.bg-shape-1{ width:220px; height:220px; right:-60px; top:-40px; background:radial-gradient(closest-side, var(--neo-primary), transparent); }
.bg-shape-2{ width:280px; height:280px; left:-80px; bottom:-80px; background:radial-gradient(closest-side, var(--neo-accent), transparent); }

.neo-card{
    background: linear-gradient(180deg, rgba(15,23,42,.92), rgba(15,23,42,.86));
    border:1px solid var(--neo-border);
    color: var(--neo-text);
    backdrop-filter: blur(10px);
}
.neo-card-body{ position:relative; }

.back-pill{
    border-radius:999px; padding:.5rem 1rem;
    color:#dbe0ea; border:1px solid var(--neo-border); background:rgba(2,6,23,.4);
}
.back-pill:hover{ color:#fff; background:rgba(255,255,255,.04); }

.neo-label{ color:#cbd5e1; letter-spacing:.06em; }

.neo-input{
    width:100%; border-radius:14px; padding:.85rem 1rem; border:1px solid var(--neo-border);
    background:rgba(12,18,32,.9); color:var(--neo-text); outline: none;
    transition:.2s ease;
}
.neo-input:focus{
    border-color: rgba(139,92,246,.6);
    box-shadow: 0 0 0 .2rem rgba(139,92,246,.25);
    background: rgba(14,20,36,.96);
}

.neo-droparea{
    border:1px dashed rgba(139,92,246,.45);
    border-radius:16px; padding:2rem; text-align:center; cursor:pointer;
    background: linear-gradient(180deg, rgba(16,24,40,.6), rgba(16,24,40,.3));
    transition: .2s ease; position:relative;
}
.neo-droparea:hover{ transform: translateY(-1px); box-shadow:0 10px 30px rgba(2,6,23,.35); }
.neo-droparea.dragover{
    border-color: rgba(139,92,246,.9);
    background: linear-gradient(180deg, rgba(139,92,246,.12), rgba(16,24,40,.25));
}

.upload-default h6{ color:var(--neo-text); font-weight:600; }
.upload-default i{ color:var(--neo-primary); text-shadow:0 4px 24px rgba(139,92,246,.35); }
.upload-preview img{ max-height:260px; object-fit:contain; }

.btn-primary{
    background: linear-gradient(135deg, var(--neo-primary), var(--neo-primary-2));
    border:1px solid rgba(139,92,246,.55);
}
.btn-outline-light{
    border:1px solid var(--neo-border);
}
.neo-shadow{ box-shadow:0 14px 36px rgba(139,92,246,.25); }

@media (max-width: 768px){
    .neo-hero{ padding:1.25rem; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput   = document.getElementById('image');
    const dropZone     = document.getElementById('dropZone');
    const uploadDefault= document.getElementById('uploadDefault');
    const uploadPreview= document.getElementById('uploadPreview');
    const previewImg   = document.getElementById('preview-img');

    // Input change
    imageInput.addEventListener('change', function(e){
        handleFile(e.target.files?.[0]);
    });

    // Drag & Drop
    ['dragover','dragenter'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => { e.preventDefault(); dropZone.classList.add('dragover'); });
    });
    ['dragleave','drop'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => { e.preventDefault(); dropZone.classList.remove('dragover'); });
    });
    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer?.files || [];
        if(files.length && files[0].type.startsWith('image/')){
            imageInput.files = files;
            handleFile(files[0]);
        }
    });

    function handleFile(file){
        if(!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            previewImg.src = ev.target.result;
            uploadDefault.classList.add('d-none');
            uploadPreview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    // Validação mínima
    document.getElementById('productForm').addEventListener('submit', function(e){
        const nameInput = document.getElementById('name');
        if(!nameInput.value.trim()){
            e.preventDefault();
            nameInput.focus();
        }
    });
});

function removeImage(){
    const imageInput    = document.getElementById('image');
    const uploadDefault = document.getElementById('uploadDefault');
    const uploadPreview = document.getElementById('uploadPreview');

    imageInput.value = '';
    uploadDefault.classList.remove('d-none');
    uploadPreview.classList.add('d-none');
}
</script>
@endsection
