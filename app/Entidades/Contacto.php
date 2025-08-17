<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contacto';

    public $timestamps = false;

    protected $fillable = [
        'id', 'nombre', 'email', 'telefono', 'mensaje', 'fecha',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->id = $request->input('id') != '0' ? $request->input('id') : $this->id;
        $this->nombre = $request->input('nombre');
        $this->email = $request->input('email');
        $indicativo = $request->input('indicativo') ?? '';
        $telefono = $request->input('telefono') ?? '';
        $this->telefono = trim($indicativo.$telefono);
        $this->mensaje = $request->input('mensaje');
        $this->fecha = date('Y-m-d H:i:s');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'C.nombre',
            1 => 'C.email',
            2 => 'C.telefono',
            3 => 'C.mensaje',
            4 => 'C.fecha',
        ];
        $sql = 'SELECT 
                C.id,
                C.nombre,
                C.email,
                C.telefono,
                C.mensaje,
                C.fecha
                FROM contacto C
                WHERE 1=1';

        // Filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( C.nombre LIKE '%".$request['search']['value']."%' OR C.email LIKE '%".$request['search']['value']."%' )";
        }
        $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].'   '.$request['order'][0]['dir'];

        $lstRetorno = \DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT 
                C.id,
                C.nombre,
                C.email,
                C.telefono,
                C.mensaje,
                C.fecha
                FROM contacto C
                ORDER BY C.fecha DESC';
        $lstRetorno = \DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($id)
    {
        $sql = 'SELECT
                    id,
                    nombre,
                    email,
                    telefono,
                    mensaje,
                    fecha
                    FROM contacto
                    WHERE id = ?';
        $lstRetorno = \DB::select($sql, [$id]);

        if (count($lstRetorno) > 0) {
            $this->id = $lstRetorno[0]->id;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->email = $lstRetorno[0]->email;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->mensaje = $lstRetorno[0]->mensaje;
            $this->fecha = $lstRetorno[0]->fecha;

            return $lstRetorno[0];
        }

        return null;
    }

    public function verificarExistenciaEmail($email)
    {
        $sql = 'SELECT 
            count(C.id) as cantidad
            FROM contacto C 
            WHERE C.email = ?';

        $lstRetorno = \DB::select($sql, [$email]);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function insertar()
    {
        $sql = 'INSERT INTO contacto (
                nombre,
                email,
                telefono,
                mensaje,
                fecha
                ) VALUES (?, ?, ?, ?, ?);';
        $result = \DB::insert($sql, [
            $this->nombre,
            $this->email,
            $this->telefono,
            $this->mensaje,
            $this->fecha,
        ]);

        return $this->id = \DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = 'UPDATE contacto SET
            nombre=?,
            email=?,
            telefono=?,
            mensaje=?,
            fecha=?
            WHERE id=?';
        $affected = \DB::update($sql, [
            $this->nombre,
            $this->email,
            $this->telefono,
            $this->mensaje,
            $this->fecha,
            $this->id,
        ]);
    }
}
