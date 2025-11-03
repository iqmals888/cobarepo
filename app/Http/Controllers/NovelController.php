<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use Illuminate\Http\Request;

class NovelController extends Controller
{
    public function index()
    {
        $novels = Novel::all();
        return view('beranda', compact('novels'));
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
{
    $request->validate([
        'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'nama' => 'required',
        'penulis' => 'required',
        'genre' => 'required',
        'review' => 'required'
    ]);

    $fileName = time() . '.' . $request->cover->extension();
    $request->cover->move(public_path('covers'), $fileName);

    Novel::create([
        'cover' => $fileName,
        'nama' => $request->nama,
        'penulis' => $request->penulis,
        'genre' => $request->genre,
        'review' => $request->review
    ]);

    return redirect()->route('beranda')->with('success', 'Data novel berhasil ditambahkan!');
    }

    public function edit(Novel $novel)
    {
        return view('edit', compact('novel'));
    }

    public function update(Request $request, Novel $novel)
 {
    $request->validate([
        'nama' => 'required',
        'penulis' => 'required',
        'genre' => 'required',
        'review' => 'required'
    ]);

    if ($request->hasFile('cover')) {
        $fileName = time() . '.' . $request->cover->extension();
        $request->cover->move(public_path('covers'), $fileName);
        $novel->cover = $fileName;
    }

    $novel->update([
        'nama' => $request->nama,
        'penulis' => $request->penulis,
        'genre' => $request->genre,
        'review' => $request->review,
    ]);

    return redirect()->route('beranda')->with('success', 'Data novel berhasil diperbarui!');
    }

    public function destroy(Novel $novel)
    {
        $novel->delete();
        return redirect()->route('beranda')->with('success', 'Data novel berhasil dihapus!');
    }
}
