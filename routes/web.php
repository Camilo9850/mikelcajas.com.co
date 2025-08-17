



<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ControladorPagoWompi;
use App\Http\Controllers\ControladorPython;
use App\Http\Controllers\ControladorWebImagenProducto;
use App\Http\Controllers\ControladorWebProducto;
use App\Http\Controllers\OpenAIController;
use App\Http\Controllers\ChatBotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControladorWebTienda;
use App\Http\Controllers\ControladorPedido;

Route::view('/chat', 'web.chat');
Route::post('/chatgpt', [OpenAIController::class, 'chat']);

// Ruta para el chatbot automatizado
Route::post('/chatbot', [ChatBotController::class, 'respond']);

Route::get('/verificar-python', [ControladorPython::class, 'verificarPython']);
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// use Carbon\Carbon;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

/* Route::get('/time' , function(){$date =new Carbon;echo $date ; } ); */

/* --------------------------------------------- */
/* WEB ECOMERCE */
/* --------------------------------------------- */

// Todas las rutas van directamente, sin Route::group
Route::get('/admin/contacto/listar', 'ControladorWebContacto@listar');
Route::get('/salir', 'ControladorWebLogin@salir');

Route::get('/', 'ControladorWebHome@index');
Route::get('/Tienda', 'ControladorWebTienda@index')->name('Tienda');
Route::post('/Tienda', 'ControladorWebCarrito@insertar');
Route::post('/tienda/insertar', 'ControladorWebTienda@insertar')->name('tienda.insertar');
Route::get('/nosotros', 'ControladorWebNosotros@index');
Route::get('/contacto', 'ControladorWebContacto@index');
Route::post('/contacto', 'ControladorWebContacto@enviar');
Route::get('/postulacion-gracias', 'ControladorWebPostulacionGracias@index');
Route::get('/carrito', 'ControladorWebCarrito@index')->name('carrito');
Route::get('/mi-cuenta', 'ControladorWebMicuenta@index');
Route::get('/cambiar-clave', 'ControladorWebCambiarClave@index');
Route::get('/contacto-gracias', 'ControladorWebContactoGracias@index');
Route::get('/login', 'ControladorWebLogin@index');

// Imagen ampliada de producto
Route::get('/producto/imagen/{id}', [ControladorWebImagenProducto::class, 'ver']);
// Ver producto (detalle)
Route::get('/producto/ver/{id}', [App\Http\Controllers\ControladorWebProducto::class, 'ver'])->name('producto.ver');
Route::post('/login', 'ControladorWebLogin@ingresar');
Route::get('/registrarse', 'ControladorWebRegistrarse@index');
Route::get('/recuperar-clave', 'ControladorWebRecuperarClave@index');

/* --------------------------------------------- */
/* CONTROLADOR WEB TIENDA
ControladorWebMicuenta                 */
/* --------------------------------------------- */
Route::get('/tienda/nuevo', 'ControladorWebTienda@nuevo');
Route::post('/tienda/nuevo', 'ControladorWebTienda@guardar');
Route::get('/tienda/cargarGrilla', 'ControladorWebTienda@cargarGrilla')->name('webtienda.cargarGrilla');
Route::get('/tienda/eliminar', 'ControladorWebTienda@eliminar');
Route::get('/tienda/nuevo/{id}', 'ControladorWebTienda@editar');
Route::post('/tienda/nuevo/{id}', 'ControladorWebTienda@guardar');
/* --------------------------------------------- */
/* CONTROLADOR WEB CARRITO */
/* --------------------------------------------- */
Route::post('/carrito/actualizar-ajax', 'ControladorWebCarrito@actualizarAjax');

Route::post('/carrito/procesar', 'ControladorWebCarrito@procesar')->name('carrito.procesar');
Route::post('/carrito/nuevo/{id}', 'ControladorWebCarrito@guardar');
Route::get('/carrito/cargarGrilla', 'ControladorWebCarrito@cargarGrilla')->name('webcarrito.cargarGrilla');
Route::post('/carrito/eliminar', 'ControladorWebCarrito@eliminar')->name('carrito.eliminar');
// Rutas para sumar y restar cantidad en el carrito
Route::post('/carrito/sumar', 'ControladorWebCarrito@sumarCantidad')->name('carrito.sumarCantidad');
Route::post('/carrito/restar', 'ControladorWebCarrito@restarCantidad')->name('carrito.restarCantidad');
Route::post('/carrito/agregar-multiple', [App\Http\Controllers\CarritoController::class, 'agregarMultiple'])->name('carrito.agregarMultiple');
// Ruta para descargar comprobante de pago en PDF desde el carrito
Route::get('/carrito/pdf', 'ControladorWebCarrito@descargarPDF')->name('carrito.pdf');
/* --------------------------------------------- */
/* CONTROLADOR MI CUENTA */
/* --------------------------------------------- */
Route::get('/mi-cuenta/nuevo', 'ControladorWebMiCuenta@nuevo');
Route::post('/mi-cuenta/nuevo', 'ControladorWebMiCuenta@guardar');
Route::get('/mi-cuenta/cargarGrilla', 'ControladorWebMiCuenta@cargarGrilla')->name('webmicuenta.cargarGrilla');
// Página para mostrar comprobante de pago
Route::get('/comprobante', 'ControladorWebCarrito@verComprobante')->name('comprobante.ver');
Route::get('/comprobante/pdf', 'ControladorWebCarrito@verComprobantePDF')->name('comprobante.pdf.ver');
Route::get('/mi-cuenta/eliminar', 'ControladorWebMiCuenta@eliminar');
Route::get('/mi-cuenta/nuevo/{id}', 'ControladorWebMiCuenta@editar');
Route::post('/mi-cuenta/nuevo/{id}', 'ControladorWebMiCuenta@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB NOSOTROS */
/* --------------------------------------------- */
Route::get('/nosotros/nuevo', 'ControladorWebNosotros@nuevo');
Route::post('/nosotros/nuevo', 'ControladorWebNosotros@guardar');
Route::get('/nosotros/cargarGrilla', 'ControladorWebNosotros@cargarGrilla')->name('webnosotros.cargarGrilla');
Route::get('/nosotros/eliminar', 'ControladorWebNosotros@eliminar');
Route::get('/nosotros/nuevo/{id}', 'ControladorWebNosotros@editar');
Route::post('/nosotros/nuevo/{id}', 'ControladorWebNosotros@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB CONTACTO */
/* --------------------------------------------- */
Route::get('/contacto/nuevo', 'ControladorWebContacto@nuevo');
Route::post('/contacto/nuevo', 'ControladorWebContacto@guardar');
Route::get('/contacto/cargarGrilla', 'ControladorWebContacto@cargarGrilla')->name('webcontacto.cargarGrilla');
Route::get('/contacto/eliminar', 'ControladorWebContacto@eliminar');
Route::get('/contacto/nuevo/{id}', 'ControladorWebContacto@editar');
Route::post('/contacto/nuevo/{id}', 'ControladorWebContacto@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB POSTULACION GRACIAS */
/* --------------------------------------------- */
Route::get('/postulacion-gracias/nuevo', 'ControladorWebPostulacionGracias@nuevo');
Route::post('/postulacion-gracias/nuevo', 'ControladorWebPostulacionGracias@guardar');
Route::get('/postulacion-gracias/cargarGrilla', 'ControladorWebPostulacionGracias@cargarGrilla')->name('webpostulaciongracias.cargarGrilla');
Route::get('/postulacion-gracias/eliminar', 'ControladorWebPostulacionGracias@eliminar');
Route::get('/postulacion-gracias/nuevo/{id}', 'ControladorWebPostulacionGracias@editar');
Route::post('/postulacion-gracias/nuevo/{id}', 'ControladorWebPostulacionGracias@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB MI CUENTA */
/* --------------------------------------------- */
Route::get('/mi-cuenta/nuevo', 'ControladorWebMicuenta@nuevo');
Route::post('/mi-cuenta/nuevo', 'ControladorWebMicuenta@guardar');
Route::get('/mi-cuenta/cargarGrilla', 'ControladorWebMicuenta@cargarGrilla')->name('webmicuenta.cargarGrilla');
Route::get('/mi-cuenta/eliminar', 'ControladorWebMicuenta@eliminar');
Route::get('/mi-cuenta/nuevo/{id}', 'ControladorWebMicuenta@editar');
Route::post('/mi-cuenta/nuevo/{id}', 'ControladorWebMicuenta@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB CAMBIAR CLAVE */
/* --------------------------------------------- */
Route::get('/cambiar-clave/nuevo', 'ControladorWebCambiarClave@nuevo');
Route::post('/cambiar-clave/nuevo', 'ControladorWebCambiarClave@guardar');
Route::get('/cambiar-clave/cargarGrilla', 'ControladorWebCambiarClave@cargarGrilla')->name('webcambiarclave.cargarGrilla');
Route::get('/cambiar-clave/eliminar', 'ControladorWebCambiarClave@eliminar');
Route::get('/cambiar-clave/nuevo/{id}', 'ControladorWebCambiarClave@editar');
Route::post('/cambiar-clave/nuevo/{id}', 'ControladorWebCambiarClave@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB CONTACTO GRACIAS */
/* --------------------------------------------- */
Route::get('/contacto-gracias/nuevo', 'ControladorWebContactoGracias@nuevo');
Route::post('/contacto-gracias/nuevo', 'ControladorWebContactoGracias@guardar');
Route::get('/contacto-gracias/cargarGrilla', 'ControladorWebContactoGracias@cargarGrilla')->name('webcontactogracias.cargarGrilla');
Route::get('/contacto-gracias/eliminar', 'ControladorWebContactoGracias@eliminar');
Route::get('/contacto-gracias/nuevo/{id}', 'ControladorWebContactoGracias@editar');
Route::post('/contacto-gracias/nuevo/{id}', 'ControladorWebContactoGracias@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB LOGIN */
/* --------------------------------------------- */
Route::get('/login/nuevo', 'ControladorWebLogin@nuevo');
Route::post('/login/nuevo', 'ControladorWebLogin@guardar');
Route::get('/login/cargarGrilla', 'ControladorWebLogin@cargarGrilla')->name('weblogin.cargarGrilla');
Route::get('/login/eliminar', 'ControladorWebLogin@eliminar');
Route::get('/login/nuevo/{id}', 'ControladorWebLogin@editar');
Route::post('/login/nuevo/{id}', 'ControladorWebLogin@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB REGISTRARSE */
/* --------------------------------------------- */
Route::get('/registrarse/nuevo', 'ControladorWebRegistrarse@nuevo');
Route::post('/registrarse/nuevo', 'ControladorWebRegistrarse@guardar');
Route::post('/registrarse', 'ControladorWebRegistrarse@registrarse')->name('register');
Route::get('/registrarse/cargarGrilla', 'ControladorWebRegistrarse@cargarGrilla')->name('webregistrarse.cargarGrilla');
Route::get('/registrarse/eliminar', 'ControladorWebRegistrarse@eliminar');
Route::get('/registrarse/nuevo/{id}', 'ControladorWebRegistrarse@editar');
Route::post('/registrarse/nuevo/{id}', 'ControladorWebRegistrarse@guardar');

/* --------------------------------------------- */
/* CONTROLADOR WEB RECUPERAR CLAVE */
/* --------------------------------------------- */
Route::post('/recuperar-clave', 'ControladorWebRecuperarClave@recuperar')->name('recuperar.clave');
Route::get('/recuperar-clave/nuevo', 'ControladorWebRecuperarClave@nuevo');
Route::post('/recuperar-clave/nuevo', 'ControladorWebRecuperarClave@guardar');
Route::get('/recuperar-clave/cargarGrilla', 'ControladorWebRecuperarClave@cargarGrilla')->name('webrecuperarclave.cargarGrilla');
Route::get('/recuperar-clave/eliminar', 'ControladorWebRecuperarClave@eliminar');
Route::get('/recuperar-clave/nuevo/{id}', 'ControladorWebRecuperarClave@editar');
Route::post('/recuperar-clave/nuevo/{id}', 'ControladorWebRecuperarClave@guardar');

/* --------------------------------------------- */
/* CONTROLADOR LOGIN */
/* --------------------------------------------- */
Route::get('/admin', 'ControladorHome@index');
Route::post('/admin/patente/nuevo', 'ControladorPatente@guardar');
Route::get('/admin/login', 'ControladorLogin@index');
Route::get('/admin/logout', 'ControladorLogin@logout');
Route::post('/admin/logout', 'ControladorLogin@entrar');
Route::post('/admin/login', 'ControladorLogin@entrar');

/* --------------------------------------------- */
/* CONTROLADOR RECUPERO CLAVE */
/* --------------------------------------------- */
Route::get('/admin/recupero-clave', 'ControladorRecuperoClave@index');
Route::post('/admin/recupero-clave', 'ControladorRecuperoClave@recuperar');

/* --------------------------------------------- */
/* CONTROLADOR PERMISO */
/* --------------------------------------------- */
Route::get('/admin/usuarios/cargarGrillaFamiliaDisponibles', 'ControladorPermiso@cargarGrillaFamiliaDisponibles')->name('usuarios.cargarGrillaFamiliaDisponibles');
Route::get('/admin/usuarios/cargarGrillaFamiliasDelUsuario', 'ControladorPermiso@cargarGrillaFamiliasDelUsuario')->name('usuarios.cargarGrillaFamiliasDelUsuario');
Route::get('/admin/permisos', 'ControladorPermiso@index');
Route::get('/admin/permisos/cargarGrilla', 'ControladorPermiso@cargarGrilla')->name('permiso.cargarGrilla');
Route::get('/admin/permiso/nuevo', 'ControladorPermiso@nuevo');
Route::get('/admin/permiso/cargarGrillaPatentesPorFamilia', 'ControladorPermiso@cargarGrillaPatentesPorFamilia')->name('permiso.cargarGrillaPatentesPorFamilia');
Route::get('/admin/permiso/cargarGrillaPatentesDisponibles', 'ControladorPermiso@cargarGrillaPatentesDisponibles')->name('permiso.cargarGrillaPatentesDisponibles');
Route::get('/admin/permiso/{idpermiso}', 'ControladorPermiso@editar');
Route::post('/admin/permiso/{idpermiso}', 'ControladorPermiso@guardar');

/* --------------------------------------------- */
/* CONTROLADOR GRUPO */
/* --------------------------------------------- */
Route::get('/admin/grupos', 'ControladorGrupo@index');
Route::get('/admin/usuarios/cargarGrillaGruposDelUsuario', 'ControladorGrupo@cargarGrillaGruposDelUsuario')->name('usuarios.cargarGrillaGruposDelUsuario'); // otra cosa
Route::get('/admin/usuarios/cargarGrillaGruposDisponibles', 'ControladorGrupo@cargarGrillaGruposDisponibles')->name('usuarios.cargarGrillaGruposDisponibles'); // otra cosa
Route::get('/admin/grupos/cargarGrilla', 'ControladorGrupo@cargarGrilla')->name('grupo.cargarGrilla');
Route::get('/admin/grupo/nuevo', 'ControladorGrupo@nuevo');
Route::get('/admin/grupo/setearGrupo', 'ControladorGrupo@setearGrupo');
Route::post('/admin/grupo/nuevo', 'ControladorGrupo@guardar');
Route::get('/admin/grupo/{idgrupo}', 'ControladorGrupo@editar');
Route::post('/admin/grupo/{idgrupo}', 'ControladorGrupo@guardar');

/* --------------------------------------------- */
/* CONTROLADOR USUARIO */
/* --------------------------------------------- */
Route::get('/admin/usuarios', 'ControladorUsuario@index');
Route::get('/admin/usuarios/nuevo', 'ControladorUsuario@nuevo');
Route::post('/admin/usuarios/nuevo', 'ControladorUsuario@guardar');
Route::post('/admin/usuarios/{usuario}', 'ControladorUsuario@guardar');
Route::get('/admin/usuarios/cargarGrilla', 'ControladorUsuario@cargarGrilla')->name('usuarios.cargarGrilla');
Route::get('/admin/usuarios/buscarUsuario', 'ControladorUsuario@buscarUsuario');
Route::get('/admin/usuarios/{usuario}', 'ControladorUsuario@editar');

/* --------------------------------------------- */
/* CONTROLADOR MENU */
/* --------------------------------------------- */
Route::get('/admin/sistema/menu', 'ControladorMenu@index');
Route::get('/admin/sistema/menu/nuevo', 'ControladorMenu@nuevo');
Route::post('/admin/sistema/menu/nuevo', 'ControladorMenu@guardar');
Route::get('/admin/sistema/menu/cargarGrilla', 'ControladorMenu@cargarGrilla')->name('menu.cargarGrilla');
Route::get('/admin/sistema/menu/eliminar', 'ControladorMenu@eliminar');
Route::get('/admin/sistema/menu/{id}', 'ControladorMenu@editar');
Route::post('/admin/sistema/menu/{id}', 'ControladorMenu@guardar');
// ...fin de rutas principales

/* --------------------------------------------- */
/* CONTROLADOR PATENTES */
/* --------------------------------------------- */
Route::get('/admin/patentes', 'ControladorPatente@index');
Route::get('/admin/patente/nuevo', 'ControladorPatente@nuevo');
Route::post('/admin/patente/nuevo', 'ControladorPatente@guardar');
Route::get('/admin/patente/cargarGrilla', 'ControladorPatente@cargarGrilla')->name('patente.cargarGrilla');
Route::get('/admin/patente/eliminar', 'ControladorPatente@eliminar');
Route::get('/admin/patente/nuevo/{id}', 'ControladorPatente@editar');
Route::post('/admin/patente/nuevo/{id}', 'ControladorPatente@guardar');

/* --------------------------------------------- */
/* CONTROLADOR CLIENTE */
/* --------------------------------------------- */
Route::get('/admin/clientes', 'ControladorCliente@index');
Route::get('/admin/cliente/nuevo', 'ControladorCliente@nuevo');
Route::post('/admin/cliente/nuevo', 'ControladorCliente@guardar');
Route::get('/admin/cliente/cargarGrilla', 'ControladorCliente@cargarGrilla')->name('cliente.cargarGrilla');
Route::get('/admin/cliente/eliminar', 'ControladorCliente@eliminar');
Route::get('/admin/cliente/nuevo/{id}', 'ControladorCliente@editar');
Route::post('/admin/cliente/nuevo/{id}', 'ControladorCliente@guardar');

/* --------------------------------------------- */
/* CONTROLADOR PRODUCTOS */
/* --------------------------------------------- */
Route::get('/admin/productos', 'ControladorProducto@index');
Route::get('/admin/producto/nuevo', 'ControladorProducto@nuevo');
Route::post('/admin/producto/nuevo', 'ControladorProducto@guardar');
Route::get('/admin/producto/cargarGrilla', 'ControladorProducto@cargarGrilla')->name('producto.cargarGrilla');
Route::get('/admin/producto/eliminar', 'ControladorProducto@eliminar');
Route::get('/admin/producto/nuevo/{id}', 'ControladorProducto@editar');
Route::post('/admin/producto/nuevo/{id}', 'ControladorProducto@guardar');
Route::post('/admin/producto/vaciar-cantidad', 'ControladorProducto@vaciarCantidad');


/* --------------------------------------------- */
/* CONTROLADOR POSTULACIONES */
/* --------------------------------------------- */
Route::get('/admin/postulaciones', 'ControladorPostulacion@index');
Route::get('/admin/postulacion/nuevo', 'ControladorPostulacion@nuevo');
Route::post('/admin/postulacion/nuevo', 'ControladorPostulacion@guardar');
Route::get('/admin/postulacion/cargarGrilla', 'ControladorPostulacion@cargarGrilla')->name('postulacion.cargarGrilla');
Route::post('/admin/postulacion/eliminar', 'ControladorPostulacion@eliminar');
Route::get('/admin/postulacion/nuevo/{id}', 'ControladorPostulacion@editar');
Route::post('/admin/postulacion/nuevo/{id}', 'ControladorPostulacion@guardar');

/* --------------------------------------------- */
/* CONTROLADOR SUCURSALES */
/* --------------------------------------------- */
Route::get('/admin/sucursales', 'ControladorSucursal@index');
Route::get('/admin/sucursal/nuevo', 'ControladorSucursal@nuevo');
Route::post('/admin/sucursal/nuevo', 'ControladorSucursal@guardar');
Route::get('/admin/sucursal/cargarGrilla', 'ControladorSucursal@cargarGrilla')->name('sucursal.cargarGrilla');
Route::post('/admin/sucursal/eliminar', 'ControladorSucursal@eliminar');
Route::get('/admin/sucursal/nuevo/{id}', 'ControladorSucursal@editar');
Route::post('/admin/sucursal/nuevo/{id}', 'ControladorSucursal@guardar');

/* --------------------------------------------- */
/* CONTROLADOR CATEGORIAS */
/* --------------------------------------------- */
Route::get('/admin/categoria', 'ControladorCategoria@index');
Route::get('/admin/categoria/nuevo', 'ControladorCategoria@nuevo');
Route::post('/admin/categoria/nuevo', 'ControladorCategoria@guardar');
Route::get('/admin/categoria/cargarGrilla', 'ControladorCategoria@cargarGrilla')->name('categoria.cargarGrilla');
Route::post('/admin/categoria/eliminar', 'ControladorCategoria@eliminar');
Route::get('/admin/categoria/nuevo/{id}', 'ControladorCategoria@editar');
Route::post('/admin/categoria/nuevo/{id}', 'ControladorCategoria@guardar');

// Test endpoint básico
Route::get('/admin/categoria/test', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Endpoint de categorías funcionando',
    ]);
});

// Debug temporal
Route::get('/admin/categoria/debug-grilla', function () {
    try {
        $entidad = new \App\Entidades\Categoria;
        $aParametros = [];
        $lstCategorias = $entidad->obtenerFiltrado($aParametros);

        return response()->json([
            'success' => true,
            'data' => $lstCategorias,
            'count' => count($lstCategorias),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
});
/* --------------------------------------------- */
/* CONTROLADOR PEDIDOS */
/* --------------------------------------------- */



// Listar pedidos
Route::get('/admin/pedidos', [ControladorPedido::class, 'listar'])->name('pedidos.listar');

// Formulario nuevo pedido
Route::get('/admin/pedido/nuevo', [ControladorPedido::class, 'nuevo'])->name('pedidos.nuevo');

// Guardar pedido (nuevo)
Route::post('/admin/pedido/guardar', [ControladorPedido::class, 'guardar'])->name('pedidos.guardar');

// Editar pedido (formulario)
Route::get('/admin/pedido/{id}/editar', [ControladorPedido::class, 'editar'])->name('pedidos.editar');

// Actualizar pedido
Route::post('/admin/pedido/{id}/actualizar', [ControladorPedido::class, 'actualizar'])->name('pedidos.actualizar');

// Eliminar pedido (AJAX)
Route::post('/admin/pedido/eliminar', [ControladorPedido::class, 'eliminar'])->name('pedidos.eliminar');

// Descargar PDF del pedido
Route::get('/admin/pedido/pdf/{id}', [ControladorPedido::class, 'descargarPDF'])->name('pedido.pdf');

// Cargar grilla de pedidos (AJAX)
Route::post('/admin/pedidos/cargarGrilla', [ControladorPedido::class, 'cargarGrilla'])->name('pedidos.cargarGrilla');

// Cambiar estado de pedido (AJAX)
Route::post('/admin/pedido/cambiarEstado', [ControladorPedido::class, 'cambiarEstado'])->name('pedidos.cambiarEstado');





Route::view('/chat', 'web.chat');
Route::post('/chatgpt', [OpenAIController::class, 'chat']);
Route::get('/verificar-python', [ControladorPython::class, 'verificarPython']);
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/admin/estado-pedidos/nuevo', 'ControladorEstadoPedido@nuevo');
Route::post('/admin/estado-pedidos/nuevo', 'ControladorEstadoPedido@guardar');
Route::get('/admin/estado-pedidos/cargarGrilla', 'ControladorEstadoPedido@cargarGrilla')->name('estado_pedido.cargarGrilla');
Route::get('/admin/estado-pedidos/eliminar', 'ControladorEstadoPedido@eliminar');
Route::get('/admin/estado-pedidos/{id}', 'ControladorEstadoPedido@editar');
Route::post('/admin/estado-pedidos/{id}', 'ControladorEstadoPedido@guardar');

/* --------------------------------------------- */
/* CONTROLADOR CARRITO */
/* --------------------------------------------- */
Route::get('/admin/carrito', 'ControladorCarrito@index');
Route::post('/carrito/actualizarCantidades', 'ControladorWebCarrito@actualizarCantidades')->name('carrito.actualizarCantidades');
Route::post('/admin/carrito/agregar', 'ControladorCarrito@agregar');
Route::get('/admin/carrito/cargarGrilla', 'ControladorCarrito@cargarGrilla')->name('carrito.cargarGrilla');
Route::get('/admin/carrito/eliminar', 'ControladorCarrito@eliminar');
Route::post('/admin/carrito/actualizar', 'ControladorCarrito@actualizar');
Route::post('/admin/carrito/convertir-pedido', 'ControladorCarrito@convertirAPedido');
Route::get('/admin/carrito/abandonados', 'ControladorCarrito@carritosAbandonados');

/* --------------------------------------------- */
/* CONTROLADOR POSTULACIONES */
/* --------------------------------------------- */
Route::get('/admin/postulaciones', 'ControladorPostulacion@index');
Route::get('/admin/postulaciones/nuevo', 'ControladorPostulacion@nuevo');
Route::post('/admin/postulaciones/nuevo', 'ControladorPostulacion@guardar');
Route::get('/admin/postulaciones/cargarGrilla', 'ControladorPostulacion@cargarGrilla')->name('postulaciones.cargarGrilla');
Route::get('/admin/postulaciones/eliminar', 'ControladorPostulacion@eliminar');
Route::get('/admin/postulaciones/{id}', 'ControladorPostulacion@editar');
Route::post('/admin/postulaciones/{id}', 'ControladorPostulacion@guardar');

/* --------------------------------------------- */
/* CONTROLADOR CONTACTO ADMIN */
/* --------------------------------------------- */
Route::get('/admin/contacto', 'ControladorWebContacto@listar');
Route::get('/admin/contacto/nuevo', 'ControladorWebContacto@nuevo');
Route::post('/admin/contacto/nuevo', 'ControladorWebContacto@guardar');
Route::get('/admin/contacto/cargarGrilla', 'ControladorWebContacto@cargarGrilla')->name('contacto.cargarGrilla');
Route::post('/admin/contacto/eliminar', 'ControladorWebContacto@eliminar');
Route::get('/admin/contacto/nuevo/{id}', 'ControladorWebContacto@editar');
Route::post('/admin/contacto/nuevo/{id}', 'ControladorWebContacto@guardar');

Route::get('/producto/{id}', [ControladorWebProducto::class, 'obtenerPorId']);

Route::get('/pagos', [App\Http\Controllers\ControladorWebCarrito::class, 'respuestaWompi'])->name('pagos.respuesta');
Route::post('/webhook/wompi', 'ControladorWebhook@index');


Route::get('/tienda', 'ControladorWebTienda@index')->name('tienda');