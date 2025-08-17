@extends("web.plantilla")
@section("contenido")
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    body { background: linear-gradient(135deg, #ef4444 0%, #f5f7fa 100%); }
    .login-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-form {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(239,68,68,0.10);
        max-width: 400px;
        width: 100%;
        margin: 0 auto;
        padding: 40px 32px 32px 32px;
        position: relative;
        border-top: 6px solid #ef4444;
        animation: fadeInDown 1s;
    }
    .login-title {
        color: #ef4444;
        font-family: 'Segoe UI', 'Arial', sans-serif;
        font-weight: 900;
        text-align: center;
        margin-bottom: 24px;
        font-size: 2rem;
        letter-spacing: 1px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        font-weight: 600;
        color: #222831;
        margin-bottom: 6px;
        display: block;
    }
    .input-icon {
        position: relative;
    }
    .input-icon i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #b0b3c2;
        font-size: 1.1rem;
    }
    .form-control {
        border-radius: 8px;
        border: 1.5px solid #e0e3e8;
        padding: 12px 15px 12px 38px;
        font-size: 16px;
        transition: border-color 0.3s ease;
        background: #f8fafc;
    }
    .form-control:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 0.12rem rgba(26,35,126,0.10);
        background: #fff;
    }
    .btn-login {
        background: #ef4444;
        border: none;
        color: white;
        padding: 13px 0;
        font-size: 18px;
        font-weight: 700;
        border-radius: 8px;
        width: 100%;
        transition: background 0.3s;
        box-shadow: 0 2px 8px rgba(239,68,68,0.08);
        margin-top: 10px;
        letter-spacing: 0.5px;
    }
    .btn-login:hover {
        background: #b91c1c;
        color: #fff;
        animation: heartBeat 1s;
    }
    .login-form .fa-user, .login-form .fa-envelope, .login-form .fa-lock {
        color: #b0b3c2;
    }
    .text-center.mt-4 p {
        color: #ef4444;
    }
    .text-center.mt-4 a {
        color: #ef4444;
        text-decoration:underline;
        font-weight:600;
    }
</style>

<section class="login-section">
    <div class="container">
        <div class="login-form animate__animated animate__fadeInDown">
            <h1 class="login-title animate__animated animate__fadeIn">Iniciar Sesión</h1>
            @if(session('msg'))
                <div class="alert alert-success text-center animate__animated animate__fadeInUp">
                    {{ session('msg') }}
                </div>
            @endif
            @if(isset($mensaje))
                <div class="alert alert-danger text-center animate__animated animate__fadeInUp">
                    {{ $mensaje }}
                </div>
            @endif
            <form method="POST" action="{{ url('/login') }}" id="formLogin">
                @csrf
                <div class="form-group animate__animated animate__fadeInLeft">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <div class="input-icon">
                        <i class="fa fa-envelope"></i>
                        <input type="email" class="form-control" id="correo" name="correo" required placeholder="ejemplo@correo.com" autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInRight">
                    <label for="clave" class="form-label">Contraseña</label>
                    <div class="input-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" class="form-control" id="clave" name="clave" required placeholder="Ingrese su contraseña" autocomplete="off">
                    </div>
                </div>
                <button type="submit" class="btn btn-login animate__animated animate__pulse animate__infinite">
                    <i class="fa fa-sign-in-alt"></i> Ingresar
                </button>
                <div class="text-center mt-4 animate__animated animate__fadeInUp">
                    <a href="{{ url('/recuperar-clave') }}">¿Olvidaste tu contraseña?</a>
                </div>
                <div class="text-center mt-4 animate__animated animate__fadeInUp">
                    <a href="{{ url('/registrarse') }}">¿No tienes cuenta? Regístrate aquí</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection