@extends('web.plantilla')

@section('contenido')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
    body { background: #f5f7fa; }
    .register-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .register-form {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(239,68,68,0.10);
        max-width: 400px;
        width: 100%;
        margin: 0 auto;
        padding: 40px 32px 32px 32px;
        position: relative;
        border-top: 6px solid #ef4444;
    }
    .register-title {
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
    .btn-register {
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
    .btn-register:hover {
        background: #b91c1c;
        color: #fff;
    }
    .register-form .fa-user, .register-form .fa-user-tie, .register-form .fa-phone, .register-form .fa-envelope, .register-form .fa-lock, .register-form .fa-location-dot {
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

<section class="register-section">
    <div class="container">
        <div class="register-form">
            <h1 class="register-title">Registro Empresarial</h1>
            <form action="/registrarse" method="POST" id="formRegistro">
                @csrf
                <div class="form-group mb-4 animate__animated animate__fadeInDown">
                    <label for="name" class="form-label">Nombre</label>
                    <div class="input-icon">
                        <i class="fa fa-user"></i>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Ingresa tu nombre" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInLeft">
                    <label for="apellido" class="form-label">Apellido</label>
                    <div class="input-icon">
                        <i class="fa fa-user-tie"></i>
                        <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Ingresa tu apellido" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInRight">
                    <label for="documento" class="form-label">Documento</label>
                    <div class="input-icon">
                        <i class="fa fa-id-card"></i>
                        <input type="text" class="form-control" id="documento" name="documento" placeholder="Número de documento" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInLeft">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <div class="input-icon">
                        <i class="fa fa-phone"></i>
                        <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Ingresa tu teléfono" autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInRight">
                    <label for="correo" class="form-label">Correo Electrónico</label>
                    <div class="input-icon">
                        <i class="fa fa-envelope"></i>
                        <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@empresa.com" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInLeft">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Mínimo 8 caracteres" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group animate__animated animate__fadeInRight">
                    <label for="direccion" class="form-label">Dirección</label>
                    <div class="input-icon">
                        <i class="fa fa-location-dot"></i>
                        <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Ingresa tu dirección" autocomplete="off">
                    </div>
                </div>
                <button type="submit" class="btn btn-register animate__animated animate__pulse animate__infinite">
                    <i class="fa fa-user-plus"></i> Crear Cuenta
                </button>
                <div class="text-center mt-4 animate__animated animate__fadeInUp">
                    <p>¿Ya tienes cuenta? <a href="/login">Inicia sesión aquí</a></p>
                </div>
            </form>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
            <script>
            // Animación de entrada para el formulario
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelector('.register-form').classList.add('animate__animated', 'animate__fadeIn');
            });
            // Animación de botón al pasar el mouse
            document.querySelector('.btn-register').addEventListener('mouseenter', function() {
                this.classList.add('animate__heartBeat');
            });
            document.querySelector('.btn-register').addEventListener('mouseleave', function() {
                this.classList.remove('animate__heartBeat');
            });
            </script>
        </div>
    </div>
</section>
@endsection