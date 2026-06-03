<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    protected $basePath = "backend/uploads/categories/";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::get();
        // return $categories;
        return view('category.index', compact('categories'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(Request $request)
    {
        // 1️⃣ Validate form data
        $request->validate([
            'name' => 'required|max:20',
            'thumbnail' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);

        // 2️⃣ Prepare initial data
        $data = [
            'name' => $request->name,
            'uuid' => Str::uuid(),
            'status' => true,
        ];

        // 3️⃣ Handle file upload
        if ($request->hasFile('thumbnail')) {

            // Define the upload directory (inside public/)
            $uploadPath = public_path($this->basePath);

            // Create directory if it doesn’t exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Get uploaded file
            $file = $request->file('thumbnail');

            // Create a unique filename
            $filename = time() . '_' . $file->getClientOriginalName();

            // Move the file to the directory
            $file->move($uploadPath, $filename);

            // Save the relative path (for DB)
            $data['thumbnail'] = $this->basePath . $filename;
        }

        // 4️⃣ Create category record
        $created = Category::create($data);

        // 5️⃣ Return response
        if ($created) {
            return redirect()->back()->with(['message' => 'Category Created Successfully!']);
        } else {
            return redirect()->back()->with(['message' => 'Unable to Create Category.']);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($uuid)
    {
        $category = Category::where('uuid', $uuid)->first();
        return view('category.edit', compact('category'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $uuid)
    {
        // Find category by UUID
        $category = Category::where('uuid', $uuid)->firstOrFail();

        // Validate required fields
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
        ];

        // If new thumbnail is uploaded
        if ($request->hasFile('thumbnail')) {
            $request->validate([
                'thumbnail' => 'mimes:png,jpg,jpeg|max:2048',
            ]);

            // Delete old file if it exists
            $oldFile = $category->thumbnail;

            if ($oldFile && file_exists(public_path($oldFile))) {
                unlink(public_path($oldFile)); // ✅ fixed typo here
            }

            // Upload new file
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path($this->basePath), $filename);

            // Save new path to database
            $data['thumbnail'] = $this->basePath . $filename;
        }

        if ($category->update($data)) {
            return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
        }
        return redirect()->back()->with('failure', 'Something went wrong!');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($uuid)
    {
        $category = Category::where('uuid', $uuid)->firstOrFail();

        if (file_exists(public_path($category->thumbnail))) {
            unlink(public_path($category->thumbnail));
        }

        if ($category->delete()) {
            return redirect()->back()->with("success", "Category deletd successfully!");
        }
        return redirect()->back()->with("failure", "Category not deletd");
    }

    public function toggleStatus($uuid)
    {
        $category = Category::where('uuid', $uuid)->first();

        if (!$category) {
            return redirect()->back()->with("failure", "Category not found");
        }

        // if ($category->status) {
        //     $category->update([
        //         'status' => 0
        //     ]);
        // } else {
        //     $category->update([
        //         'status' => 1
        //     ]);
        // }

        $new_status = $category->status ? 0 : 1;
        $category->update([
            'status'=>$new_status
        ]);

        return redirect()->back()->with("success","Status have been toggled!");
    }
}
