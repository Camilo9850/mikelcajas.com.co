<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
class Cliente extends Model
{
    use Notifiable;
    protected $table = 'clientes';

    public $timestamps = false;

    protected $fillable = [
        'idcliente', 'idsucursal', 'nombre', 'apellido', 'telefono', 'correo', 'clave', 'direccion', 'fecha_registro', 'estado', 'activo',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idcliente = $request->input('id') != '0' ? $request->input('id') : $this->idcliente;
    // Si no hay sucursal seleccionada, asignar null
    $idsucursal = $request->input('idsucursal');
    $this->idsucursal = (empty($idsucursal) || $idsucursal == 0) ? null : (int)$idsucursal;
        $this->nombre = $request->input('nombre');
        $this->apellido = $request->input('apellido');
        $this->telefono = $request->input('telefono');
        $this->correo = $request->input('correo');
        $this->clave = $request->input('clave');
        $this->direccion = $request->input('direccion');
        /* $this->fecha_nacimiento = $request->input('fecha_nacimiento'); */
        $this->estado = $request->input('estado');
        $activo = $request->input('activo');
        $this->activo = ($activo === '1' || $activo === 1) ? 1 : 0;
    $this->documento = $request->input('documento');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'A.idcliente',
            1 => 'A.nombre',
            2 => 'A.apellido',
            3 => 'A.correo',
            4 => 'A.telefono',
            5 => 'A.estado',
            6 => 'A.fecha_registro',
        ];
        $sql = "SELECT 
                A.idcliente,
                A.idsucursal,
                A.nombre,
                A.apellido,
                A.telefono,
                A.correo,
                A.clave,
                A.direccion,
                A.estado,
                DATE_FORMAT(A.fecha_registro, '%Y-%m-%d %H:%i:%s') as fecha_registro,
                A.activo
                FROM clientes A
                WHERE 1=1";

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.apellido LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.correo LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.telefono LIKE '%".$request['search']['value']."%' )";
        }

        // Ordenamiento por defecto si no se especifica
        $orderColumn = isset($request['order'][0]['column']) ? $columns[$request['order'][0]['column']] : 'A.idcliente';
        $orderDir = isset($request['order'][0]['dir']) ? $request['order'][0]['dir'] : 'DESC';
        $sql .= ' ORDER BY '.$orderColumn.' '.$orderDir;

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT 
                A.idcliente,
                A.nombre,
                A.apellido,
                A.telefono,
                A.correo,
                A.clave,
                A.direccion,
                /* A.fecha_nacimiento, */
                A.fecha_registro,
                A.estado,
                A.activo,
                A.idsucursal,
                S.nombre as sucursal_nombre
                FROM clientes A
                INNER JOIN sucursales S ON A.idsucursal = S.idsucursal
                ORDER BY A.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idcliente)
    {
        $sql = 'SELECT
                    idcliente,
                    idsucursal,
                    nombre,
                    apellido,
                    telefono,
                    correo,
                    clave,
                    direccion,
                    estado,
                    fecha_registro,
                    activo
                    FROM clientes
                    WHERE idcliente = ?';
        $lstRetorno = DB::select($sql, [$idcliente]);

        if (count($lstRetorno) > 0) {
            $this->idcliente = $lstRetorno[0]->idcliente;
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->apellido = $lstRetorno[0]->apellido;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->correo = $lstRetorno[0]->correo;
            $this->clave = $lstRetorno[0]->clave;
            $this->direccion = $lstRetorno[0]->direccion;
            $this->estado = $lstRetorno[0]->estado;
            $this->fecha_registro = $lstRetorno[0]->fecha_registro;
            $this->activo = $lstRetorno[0]->activo;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorCorreo($correo)
    {
        $correo = trim(strtolower($correo));
        $sql = 'SELECT
                    A.idcliente,
                    A.nombre,
                    A.apellido,
                    A.telefono,
                    A.correo,
                    A.clave,
                    A.direccion,
                    /* A.fecha_nacimiento, */
                    A.fecha_registro,
                    A.estado,
                    A.activo
                    FROM clientes A 
                    WHERE LOWER(TRIM(A.correo)) = ?';
        $lstRetorno = DB::select($sql, [$correo]);

        // Log para depuración
        error_log('Login buscar correo: '.$correo);
        error_log('Login resultado: '.json_encode($lstRetorno));

        if (count($lstRetorno) > 0) {
            $this->idcliente = $lstRetorno[0]->idcliente;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->apellido = $lstRetorno[0]->apellido;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->correo = $lstRetorno[0]->correo;
            $this->clave = $lstRetorno[0]->clave;
            $this->direccion = $lstRetorno[0]->direccion;
            /* $this->fecha_nacimiento = $lstRetorno[0]->fecha_nacimiento; */
            $this->fecha_registro = $lstRetorno[0]->fecha_registro;
            $this->estado = $lstRetorno[0]->estado;
            $this->activo = $lstRetorno[0]->activo;
            error_log('Login usuario encontrado: '.$this->correo.' activo: '.$this->activo);

            return $lstRetorno[0];
        }
        error_log('Login usuario no encontrado');

        return null;
    }

    public function verificarExistenciacorreo($correo)
    {
        $sql = 'SELECT 
            count(A.idcliente) as cantidad
            FROM clientes A 
            WHERE A.correo = ?';

        $lstRetorno = DB::select($sql, [$correo]);

        return $lstRetorno[0]->cantidad > 0;
    }
    public function insertar()
    {
    $sql = 'INSERT INTO clientes (
        idsucursal,
        nombre,
        apellido,
        telefono,
        correo,
        clave,
        direccion,
        estado,
        activo,
        documento,
        fecha_registro
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());';
    $claveEncriptada = password_hash($this->clave, PASSWORD_DEFAULT);
    $result = DB::insert($sql, [
        ($this->idsucursal === 0 ? null : $this->idsucursal),
        $this->nombre,
        isset($this->apellido) ? $this->apellido : '',
        isset($this->telefono) ? $this->telefono : '',
        $this->correo,
        $claveEncriptada,
        isset($this->direccion) ? $this->direccion : '',
        isset($this->estado) ? $this->estado : 'activo',
        isset($this->activo) ? $this->activo : 1,
        $this->documento,
    ]);

        return $this->idcliente = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = 'UPDATE clientes SET
            idsucursal=?,
            nombre=?,
            apellido=?,
            telefono=?,
            correo=?,
            clave=?,
            direccion=?,
            /* fecha_nacimiento=?, */
            estado=?,
            activo=?
            WHERE idcliente=?';
        // Encriptar la clave si se está actualizando
        $claveEncriptada = password_hash($this->clave, PASSWORD_DEFAULT);
        $affected = DB::update($sql, [
            $this->idsucursal,
            $this->nombre,
            $this->apellido,
            $this->telefono,
            $this->correo,
            $claveEncriptada,
            $this->direccion,
            /* $this->fecha_nacimiento, */
            $this->estado,
            $this->activo,
            $this->idcliente,
        ]);

        return $affected;
    }

    public function eliminar($id)
    {
        // Eliminar pedidos asociados primero
        $sqlDeletePedidos = 'DELETE FROM pedidos WHERE idcliente = ?';
        DB::delete($sqlDeletePedidos, [$id]);
        // Ahora eliminar el cliente
        $sql = 'DELETE FROM clientes WHERE idcliente = ?';
        $affected = DB::delete($sql, [$id]);

        return $affected;
    }

    // Alias del método guardar para compatibilidad
    public function actualizar()
    {
        return $this->guardar();
    }

    // Método para crear un usuario con contraseña encriptada y idsucursal
    public static function crearUsuarioSimple($idsucursal, $nombre, $apellido, $telefono, $correo, $clave, $direccion = '', $estado = 'activo', $activo = 1)
    {
        $sql = 'INSERT INTO clientes (idsucursal, nombre, apellido, telefono, correo, clave, direccion, estado, activo, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());';
        $claveEncriptada = password_hash($clave, PASSWORD_DEFAULT);
        DB::insert($sql, [
            ($idsucursal === 0 || empty($idsucursal)) ? null : $idsucursal,
            $nombre,
            $apellido,
            $telefono,
            $correo,
            $claveEncriptada,
            $direccion,
            $estado,
            $activo,
        ]);
    }
}
