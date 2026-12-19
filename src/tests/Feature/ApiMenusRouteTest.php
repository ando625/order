<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiMenusRouteTest extends TestCase
{
    /**
     * /api/menus は処理が作られていないため、道案内も置かない（500 ではなく 404 になる）。
     */
    public function test_api_menus_is_not_found(): void
    {
        $response = $this->get('/api/menus');

        $response->assertStatus(404);
    }
}
