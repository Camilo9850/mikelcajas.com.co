<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use App\Entidades\Sucursal;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class ControladorWebRecuperarClave extends Controller
{
    public function index()
    {
        $titulo = 'Recuperar Clave';
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();

        return view('web.recuperarclave', compact('titulo', 'aSucursales'));
    }

    public function nuevo()
    {
        $titulo = 'Recuperar Clave';

        return view('web.recuperarclave', compact('titulo'));
    }

    public function recuperar(Request $request)
    {
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();

        $titulo = 'Recupero de clave';
        $correo = $request->input('txtMail');
        $clave = rand(1000, 9999);

        $cliente = new Cliente;
        $cliente->obtenerPorCorreo($correo);
        // Mensaje de depuración para ver el correo recibido y el encontrado

        $debug = "<b>Correo recibido:</b> $correo<br><b>Correo en BD:</b> $cliente->correo <br><b>nueva Clave:</b>$clave ";

        if (! empty($cliente->correo)) {
            $cliente->clave = password_hash($clave, PASSWORD_DEFAULT);
            $cliente->guardar();
            // Envía mail con las instrucciones
            $data = 'Instrucciones';
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->SMTPDebug = 0;
                $mail->isSMTP();
                $mail->Host = env('MAIL_HOST');
                $mail->SMTPAuth = true;
                $mail->Username = env('MAIL_USERNAME');
                $mail->Password = env('MAIL_PASSWORD');
                $mail->SMTPSecure = env('MAIL_ENCRYPTION');
                $mail->Port = env('MAIL_PORT');

                // Recipients
                $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                $mail->addAddress($correo);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Recupero de clave';
                $mail->Body = 'Hemos recibido tu solicitud de recuperación de clave. Tu nueva clave ha sido generada y enviada. Por favor, cámbiala después de iniciar sesión.';

                // --- Formato extra igual a la imagen ---
                // Si quieres el formato exacto de la imagen, puedes usar:
                // $mail->Body = "Los datos de acceso son:\nUsuario: $cliente->correo\nClave: $clave\n";

                // $mail->send();
                $mensaje = "La nueva clave es $clave, y te la hemos enviado al correo.<br>$debug";

                // Actualizar en el $cliente la nueva clave ya encriptada (Chris)
                return view('web.recuperarclave', compact('titulo', 'mensaje', 'aSucursales'));
            } catch (Exception $e) {
                $mensaje = 'Hubo un error al enviar el correo: '.$e->getMessage()."<br>$debug";

                return view('web.recuperarclave', compact('titulo', 'mensaje', 'aSucursales'));
            }
        } else {
            $mensaje = "El email ingresado no existe.<br>$debug";

            return view('web.recuperarclave', compact('titulo', 'mensaje', 'aSucursales'));
        }
    }

    public function guardar(Request $request)
    {
        // Lógica para guardar la solicitud de recuperación de clave
        // ...
    }

    public function cargarGrilla()
    {
        // Lógica para cargar la grilla de solicitudes de recuperación de clave
        // ...
    }

    public function eliminar($id)
    {
        // Lógica para eliminar una solicitud de recuperación de clave
        // ...
    }

    public function editar($id)
    {
        $titulo = 'Editar Solicitud de Recuperación';

        // Lógica para obtener los datos de la solicitud por ID
        // ...
        return view('web.recuperar-clave', compact('titulo'));
    }
}
