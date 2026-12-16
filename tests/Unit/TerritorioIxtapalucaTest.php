<?php

namespace Tests\Unit;

use App\Services\TerritorioIxtapaluca;
use Tests\TestCase;

class TerritorioIxtapalucaTest extends TestCase
{
    public function test_usa_el_limite_que_aparece_en_monitoreo(): void
    {
        $territorio = new TerritorioIxtapaluca();

        $this->assertTrue($territorio->contiene(19.31, -98.88));
        $this->assertFalse($territorio->contiene(19.43, -99.13));

        $datos = json_decode(
            file_get_contents(public_path('data/ixtapaluca.geojson')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        [$longitud, $latitud] = $datos['features'][0]['geometry']['coordinates'][0][0][0];

        $this->assertTrue($territorio->contiene($latitud, $longitud));
    }
}
