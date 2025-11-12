<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'public');
        }

        Post::create([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $path,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('posts.index')->with('success', 'تم إنشاء المقال بنجاح!');
    }
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        // تحديث البيانات
        $post->title = $request->title;
        $post->content = $request->content;

        // لو المستخدم رفع صورة جديدة
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image = $path;
        }

        $post->save();

        return redirect()->route('posts.show', $post->id)->with('success', 'تم تحديث المدونة بنجاح!');
    }
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // حذف الصورة من التخزين إن وجدت
        if ($post->image && \Storage::exists('public/' . $post->image)) {
            \Storage::delete('public/' . $post->image);
        }

        // حذف المدونة من قاعدة البيانات
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'تم حذف المدونة بنجاح ✅');
    }
    public function blogs()
    {
        # code...
        $posts = Post::latest()->paginate(6);
        return view('posts.blog', compact('posts'));
    }
    public function blog($id)
    {
        # code...
        $post = Post::findOrFail($id);
        return view('posts.show-post', compact('post'));
    }
}
