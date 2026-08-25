<?php

namespace App\Imports;

use App\Jobs\ImportProductRowJob;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Row;

class ProductsImport implements OnEachRow, WithHeadingRow, WithChunkReading
{        

    public function onRow(Row $row)
    {
        $rowData = $row->toArray();

        ImportProductRowJob::dispatch($rowData);
    }

    
    public function chunkSize(): int
    {
        return 500;
    }
}