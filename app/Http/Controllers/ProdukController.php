<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Http\Requests\ProdukRequest;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $produk = Produk::withAvg('review', 'rating')
            ->when($request->kategori, function ($query) use ($request) {
                $query->where('id_kategori', $request->kategori);
            })
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_produk', 'LIKE', '%' . $request->search . '%')
                      ->orWhere('desk_produk', 'LIKE', '%' . $request->search . '%');
                });
            })
            ->get();

        $kategori = Kategori::all();

        return view('homepage', compact('produk', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('owner.addproduct', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProdukRequest $request)
    {
        $data = $request->validated();

        if ($request->file('gambar_produk')) {
            $data['gambar_produk'] = $request->file('gambar_produk')->store('public/img/produk');
        }

        $data['slug'] = Str::slug($request->nama_produk);
        $data['id_owner'] = Auth::id();

        Produk::create($data);
        return redirect()->route('home');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $produk = Produk::withAvg('review', 'rating')
            ->where('slug', $slug)
            ->firstOrFail();

        $review = Review::where('id_produk', $produk->id)
            ->with('user')
            ->get();

        return view('product', compact('produk', 'review'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $produk = Produk::with('kategori')->findOrFail($produk->id);
        $kategori = Kategori::all();
        return view('owner.editproduct', compact('produk', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProdukRequest $request, Produk $produk)
    {
        $data = $request->validated();

        if ($request->file('gambar_produk')) {
            $data['gambar_produk'] = $request->file('gambar_produk')->store('public/img/produk');
        }

        $data['slug'] = Str::slug($data['nama_produk']);
        $produk->update($data);

        return redirect()->route('produk.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        try {
            $produk->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('listorder');
            }
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * List produk milik owner
     */
    public function list(Request $request)
    {
        if ($request->has('search')) {
            $produk = Produk::where('nama_produk', 'LIKE', '%' . $request->search . '%')
                ->orWhere('desk_produk', 'LIKE', '%' . $request->search . '%')
                ->with('user')
                ->get();

            $produk = $produk->filter(function ($prod) {
                return $prod->user->id === Auth::id();
            })->values();
        } else {
            $produk = Produk::where('id_owner', Auth::id())->get();
        }

        return view('owner.listproduct', compact('produk'));
    }
}
