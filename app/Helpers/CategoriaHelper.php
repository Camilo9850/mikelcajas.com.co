<?php

// Convierte un string en un slug seguro para clases CSS
function slug_categoria($nombre)
{
    $slug = strtolower($nombre);
    $slug = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    return $slug;
}
