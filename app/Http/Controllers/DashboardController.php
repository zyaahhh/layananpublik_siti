<?php
namespace App\Http\Controllers;
use App\Models\Masyarakat;
use App\Models\Layanan;
use App\Models\Faq;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMasyarakat = Masyarakat::count();
        $totalLayanan = Layanan::count();
        $totalFaq = Faq::count();
        $totalPertanyaan = Pertanyaan::count();

        $history_pertanyaan = Pertanyaan::with(['masyarakat', 'admin'])
        ->latest()
        ->take(5)
        ->get();

         $history_layanan = Layanan::with(['admin'])
        ->latest()
        ->take(5)
        ->get();

        return view('home.dashboard', compact(
            'totalMasyarakat',
            'totalLayanan',
            'totalFaq',
            'totalPertanyaan',
            'history_pertanyaan',
            'history_layanan'
        ));
    }
}
