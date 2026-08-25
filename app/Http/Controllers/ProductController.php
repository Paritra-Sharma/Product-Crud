<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $products = Product::with('photos')->select('products.*');

            if ($request->filled('search_id')) {
                $products->where('products.id', '=', $request->search_id);
            }

            if ($request->filled('search_name')) {
                $products->where('products.name', 'LIKE', '%' . $request->search_name . '%');
            }

            if ($request->filled('search_detail')) {
                $products->where('products.detail', 'LIKE', '%' . $request->search_detail . '%');
            }

            return DataTables::of($products)

                ->addColumn('image', function ($product) {

                    if ($product->photos->isEmpty()) {
                        return '<span class="text-muted">No Image</span>';
                    }

                    $html = '';

                    foreach ($product->photos as $photo) {

                        $html .= '<img src="' .
                            asset('storage/' . $photo->image_path) .
                            '" width="60" height="60" class="img-thumbnail me-1 mb-1">';
                    }

                    return $html;
                })

                ->addColumn('action', function ($product) {

                    $actions = '';

                    if (auth()->user()->is_admin) {

                        $actions .= '<a href="' . url('/edit/' . $product->id) . '" class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i></a>';

                        $actions .= '<a href="' . url('/delete/' . $product->id) . '" class="btn btn-sm btn-danger me-1"><i class="fas fa-trash"></i></a>';

                        // $actions .= '<a href="' . route('mail') . '" class="btn btn-success"><i class="fas fa-ticket-simple"></i></a>';
                    }

                    return $actions;
                })

                ->rawColumns(['image', 'action'])

                ->make(true);
        }

        return view('product');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name' => 'required|string|min:10|max:255',

            'detail' => 'required|string|min:10|max:255',

            'photos' => 'required|array|min:1|max:10',

            'photos.*' => 'image|mimes:jpg,jpeg,png,webp,jfif|max:2048',

        ]);

        $validator->after(function ($validator) use ($request) {

            if ($request->hasFile('photos')) {

                $total = 0;

                foreach ($request->file('photos') as $file) {
                    if ($file->isValid()) {
                    $total += $file->getSize();
                }

                    // $total += $file->getSize();

                }

                if ($total > (7 * 1024 * 1024)) {

                    $validator->errors()->add(
                        'photos',
                        'Total upload size must not exceed 7 MB.'
                    );
                }
            }

        });

        if ($validator->fails()) {

            return response()->json([

                'success' => false,

                'errors' => $validator->errors()

            ], 422);

        }

        $product = Product::create([

            'name' => isset($request->name) ? $request->name: '',

            'detail' => isset($request->detail) ? $request->detail: '',

        ]);

        if (isset($product) && $request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = $photo->store('uploads/products', 'public');

                $product->photos()->create([

                    'image_path' => $path

                ]);

            }

        }

        return response()->json([

            'success' => true,

            'message' => 'Product added successfully.'

        ]);
    }
        public function edit($id)
    {
        $product = Product::with('photos')->find($id);

        if (!isset($product)) {

            return redirect('/product')
                ->with('error', 'Product not found.');

        }

        return view('edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [

            'name' => 'required|string|max:255',

            'detail' => 'required|string|max:255',

            'photos' => 'nullable|array|max:10',

            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        if ($validator->fails()) {

            return response()->json([

                'success' => false,

                'errors' => $validator->errors()

            ], 422);

        }

        $product = Product::find($id);

        if (!isset($product)) {

            return response()->json([

                'success' => false,

                'message' => 'Product not found.'

            ], 404);

        }

        $product->update([

            'name' => isset($request->name)
                ? $request->name
                : $product->name,

            'detail' => isset($request->detail)
                ? $request->detail
                : $product->detail,

        ]);

        if (isset($product) && $request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = $photo->store('uploads/products', 'public');

                if (isset($path)) {

                    $product->photos()->create([

                        'image_path' => $path

                    ]);

                }

            }

        }

        return response()->json([

            'success' => true,

            'message' => 'Product updated successfully.'

        ]);
    }
    public function destroy($id)
    {
        $product = Product::with('photos')->find($id);

        if (!isset($product)) {

            return response()->json([

                'success' => false,

                'message' => 'Product not found.'

            ], 404);

        }

        if (isset($product->photos)) {

            foreach ($product->photos as $photo) {

                if (isset($photo) && Storage::disk('public')->exists($photo->image_path)) {

                    Storage::disk('public')->delete($photo->image_path);

                }

                if (isset($photo)) {

                    $photo->delete();

                }

            }

        }

        $product->delete();

        return response()->json([

            'success' => true,

            'message' => 'Product deleted successfully.'

        ]);
    }

    public function deletePhoto($id)
    {
        $photo = ProductImage::find($id);

        if (!isset($photo)) {

            return response()->json([

                'success' => false,

                'message' => 'Image not found.'

            ], 404);

        }

        if (isset($photo->image_path) && Storage::disk('public')->exists($photo->image_path)) {

            Storage::disk('public')->delete($photo->image_path);

        }

        $photo->delete();

        return response()->json([

            'success' => true,

            'message' => 'Image deleted successfully.'

        ]);
    }

    public function redirect_mail(Request $request)
    {
        if (isset($request)) {

            return response()->json([

                'success' => true,

                'redirect_url' => route('mail')

            ]);

        }

        return response()->json([

            'success' => false,

            'message' => 'Unable to redirect.'

        ], 500);
    }
}
    