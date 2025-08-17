<?php

// Constantes para estados de mensajes
define('MSG_SUCCESS', 'success');
define('MSG_ERROR', 'error');
define('MSG_WARNING', 'warning');
define('MSG_INFO', 'info');

// Constantes para mensajes predefinidos
define('OKINSERT', 'Registro guardado exitosamente');
define('OKUPDATE', 'Registro actualizado exitosamente');
define('OKDELETE', 'Registro eliminado exitosamente');
define('ERROR_INSERT', 'Error al insertar el registro');
define('ERROR_UPDATE', 'Error al actualizar el registro');
define('ERROR_DELETE', 'Error al eliminar el registro');
define('ERROR_REQUIRED_FIELDS', 'Complete todos los campos obligatorios');
define('ERROR_INVALID_EMAIL', 'El formato del email no es válido');
define('ERROR_DUPLICATE_EMAIL', 'Ya existe un registro con este email');

// Constantes para validaciones
define('MIN_PASSWORD_LENGTH', 6);
define('MAX_UPLOAD_SIZE', 2097152); // 2MB en bytes

// Constantes para archivos
define('UPLOAD_PATH', '/public/files/');
define('IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('DOCUMENT_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx']);

// Constantes para paginación
define('DEFAULT_PAGE_SIZE', 10);
define('MAX_PAGE_SIZE', 100);

// Constantes para estados de entidades
define('ESTADO_ACTIVO', 'activo');
define('ESTADO_INACTIVO', 'inactivo');
define('ESTADO_PENDIENTE', 'pendiente');
define('ESTADO_CANCELADO', 'cancelado');
define('ESTADO_COMPLETADO', 'completado');

// Constantes para roles de usuario
define('ROL_ADMINISTRADOR', 'administrador');
define('ROL_OPERADOR', 'operador');
define('ROL_CLIENTE', 'cliente');
