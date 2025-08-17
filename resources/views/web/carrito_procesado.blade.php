@extends('web.plantilla')
@section('contenido')
<style>
    .empresarial-bg {
        background: linear-gradient(135deg, #f4f6f8 0%, #e9ecef 100%);
        min-height: 100vh;
    }
    .empresarial-card {
        border: none;
        border-radius: 1.5rem;
        box-shadow: 0 6px 32px 0 rgba(44, 62, 80, 0.10);
        background: #fff url('/img/mikel.png') no-repeat center center;
        background-size: 60% auto;
        position: relative;
        overflow: hidden;
    }
    .empresarial-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.85);
        z-index: 1;
    }
    .empresarial-card > * {
        position: relative;
        z-index: 2;
    }
    .empresarial-icon {
        color: #198754;
        background: #eafaf1;
        border-radius: 50%;
        padding: 18px 22px;
        font-size: 3rem;
        margin-bottom: 1.2rem;
        box-shadow: 0 2px 8px 0 rgba(25,135,84,0.08);
    }
    .empresarial-title {
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    .empresarial-lead {
        color: #495057;
        font-size: 1.18rem;
        margin-bottom: 2rem;
    }
    .empresarial-btn {
        background: #2c3e50;
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 0.75rem 2.5rem;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px 0 rgba(44,62,80,0.10);
        transition: background 0.2s;
    }
    .empresarial-btn:hover {
        background: #1a232b;
        color: #fff;
    }
</style>

<div class="empresarial-bg d-flex align-items-center justify-content-center">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="empresarial-card p-5 text-center">
                    <img src="/img/mikel.png" alt="Logo empresa" style="max-width:110px;max-height:110px;margin-bottom:1.2rem;box-shadow:0 2px 8px 0 rgba(44,62,80,0.10);border-radius:1rem; background:rgba(255,255,255,0.7);">
                    <span class="empresarial-icon"><i class="fas fa-briefcase"></i></span>
                    <h2 class="empresarial-title">¡Pedido procesado con éxito!</h2>
                    <p class="empresarial-lead">Tu pedido ha sido registrado correctamente.<br>En breve recibirás una notificación con los detalles y el estado de tu compra.<br><span style="color:#198754;font-weight:500;">¡Gracias por confiar en nuestra empresa!</span></p>
                    <a href="/Tienda" class="empresarial-btn">Seguir comprando</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
