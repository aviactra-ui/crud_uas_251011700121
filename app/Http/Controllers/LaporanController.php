<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function export()
    {
        $desserts = Dessert::orderBy('nama_dessert', 'asc')->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('desserts'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-dessert.pdf');
    }
}

