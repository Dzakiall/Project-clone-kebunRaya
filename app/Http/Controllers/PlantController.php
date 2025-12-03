<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Plant;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plants = Plant::all();
        return view('admin.plants.index', compact('plants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.plants.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'id_area' => 'required',
            'origin' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:7048'

        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('plants'), $imageName);

        }

        Plant::create([
            'name' => $request->name,
            'id_area' => $request->id_area,
            'origin' => $request->origin,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.plants.index')->with('success', 'Berhasil Menambahkan Tanaman!');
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
        $plant = Plant::findOrFail($id);
        return view('admin.plants.edit', compact('plant'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $plant = Plant::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'id_area' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:7048'
        ]);

        $plant->name = $request->name;
        $plant->id_area = $request->id_area;
        $plant->origin = $request->origin;
        $plant->description = $request->description;

        if ($request->hasFile('image')) {

            if (file_exists(public_path('plants/' . $plant->image))) {
                unlink(public_path('plants/' . $plant->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('plants'), $imageName);
            $plant->image = $imageName;
        }

        $plant->save();

        return redirect()->route('admin.plants.index')->with('success', 'Tanaman berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $plant = Plant::findOrFail($id);

        if (file_exists(public_path('plants/' . $plant->image))) {
        unlink(public_path('plants/' . $plant->image));
    }

        $plant->delete();

        return redirect()->route('admin.plants.index')->with('success', 'Tanaman Berhasil Dihapus!');
    }
}
