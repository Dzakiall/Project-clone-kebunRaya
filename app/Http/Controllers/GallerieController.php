<?php

namespace App\Http\Controllers;
use App\Models\Gallerie;
use Illuminate\Http\Request;

class GallerieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallerie::all();
        return view ('admin.galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);


        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('galleries'), $imageName);


        Gallerie::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName
        ]);


        return redirect()->route('admin.galleries.index')
                        ->with('success', 'Galeri berhasil ditambahkan!');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:700',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gallerie = Gallerie::findOrFail($id);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('galleries'), $imageName);
            $data['image'] = $imageName;
        }

        $gallerie->update($data);

        return redirect()->route('admin.galleries.index')
                        ->with('success', 'Galeri berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
