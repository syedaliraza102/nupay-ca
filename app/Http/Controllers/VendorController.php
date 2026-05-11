<?php

namespace App\Http\Controllers;

use App\Models\SchoolVendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('canView', SchoolVendor::class);
        $schoolId = Auth::user()->school_id;
        $vendors = SchoolVendor::where('school_id', $schoolId)->orderByDesc('created_at')->get();
        return view('dashboard.vendors.index', compact('vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVendorRequest $request)
    {
        $validated = $request->validated();
        $schoolId = Auth::user()->school_id;
        $this->authorize('create', SchoolVendor::class);
        SchoolVendor::create([
            'school_id' => $schoolId,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'] ?? null,
            'cell_number' => $validated['cell_number'] ?? null,
        ]);
        return redirect()->route('vendors.index')->with('success', 'Vendor created successfully.');
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVendorRequest $request, string $id)
    {
        $validated = $request->validated();
        $schoolId = Auth::user()->school_id;
        $vendor = SchoolVendor::where('school_id', $schoolId)->findOrFail($id);
        $this->authorize('update', $vendor);
        $vendor->update($validated);
        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schoolId = Auth::user()->school_id;
        $vendor = SchoolVendor::where('school_id', $schoolId)->findOrFail($id);
        $this->authorize('delete', $vendor);
        $vendor->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully.');
    }
}
