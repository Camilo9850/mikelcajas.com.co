<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Entidades\Producto;

class TiendaCategoriaTest extends TestCase
{
    // Si usas RefreshDatabase, descomenta la siguiente línea
    // use RefreshDatabase;

    /** @test */
    public function muestra_productos_por_categoria()
    {
        // Simula una categoría existente (ajusta el id según tu base de datos)
        $idCategoria = 1;
        $response = $this->get('/Tienda?id_categoria=' . $idCategoria);
        $response->assertStatus(200);
        // Verifica que la vista contiene productos de esa categoría
        // Puedes ajustar el texto esperado según tus productos
        $response->assertSee('Catalogo');
    }

    /** @test */
    public function muestra_todos_los_productos_si_no_hay_categoria()
    {
        $response = $this->get('/Tienda');
        $response->assertStatus(200);
        $response->assertSee('Catalogo');
    }
}
