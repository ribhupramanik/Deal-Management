<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('creator');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%$keyword%")
                    ->orWhereHas('creator', function ($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', "%$keyword%");
                    });
            });
        }


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $blogs = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('jdmea-admin.blog.index', compact('blogs'));
    }
    public function create()
    {
        return view('jdmea-admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->created_by = Auth::id();

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('uploads/blogs', 'public');
            $blog->image = $image;
        }

        $blog->save();

        return redirect()->route('blog.index')->with('message', 'Blog created successfully.');
    }

    public function show($id)
    {
        $blog = Blog::with('creator')->findOrFail($id);
        return view('jdmea-admin.blog.show', compact('blog'));
    }

    public function destroy($id)
    {
        Blog::destroy($id);
        return redirect()->back()->with('message', 'Blog deleted.');
    }

    public function toggleStatus($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = $blog->status === 'active' ? 'inactive' : 'active';
        $blog->save();

        return redirect()->back()->with('success', 'Blog status updated successfully.');
    }
}
