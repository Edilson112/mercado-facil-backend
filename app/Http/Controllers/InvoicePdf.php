<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoicePdf extends Controller
{
    public function generate($id)
    {   
        // Busca o condutor ou dá erro 404
        $driver = Driver::findOrFail($id);

        // Carrega a view isolada que criamos na Etapa 1
        $pdf = Pdf::loadView('pdf.drivers', compact('driver'));

        // Define o papel A4 e a orientação
        $pdf->setPaper('a4', 'portrait');

        // Retorna o download com nome dinâmico
        return $pdf->download("condutor_{$driver->first_name}.pdf");
    }
}