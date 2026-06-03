<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $basePath = "backend/uploads/product/";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $products = product::get();
        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::get();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        // return $request;
        $request->validate([
            'name' => 'required|max:20',
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'description' => 'required',
            'vendor_name' => 'required',
            'price' => 'required',
            'old_price' => 'required',
            'category_id' => 'required',

        ]);

        $data = [

            'name' => $request->name,
            'uuid' => str::uuid(),
            'image' => $request->image,
            'description' => $request->description,
            'vendor_name' => $request->vendor_name,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'category_id' => $request->category_id,
        ];

        // return $data;

        if ($request->hasFile('image')) {
            $uploadpath = public_path($this->basePath);

            if (!file_exists($uploadpath)) {
                mkdir($uploadpath, 0007, true);
            }
            $file = $request->file('image');

            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move($uploadpath, $filename);

            $data['image'] = $this->basePath . $filename;
        }

        $created = Product::create($data);
        if ($created) {
            return redirect()->route('products.index')->with(['message' => 'product create sucessfully']);
        } else {
            return redirect()->back()->with(['message' => 'unable to create product']);
        }
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $product = product::where('uuid', $id)->first();
        $categories = Category::get();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //    return $request;

        $product = product::where('uuid', $id)->first();
        $request->validate([
            'name' => 'required',
            'image' => 'nullable',
            'description' => 'required',
            'vendor_name' => 'required',
            'price' => 'required',
            'old_price' => 'required',
            'category_id' => 'required',


        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'vendor_name' => $request->vendor_name,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'category_id' => $request->category_id,
        ];
        if ($request->hasFile('image')) {
            $uploadpath = public_path($this->basePath);

            if (!file_exists($uploadpath)) {
                mkdir($uploadpath, 0007, true);
            }
            $file = $request->file('image');

            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move($uploadpath, $filename);

            $data['image'] = $this->basePath . $filename;
        }
        $updated = $product->update($data);

        if ($updated) {
            return redirect()->route('products.index')->with(['message' => 'product updated sucessfully']);
        } else {
            return "eroor";
            return redirect()->back()->with(['message' => 'unable to updated product']);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::where('uuid', $id)->firstOrFail();

        if (file_exists(public_path($product->thumbnail))) {
            unlink(public_path($product->image));
        }

        if ($product->delete()) {
            return redirect()->back()->with("success", "Category deletd successfully!");
        }
        return redirect()->back()->with("failure", "Category not deletd");
    }

    public function toggleproduct($uuid)
    {
        $product = product::where('uuid', $uuid)->first();

        if (!$product) {
            return redirect()->back()->with("failure", "Category not found");
        }

        $new_status = $product->status ? 0 : 1;
        $product->update([
            'status' => $new_status
        ]);

        return redirect()->back()->with("success", "Status have been toggled!");
    }
}
