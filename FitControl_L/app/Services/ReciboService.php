<?php

namespace App\Services;

use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;

class ReciboService
{
    public function pdf(Pago $pago)
    {
        return Pdf::loadView('recibos.pago', ['pago' => $pago->loadMissing(['membresia.cliente', 'membresia.tipoMembresia', 'metodoPago'])])
            ->setPaper('a4');
    }
}
