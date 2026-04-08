<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function generateBeritaAcara($stockOpname)
    {
        // Memanggil View untuk dijadikan PDF
        $pdf = Pdf::loadView('reports.berita_acara', compact('stockOpname'));
        
        // Atur ukuran kertas
        $pdf->setPaper('A4', 'portrait');

        // Render & Download PDF
        return $pdf->download('Berita_Acara_Opname_OP-' . str_pad($stockOpname->id, 4, '0', STR_PAD_LEFT) . '.pdf');
    }
}