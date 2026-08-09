<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Guest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the guest form (public homepage).
     */
    public function index()
    {
        $employees = Employee::all();

        return view('home', compact('employees'));
    }

    /**
     * Store a new guest entry from the public form.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:128',
            'telp' => 'required|string|max:16',
            'email' => 'required|string|email|max:128',
            'asal_instansi' => 'required|string|max:128',
            'alamat' => 'required|string',
            'karyawan_id' => 'required|exists:employees,id',
            'keperluan' => 'required|string',
        ]);

        Guest::create($request->only([
            'nama', 'telp', 'email', 'asal_instansi', 'alamat', 'karyawan_id', 'keperluan',
        ]));

        return redirect()->route('home')->with('success', 'Terima kasih! Data kunjungan Anda telah tersimpan.');
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        return view('pages.home.index');
    }
}