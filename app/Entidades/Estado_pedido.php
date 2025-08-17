<?php

namespace App\Entidades;

use DB;
use Illuminate\Database\Eloquent\Model;

class Estado_pedido extends Model
{
    protected $table = 'estado_pedidos';

    public $timestamps = false;

    protected $fillable = [
        'idestado_pedido', 'nombre', 'activo',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idestado_pedido = $request->input('id') != '0' ? $request->input('id') : $this->idestado_pedido;
        $this->nombre = $request->input('txtNombre');
        $this->activo = $request->input('lstActivo');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'A.nombre',
            1 => 'A.activo',
        ];
        $sql = 'SELECT 
                A.idestado_pedido,
                A.nombre,
                A.activo
                FROM estado_pedidos A
                WHERE 1=1';

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' )";
        }
        $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].'   '.$request['order'][0]['dir'];

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = "SELECT 
                A.idestado_pedido,
                A.nombre,
                A.activo
                FROM estado_pedidos A
                WHERE A.activo = '1' ";

        $sql .= ' ORDER BY A.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idestado_pedido)
    {
        $sql = "SELECT
                    idestado_pedido,
                    nombre,
                    activo
                    FROM estado_pedidos
                    WHERE idestado_pedido = '$idestado_pedido'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idestado_pedido = $lstRetorno[0]->idestado_pedido;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->activo = $lstRetorno[0]->activo;

            return $lstRetorno[0];
        }

        return null;
    }

    public function verificarExistenciaNombre($nombre)
    {
        $sql = "SELECT 
            count(A.idestado_pedido) as cantidad
            FROM estado_pedidos A 
            WHERE A.nombre = '$nombre'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function insertar()
    {
        $sql = 'INSERT INTO estado_pedidos (
                nombre,
                activo
                ) VALUES (?, ?);';
        $result = DB::insert($sql, [
            $this->nombre,
            $this->activo,
        ]);

        return $this->idestado_pedido = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = "UPDATE estado_pedidos SET
            nombre='$this->nombre',
            activo='$this->activo'
            WHERE idestado_pedido= ?";
        $affected = DB::update($sql, [$this->idestado_pedido]);
    }
}
