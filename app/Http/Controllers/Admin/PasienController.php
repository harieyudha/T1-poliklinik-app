<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\PasienExport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();

        return view('admin.pasien.index', compact('pasiens'));
    }

    public function exportExcel()
    {
        return Excel::download(new PasienExport(), 'data-pasien.xlsx');
    }

    public function exportPdf()
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();

        return Pdf::loadView('admin.exports.pasien-pdf', compact('pasiens'))
            ->setPaper('a4', 'landscape')
            ->download('data-pasien.pdf');
    }
}