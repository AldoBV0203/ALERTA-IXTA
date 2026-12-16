<?php

namespace App\Services;

use JsonException;
use RuntimeException;

class TerritorioIxtapaluca
{
    private ?array $poligonos = null;

    public function contiene(float $latitud, float $longitud): bool
    {
        foreach ($this->poligonos() as $poligono) {
            if (!$this->enAnillo($poligono[0], $latitud, $longitud)) {
                continue;
            }

            $enHueco = false;
            foreach (array_slice($poligono, 1) as $hueco) {
                if ($this->enAnillo($hueco, $latitud, $longitud)) {
                    $enHueco = true;
                    break;
                }
            }

            if (!$enHueco) {
                return true;
            }
        }

        return false;
    }

    private function poligonos(): array
    {
        if ($this->poligonos !== null) {
            return $this->poligonos;
        }

        $archivo = public_path('data/ixtapaluca.geojson');
        $contenido = @file_get_contents($archivo);

        if ($contenido === false) {
            throw new RuntimeException('No se pudo leer el límite de Ixtapaluca.');
        }

        try {
            $datos = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            throw new RuntimeException('El límite de Ixtapaluca no es válido.', 0, $error);
        }

        $municipio = $datos['features'][0] ?? null;
        if (
            ($municipio['properties']['cvegeo'] ?? null) !== '15039' ||
            ($municipio['geometry']['type'] ?? null) !== 'MultiPolygon' ||
            empty($municipio['geometry']['coordinates'])
        ) {
            throw new RuntimeException('Falta el polígono de Ixtapaluca.');
        }

        return $this->poligonos = $municipio['geometry']['coordinates'];
    }

    private function enAnillo(array $anillo, float $latitud, float $longitud): bool
    {
        $dentro = false;
        $total = count($anillo);

        for ($i = 0, $j = $total - 1; $i < $total; $j = $i++) {
            [$lonA, $latA] = $anillo[$j];
            [$lonB, $latB] = $anillo[$i];

            // Los puntos sobre la línea del municipio cuentan como interiores.
            $cruz = ($longitud - $lonA) * ($latB - $latA)
                - ($latitud - $latA) * ($lonB - $lonA);
            if (
                abs($cruz) < 1e-10 &&
                $longitud >= min($lonA, $lonB) - 1e-10 &&
                $longitud <= max($lonA, $lonB) + 1e-10 &&
                $latitud >= min($latA, $latB) - 1e-10 &&
                $latitud <= max($latA, $latB) + 1e-10
            ) {
                return true;
            }

            if (
                ($latA > $latitud) !== ($latB > $latitud) &&
                $longitud < ($lonB - $lonA) * ($latitud - $latA)
                    / ($latB - $latA) + $lonA
            ) {
                $dentro = !$dentro;
            }
        }

        return $dentro;
    }
}
