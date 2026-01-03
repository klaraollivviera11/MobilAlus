<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductStoreRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //All Product
        $products = Product::all();

        // //Return Json Response
        // return response()->json([
        //     'products' => $products
        // ],200);

        // Return view with products data
        return view('admin.cars', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    // public function store(ProductStoreRequest $request)
    // {
    //     try {
    //         $imageName = Str::random(32).".".$request->image->getClientOriginalExtension();

    //         //Create Product
    //         Product::create([
    //             'name' => $request->name,
    //             'image' => $imageName,
    //             'capacity' => $request->capacity,
    //             'type' => $request->type,
    //             'year' => $request-> year,
    //             'harga' => $request->harga
    //         ]);

    //         //Save Image in Storage Folder
    //         Storage::disk('public')->put($imageName, file_get_contents($request->image));

    //         //Return Json Reponse
    //         return response()->json([
    //             'message' => "Product succesfully created."
    //         ],200);
    //     } catch (\Exception $e) {
    //         //Return Json Response
    //         return response()->json([
    //             'message' => "Something went really wrong!!"
    //         ],500);
    //     }
    // }

    public function store(ProductStoreRequest $request)
    {
        try {
            $imageName = Str::random(32) . '.' . $request->image->getClientOriginalExtension();

            // Create Product
            Product::create([
                'name' => $request->name,
                'image' => $imageName,
                'capacity' => $request->capacity,
                'type' => $request->type,
                'year' => $request->year,
                'harga' => $request->harga
            ]);

            // Save Image in Storage Folder
            Storage::disk('public')->put($imageName, file_get_contents($request->image));

            // Redirect to index or show success message
            return redirect()->route('cars')->with('success', 'Car added successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //Product Detail
        $product = Product::find($id);
        if(!$product){
            return reponse()->json([
                'message' => 'Product Not Found.'
            ],404);
        }

        //Return Json Response
        return response()->json([
            'product' => $product
        ],200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Get product by id
        $product = Product::findOrFail($id);

        // Return view with product data
        return view('admin.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(ProductStoreRequest $request, $id)
    // {
    //     try {
    //         //Find Product
    //         $product = Product::find($id);
    //         if(!$product){
    //             return response()->json([
    //                 'message' => 'Product Not Found.'
    //             ],404);
    //         }

    //         // echo "request : $request->name";
    //         // echo "capacity : $request->capacity";
    //         // echo "type : $request->type";
    //         // echo "year : $request->year";
    //         // echo "harga : $request->harga";
    //         $product->name = $request->name;
    //         $product->capacity = $request->capacity;
    //         $product->type = $request->type;
    //         $product->year = $request->year;
    //         $product->harga = $request->harga;

    //         if($request->image){

    //             //Public Storage
    //             $storage = Storage::disk('public');

    //             //Old image delete
    //             if($storage->exists($product->image))
    //                 $storage->delete($product->image);


    //             //Image name
    //             $imageName = Str::random(32).".".$request->image->getClientOriginalExtension();
    //             $product->image = $imageName;

    //             //Image save in public folder
    //             $storage->put($imageName, file_get_contents($request->image));
    //         }

    //         //Update Product
    //         $product->save();

    //         //Return Json Response
    //         return response()->json([
    //             'message' => "Product succesfully updated."
    //         ],200);
    //     } catch (\Execption $e) {
    //         //Return Json Response
    //         return response()->json([
    //             'message' => "Something went really wrong!"
    //         ],500);
    //     }
    // }

    public function update(Request $request, $id)
    {
        // Validate incoming request
        $request->validate([
            'name' => 'required',
            'capacity' => 'required',
            'type' => 'required',
            'year' => 'required',
            'harga' => 'required',
        ]);

        try {
            // Find product by id
            $product = Product::findOrFail($id);

            // Update product data
            $product->update([
                'name' => $request->name,
                'capacity' => $request->capacity,
                'type' => $request->type,
                'year' => $request->year,
                'harga' => $request->harga,
            ]);

            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                $oldImage = $product->image;
                if (Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }

                // Store new image
                $imageName = Str::random(32) . '.' . $request->image->getClientOriginalExtension();
                Storage::disk('public')->put($imageName, file_get_contents($request->image));
                $product->update(['image' => $imageName]);
            }

            // Redirect to index or show success message
            return redirect()->route('cars')->with('success', 'Car updated successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //     //Detail
    //     $product = Product::find($id);
    //     if(!$product){
    //         return response()->json([
    //             'message' => 'Product Not Found.'
    //         ],404);
    //     }

    //     //Public Storage
    //     $storage = Storage::disk('public');

    //     //Image delete
    //     if($storage->exists($product->image))
    //         $storage->delete($product->image);

    //     //Delete Product
    //     $product->delete();

    //     //Return Json Response
    //     return reponse()->json([
    //         'message' => "Product succesfully deleted."
    //     ],200);
    // }

    public function destroy($id)
    {
        try {
            // Find product by id
            $product = Product::findOrFail($id);

            // Delete image from storage
            if (Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Delete product
            $product->delete();

            // Return success message
            return redirect()->route('cars')->with('success', 'Car deleted successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }
}
