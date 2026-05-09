<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use PDF;

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use PDF;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('nama')) {
            $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        }
        if ($request->filled('kode')) {
            $query->where('kode', $request->kode);
        }

        $categories = $query->get();
        return view('kategori.index', compact('categories'));
    }


    public function show($id)
    {
        $kategori = Category::with('masterItems')->findOrFail($id);
        return view('kategori.show', compact('kategori'));
    }

    public function exportPdf($id)
    {
        $kategori = \App\Models\Category::with('masterItems')->findOrFail($id);
        $tanggalCetak = now()->format('d-m-Y H:i:s');
        $pdf = \PDF::loadView('kategori.pdf', compact('kategori', 'tanggalCetak')); 
        return $pdf->download('Kategori_' . $kategori->kode . '.pdf');
    }
}

