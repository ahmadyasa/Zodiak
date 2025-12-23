<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = post::all();
        return view('index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('index.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'zodiak' => 'required',
            'tgl' => 'required',
        ]);

        Post::create([
            'nama' => $request->nama,
            'zodiak' => $request->zodiak,
            'tgl' => $request->tgl
        ]);

        return redirect()->route('index.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $post = Post::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'zodiak' => 'required',
            'tgl' => 'required',
        ]);

        $post->update([
            'nama' => $request->nama,
            'zodiak' => $request->zodiak,
            'tgl' => $request->tgl
        ]);

        return redirect()->route('index.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
