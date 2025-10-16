<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryFormRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::all();

        return view('admin.category.index',compact('category'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(CategoryFormRequest $request)
    {
        $data = $request->validated();

        $category = new Category();

        $category->name = $data['name'];
        $category->slug = Str::slug($data['slug']);
        $category->description = $data['description'];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/category', 'public');
            $category->image = basename($path);
        }

        $category->meta_title = $data['meta_title'];
        $category->meta_keyword = $data['meta_keyword'];
        $category->meta_description = $data['meta_description'];

        $category->navbar_status = $request->navbar_status == true ? '1' : '0';
        $category->status = $request->status == true ? '1' : '0';
        $category->created_by = Auth::user()->id; 

        $category->save();

        return redirect()->back()->with('message','Category added successfully');
    }

    public function edit($id)
    {
        $category = Category::find($id);

        return view('admin.category.edit',compact('category'));
    }

    public function update(CategoryFormRequest $request, $id)
    {
        $data = $request->validated();

        $category = Category::find($id);

        $category->name = $data['name'];
        $category->slug = Str::slug($data['slug']);
        $category->description = $data['description'];

        if ($request->hasFile('image')) {

            $destination = 'uploads/category/'.$category->image;
            if(File::exists($destination)){
                File::delete($destination);
            }

            $path = $request->file('image')->store('uploads/category', 'public');
            $category->image = basename($path);
        }

        $category->meta_title = $data['meta_title'];
        $category->meta_keyword = $data['meta_keyword'];
        $category->meta_description = $data['meta_description'];

        $category->navbar_status = $request->has('navbar_status') ? 1 : 0;
        $category->status = $request->has('status') ? 1 : 0;
        
        $category->created_by = Auth::user()->id; 
        $category->save();

        return redirect()->back()->with('message','Category updated successfully');
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        
        $category->posts()->delete();

        $category->delete();

        return redirect()->back()->with('message','Category deleted successfully');
    }

}
