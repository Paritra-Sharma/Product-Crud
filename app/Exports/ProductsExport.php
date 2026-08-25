<?php
namespace App\Exports; 
use App\Models\Product; 
use App\Models\ProductImage; 
use Maatwebsite\Excel\Concerns\FromQuery;
// use Maatwebsite\Excel\Concerns\FromCollection; // use when search is not required
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; 


class ProductsExport implements FromQuery,  WithMapping, WithHeadings
{ 
 protected $search;
    public function __construct($search)
    {
        
        $this->search = $search;
    }

    public function query()
    {
        $query = Product::query()->with('photos');
        if (!empty($this->search))
        {
            $query->where('name','like','%'. $this->search . '%');
        }

        return $query;
    }

   
//     public function collection() 
// { 
//     return Product::with('photos')->get();
//     }


    public function map($product): array
    {
        $imagePath = $product->photos->isNotEmpty() 
        ? implode(',', $product->photos->pluck('image_path')->toArray()) 
        : 'No Image';
           
    return [
        $product->id,
        $product->name,
        $product->detail,
        $imagePath,
        $product->created_at ? $product->created_at->toDateTimeString() : '',
        $product->updated_at ? $product->updated_at->toDateTimeString() : '',
    ];
    }

   
   public function headings(): array
   {
        return [
            'ID',
            'Name',
            'Detail',
            'Image_Path',
            'Created At',
            'Updated At',
        ];
    }
    }
 