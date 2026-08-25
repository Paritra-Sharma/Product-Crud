<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class ExportController extends Controller
{
     public function index(Request $request)
    {
        
    }
      public function exportPdf()
    {
        // Fetch your database data
        $products = Product::all();

        // Pass data to the view and load it
        $pdf = Pdf::loadView('pdf.products', compact('products'))
                  ->setPaper('a4', 'portrait');

        // Option A: Download the PDF directly
        return $pdf->download('product-report.pdf');

        // Option B: Stream (preview) the PDF in the browser instead
        // return $pdf->stream('users-report.pdf');

    }
    public function export(Request $request)
    {
        $search = $request->input('search');
       
        return Excel::download(new ProductsExport($search), 'product.csv');

    }
}