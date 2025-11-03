<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class UfService
{
    public function obtenerUf()
    {
       
        $respuesta = Http::get('https://mindicador.cl/api/uf');

        if ($respuesta->successful()) {
            $data = $respuesta->json();
           
            return $data['serie'][0]['valor'];
        }

        return null;
    }
}
