@extends('web.plantilla')
@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\File;
    $files = File::files(public_path('files'));
    $tiendaImages = File::files(public_path('images'));
    $defaultImages = collect($files)
        ->merge(collect($tiendaImages))
        ->map(function($f){
            $folder = str_contains($f->getPath(), 'files') ? 'files/' : 'images/';
            return $folder . basename($f);
        })
        ->values()
        ->all();
@endphp
@section('contenido')
<div class="container py-4">
    <h1 class="mb-4" style="font-family:'Segoe UI', 'Roboto', 'Arial', sans-serif; font-weight:800; color:#2d3748;">Blog & Novedades</h1>
    <div class="row">
            @forelse($posts as $i => $post)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    @php
                        $imgSrc = $post->imagen ? 'files/' . $post->imagen : ($defaultImages[$i % count($defaultImages)] ?? null);
                    @endphp
                    <img src="{{ asset($imgSrc) }}" class="card-img-top" alt="{{ $post->titulo }}" style="object-fit:cover; max-height:180px;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title" style="font-weight:700; color:#2d3748;">{{ $post->titulo }}</h5>
                        <p class="card-text" style="color:#4a5568;">{{ Str::limit($post->contenido, 120) }}</p>
                        <div class="mt-auto">
                            <small class="text-muted">{{ $post->created_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">No hay novedades por el momento.</div>
            </div>
            @endforelse
    </div>
</div>
@endsection
