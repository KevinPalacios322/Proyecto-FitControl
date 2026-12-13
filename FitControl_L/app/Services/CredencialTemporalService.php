<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class CredencialTemporalService
{
    public function password(): string
    {
        return 'Fit-'.random_int(1000, 9999);
    }

    public function username(string $nombre, ?string $anioNacimiento = null): string
    {
        $base = trim((string) Str::of($nombre)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', '.'), '.');
        $base = $base !== '' ? $base : 'usuario';
        if ($anioNacimiento) $base .= substr($anioNacimiento, -2);
        $candidato = $base;
        $numero = 2;

        while (User::where('username', $candidato)->exists()) {
            $candidato = $base.$numero;
            $numero++;
        }

        return $candidato;
    }
}
