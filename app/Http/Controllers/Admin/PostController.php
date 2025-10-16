<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostFormRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();

        return view('admin.post.index',compact('posts'));
    }

    
    public function create()
    {
        $category = Category::where('status','0')->get();

        return view('admin.post.create',compact('category'));
    }

    public function store(PostFormRequest $request)
    {
        $data = $request->validated();

        $post = new Post();

        $post->category_id = $data['category_id'];
        $post->name = $data['name'];
        $post->slug = Str::slug($data['slug']);

        $post->description = $data['description'];
        $post->yt_iframe = $data['yt_iframe'];

        $post->meta_title = $data['meta_title'];
        $post->meta_keyword = $data['meta_keyword'];
        $post->meta_description = $data['meta_description'];

        $post->status = $request->status == true ? '1' : '0';
        $post->created_by = Auth::user()->id; 
        $post->save();

        return redirect()->back()->with('message','Post added successfully');
    }

    
    public function edit($id)
    {
        $category = Category::where('status','0')->get();

        $post = Post::find($id);

        return view('admin.post.edit',compact('post','category'));
    }

    public function update(PostFormRequest $request,$id)
    {
        $data = $request->validated();

        $post = Post::find($id);

        $post->category_id = $data['category_id'];
        $post->name = $data['name'];
        $post->slug = Str::slug($data['slug']);
        $post->description = $data['description'];
        $post->yt_iframe = $data['yt_iframe'];

        $post->meta_title = $data['meta_title'];
        $post->meta_keyword = $data['meta_keyword'];
        $post->meta_description = $data['meta_description'];

        $post->status = $request->status == true ? '1' : '0';
        $post->created_by = Auth::user()->id; 
        $post->save();

        return redirect()->back()->with('message','Post updated successfully');
    }

    
    public function destroy($id)
    {
        $post = Post::find($id);
        
        $post->delete();

        return redirect()->back()->with('message','Category deleted successfully');
    }



}
