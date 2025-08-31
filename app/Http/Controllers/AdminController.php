<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    // Halaman home admin
    public function home()
    {
        return view('admin.home');
    }

    // Halaman artikel admin
    public function artikel()
    {
        $artikel = Artikel::all();
        return view('admin.artikel', compact('artikel'));
    }

    public function createArtikel(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'url'   => 'required|url'
        ]);

        $url = $request->input('url');

        if (preg_match('/youtu\.be\/([^\?]+)/', $url, $match)) {
            $videoId = $match[1];
        } elseif (preg_match('/v=([^\&]+)/', $url, $match)) {
            $videoId = $match[1];
        } else {
            $videoId = null;
        }

        if ($videoId) {
            $url = "https://www.youtube.com/embed/" . $videoId;
        }

        Artikel::create([
            "judul" => $request->judul,
            "url"   => $url,
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function editArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('admin.edit-artikel', compact('artikel'));
    }

    public function updateArtikel(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'url'   => 'required|url'
        ]);

        $artikel = Artikel::findOrFail($id);

        $url = $request->input('url');

        if (preg_match('/youtu\.be\/([^\?]+)/', $url, $match)) {
            $videoId = $match[1];
        } elseif (preg_match('/v=([^\&]+)/', $url, $match)) {
            $videoId = $match[1];
        } else {
            $videoId = null;
        }

        if ($videoId) {
            $url = "https://www.youtube.com/embed/" . $videoId;
        }

        $artikel->update([
            "judul" => $request->judul,
            "url"   => $url,
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil diupdate!');
    }

    public function deleteArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->delete();

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil dihapus!');
    }

    // Halaman statistik admin
    public function statistik()
    {
        return view('admin.statistik');
    }
}
