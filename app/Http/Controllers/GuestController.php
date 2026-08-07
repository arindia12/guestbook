<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guests = Guest::with('employee')->latest()->get();

        return view('pages.guest.index', compact('guests'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $guest = Guest::with('employee')->findOrFail(decrypt($id));

        return view('pages.guest.show', compact('guest'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $guest = Guest::findOrFail(decrypt($id));
        $guest->delete();

        return redirect()->route('admin.guest.index')->with('success', 'Data tamu berhasil dihapus.');
    }
}