<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\sections;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $sections = sections::all();
       $products = products::all();
        return view('products.product', compact('sections','products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $this->validate($request, [
        'Product_name' => 'required|string|max:255|unique:products,Product_name',
        'section_id'   => 'required|exists:sections,id',
        'description'  => 'nullable|string',
    ], [
        'Product_name.required' => 'يرجى إدخال اسم المنتج',
        'Product_name.unique'   => 'هذا المنتج مسجل مسبقاً',
        'section_id.required'   => 'يرجى اختيار القسم',
    ]);

    Products::create([
        'Product_name' => $request->Product_name,
        'section_id'   => $request->section_id,
        'description'  => $request->description,
    ]);

    return redirect()->back()->with('success', 'تم إضافة المنتج بنجاح');
}

    /**
     * Display the specified resource.
     */
    public function show(products $products)
    {

     }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(products $products)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
          $id = sections::where('section_name', $request->section_name)->first()->id;

       $Products = Products::findOrFail($request->pro_id);
   
       $Products->update([
       'Product_name' => $request->Product_name,
       'description' => $request->description,
       'section_id' => $id,
       ]);

       session()->flash('Edit', 'تم تعديل المنتج بنجاح');
       return back();
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Request $request)
    {
         $Products = Products::findOrFail($request->pro_id);
         $Products->delete();
         session()->flash('delete', 'تم حذف المنتج بنجاح');
         return back();
    }
}
