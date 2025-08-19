<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pixel;
use Illuminate\Http\Request;

class PixelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pixels = Pixel::latest()->get();
        return view('admin.pixels.index', compact('pixels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pixels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'required|string',
            'pixelId' => 'required|string|max:255',
        ]);

        Pixel::create($validatedData);

        return redirect()->route('admin.pixels.index')->with('success', 'تم إضافة البيكسل بنجاح!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pixel $pixel)
    {
        // Not needed
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pixel $pixel)
    {
        return view('admin.pixels.edit', compact('pixel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pixel $pixel)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'platform' => 'required|string',
            'pixelId' => 'required|string|max:255',
        ]);

        $pixel->update($validatedData);

        return redirect()->route('admin.pixels.index')->with('success', 'تم تحديث البيكسل بنجاح!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pixel $pixel)
    {
        $pixel->delete();

        return redirect()->route('admin.pixels.index')->with('success', 'تم حذف البيكسل بنجاح!');
    }
}