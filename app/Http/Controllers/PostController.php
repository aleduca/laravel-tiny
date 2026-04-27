<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
	public function create()
	{
		$post = Post::latest()->first();

		return view('posts.create', compact('post'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => 'required|max:100',
			'content' => 'required',
		]);

		Post::create($validated);

		return back();
	}

	public function upload(Request $request)
	{
		$path = $request->file('file')->store('images', 'public');

		return response()->json([
			'location' => asset('storage/' . $path),
		]);
	}
}
