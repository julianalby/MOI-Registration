<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Replace with your real apartment names
$apartments = ['Gading River View', 'Garden Resort Residence', 'French Walk'];

$packages = [
    'home50' => 'Home 50 Mbps - 50 Mbps (Rp 250.000/Bulan)',
    'home75' => 'Home 75 Mbps - 75 Mbps (Rp 300.000/Bulan)',
    'home100' => 'Home 100 Mbps - 100 Mbps (Rp 350.000/Bulan)',
];

Route::get('/', fn () => view('register', ['apartments' => $apartments, 'packages' => $packages]));

Route::post('/register', function (Request $request) use ($apartments, $packages) {
    $request->validate([
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'email' => 'required|email',
        'id_type' => 'required|in:KTP,Passport,Tax_id (NPWP),Kitas',
        'id_number' => 'required|string|max:50',
        'phone' => 'nullable|digits_between:8,15',
        'phone_alt' => 'nullable|digits_between:8,15',
        'affiliator' => 'nullable|in:other',
        'affiliator_name' => 'required_if:affiliator,other|nullable|string|max:100',
        'apartment' => ['required', \Illuminate\Validation\Rule::in($apartments)],
        'tower' => 'required|string|max:20',
        'floor' => 'required|string|max:10',
        'unit' => 'required|string|max:20',
        'package' => ['required', \Illuminate\Validation\Rule::in(array_keys($packages))],
        'notes' => 'nullable|string|max:1000',
    ]);

    // Nothing is saved yet: add your database insert here
    return back()->with('success', 'Data registrasi valid (belum disimpan).');
})->name('register.store');
