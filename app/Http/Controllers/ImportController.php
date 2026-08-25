<?php

namespace App\Http\Controllers;

use App\Imports\ProductsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use Maatwebsite\Excel\Excel as ExcelType;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:20480'
        ]);

        if (isset($request) && $request->hasFile('import_file')) {

            Excel::import(
                new ProductsImport,
                $request->file('import_file')
            );

            return back()->with(
                'success',
                'Product imported and Updated successfully!'
            );
        }

        return back()->with(
            'error',
            'Please select a valid file.'
        );
    }
}