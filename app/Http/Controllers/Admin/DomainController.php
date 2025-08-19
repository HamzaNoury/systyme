<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $domains = Domain::latest()->get();
        return view('admin.domains.index', compact('domains'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.domains.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Domain::create($validatedData);

        return redirect()->route('admin.domains.index')->with('success', 'تم إضافة النطاق بنجاح!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Domain $domain)
    {
        // Not needed
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Domain $domain)
    {
        return view('admin.domains.edit', compact('domain'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Domain $domain)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $domain->update($validatedData);

        return redirect()->route('admin.domains.index')->with('success', 'تم تحديث النطاق بنجاح!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Domain $domain)
    {
        $domain->delete();

        return redirect()->route('admin.domains.index')->with('success', 'تم حذف النطاق بنجاح!');
    }
}