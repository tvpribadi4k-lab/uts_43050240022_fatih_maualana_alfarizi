<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEkstrakurikulerRequest;
use App\Http\Requests\UpdateEkstrakurikulerRequest;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $ekstrakurikulers = Ekstrakurikuler::all();
        return view('ekstrakurikulers.index', compact('ekstrakurikulers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('ekstrakurikulers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEkstrakurikulerRequest $request): RedirectResponse
    {
        Ekstrakurikuler::create($request->validated());

        return redirect()->route('ekstrakurikulers.index')
            ->with('success', 'Data ekstrakurikuler berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ekstrakurikuler $ekstrakurikuler): View
    {
        return view('ekstrakurikulers.show', compact('ekstrakurikuler'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler): View
    {
        return view('ekstrakurikulers.edit', compact('ekstrakurikuler'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $ekstrakurikuler->update($request->validated());

        return redirect()->route('ekstrakurikulers.index')
            ->with('success', 'Data ekstrakurikuler berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $ekstrakurikuler->delete();

        return redirect()->route('ekstrakurikulers.index')
            ->with('success', 'Data ekstrakurikuler berhasil dihapus.');
    }
}

