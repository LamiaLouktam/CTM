<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class PdfController extends Controller
{
    public function generate($id)
    {
        try {
            $data = Delivery::with(['products', 'vehicle', 'driver', 'customer'])->findOrFail($id);

            $pdf = Pdf::loadView('pdf.bon_livraison', compact('data'));

            return $pdf->stream("bon_livraison_$id.pdf"); // ✅ bon
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur PDF: ' . $e->getMessage()
            ], 500);
        }
    }
}
