<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Postulacion extends Model
{
    protected $table = 'postulaciones';

    public $timestamps = false;

    protected $fillable = [
        'idpostulacion', 'nombre', 'apellido', 'whatsapp', 'correo', 'linkCv', 'fecha_postulacion', 'estado',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idpostulacion = $request->input('id') != '0' ? $request->input('id') : $this->idpostulacion;
        $this->nombre = $request->input('txtNombre');
        $this->apellido = $request->input('txtApellido');
        $this->whatsapp = $request->input('txtWhatsapp');
        $this->correo = $request->input('txtCorreo');
        $this->linkCv = $request->input('txtLinkCv');
        $this->fecha_postulacion = $request->input('txtFechaPostulacion');
        $this->estado = $request->input('lstEstado');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'A.nombre',
            1 => 'A.apellido',
            2 => 'A.whatsapp',
            3 => 'A.correo',
            4 => 'A.fecha_postulacion',
            5 => 'A.estado',
        ];
        $sql = 'SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A
                WHERE 1=1';

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.apellido LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.correo LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.whatsapp LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.estado LIKE '%".$request['search']['value']."%' )";
        }
        $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].'   '.$request['order'][0]['dir'];

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A';

        $sql .= ' ORDER BY A.fecha_postulacion DESC';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idpostulacion)
    {
        $sql = "SELECT
                    idpostulacion,
                    nombre,
                    apellido,
                    whatsapp,
                    correo,
                    linkCv,
                    fecha_postulacion,
                    estado
                    FROM postulaciones
                    WHERE idpostulacion = '$idpostulacion'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idpostulacion = $lstRetorno[0]->idpostulacion;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->apellido = $lstRetorno[0]->apellido;
            $this->whatsapp = $lstRetorno[0]->whatsapp;
            $this->correo = $lstRetorno[0]->correo;
            $this->linkCv = $lstRetorno[0]->linkCv;
            $this->fecha_postulacion = $lstRetorno[0]->fecha_postulacion;
            $this->estado = $lstRetorno[0]->estado;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorCorreo($correo)
    {
        $sql = "SELECT
                    A.idpostulacion,
                    A.nombre,
                    A.apellido,
                    A.whatsapp,
                    A.correo,
                    A.linkCv,
                    A.fecha_postulacion,
                    A.estado
                    FROM postulaciones A 
                    WHERE correo = '$correo'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idpostulacion = $lstRetorno[0]->idpostulacion;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->apellido = $lstRetorno[0]->apellido;
            $this->whatsapp = $lstRetorno[0]->whatsapp;
            $this->correo = $lstRetorno[0]->correo;
            $this->linkCv = $lstRetorno[0]->linkCv;
            $this->fecha_postulacion = $lstRetorno[0]->fecha_postulacion;
            $this->estado = $lstRetorno[0]->estado;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorEstado($estado)
    {
        $sql = "SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A
                WHERE A.estado = '$estado'
                ORDER BY A.fecha_postulacion DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorFecha($fechaInicio, $fechaFin)
    {
        $sql = "SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A
                WHERE DATE(A.fecha_postulacion) BETWEEN '$fechaInicio' AND '$fechaFin'
                ORDER BY A.fecha_postulacion DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function verificarExistenciaCorreo($correo)
    {
        $sql = "SELECT 
            count(A.idpostulacion) as cantidad
            FROM postulaciones A 
            WHERE A.correo = '$correo'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function insertar()
    {
        $now = new \DateTime;

        $sql = 'INSERT INTO postulaciones (
                nombre,
                apellido,
                whatsapp,
                correo,
                linkCv,
                fecha_postulacion,
                estado
                ) VALUES (?, ?, ?, ?, ?, ?, ?);';
        $result = DB::insert($sql, [
            $this->nombre,
            $this->apellido,
            $this->whatsapp,
            $this->correo,
            $this->linkCv,
            $this->fecha_postulacion ?? $now->format('Y-m-d H:i:s'),
            $this->estado ?? 'pendiente',
        ]);

        return $this->idpostulacion = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = "UPDATE postulaciones SET
            nombre='$this->nombre',
            apellido='$this->apellido',
            whatsapp='$this->whatsapp',
            correo='$this->correo',
            linkCv='$this->linkCv',
            fecha_postulacion='$this->fecha_postulacion',
            estado='$this->estado'
            WHERE idpostulacion= ?";
        $affected = DB::update($sql, [$this->idpostulacion]);
    }

    public function cambiarEstado($nuevoEstado)
    {
        $this->estado = $nuevoEstado;
        $sql = "UPDATE postulaciones SET
            estado='$this->estado'
            WHERE idpostulacion= ?";
        $affected = DB::update($sql, [$this->idpostulacion]);

        return $affected;
    }

    public function obtenerEstadisticas()
    {
        $sql = 'SELECT 
                COUNT(*) as total_postulaciones,
                estado,
                COUNT(*) as cantidad_por_estado
                FROM postulaciones
                GROUP BY estado';

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPostulacionesRecientes($dias = 7)
    {
        $sql = "SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A
                WHERE A.fecha_postulacion >= DATE_SUB(NOW(), INTERVAL $dias DAY)
                ORDER BY A.fecha_postulacion DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function generarReporte($fechaInicio, $fechaFin, $estado = null)
    {
        $sql = "SELECT 
                A.idpostulacion,
                A.nombre,
                A.apellido,
                A.whatsapp,
                A.correo,
                A.linkCv,
                A.fecha_postulacion,
                A.estado
                FROM postulaciones A
                WHERE DATE(A.fecha_postulacion) BETWEEN '$fechaInicio' AND '$fechaFin'";

        if ($estado != null) {
            $sql .= " AND A.estado = '$estado'";
        }

        $sql .= ' ORDER BY A.fecha_postulacion DESC';

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }
}
