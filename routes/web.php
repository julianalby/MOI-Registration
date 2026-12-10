<?php

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// Replace with your real apartment names
$apartments = ['Gading River View', 'Garden Resort Residence', 'French Walk'];

$packages = [
    'home50' => 'Home 50 Mbps - 50 Mbps (Rp 250.000/Bulan)',
    'home75' => 'Home 75 Mbps - 75 Mbps (Rp 300.000/Bulan)',
    'home100' => 'Home 100 Mbps - 100 Mbps (Rp 350.000/Bulan)',
];

/*
| Registration form
*/
Route::redirect('/', '/register');

Route::get('/register', fn () => view('register', ['apartments' => $apartments, 'packages' => $packages]))
    ->name('register');

Route::post('/register', function (Request $request) use ($apartments, $packages) {
    $data = $request->validate([
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'email' => 'required|email|max:255',
        'id_type' => 'required|in:KTP,Passport,Tax_id (NPWP),Kitas',
        'id_number' => 'required|string|max:50',
        'phone' => 'nullable|digits_between:8,15',
        'phone_alt' => 'nullable|digits_between:8,15',
        'affiliator' => 'nullable|in:other',
        'affiliator_name' => 'required_if:affiliator,other|nullable|string|max:100',
        'apartment' => ['required', Rule::in($apartments)],
        'tower' => 'required|string|max:20',
        'floor' => 'required|string|max:10',
        'unit' => 'required|string|max:20',
        'package' => ['required', Rule::in(array_keys($packages))],
        'notes' => 'nullable|string|max:1000',
    ]);

    if (($data['affiliator'] ?? null) !== 'other') {
        $data['affiliator_name'] = null;
    }
    unset($data['affiliator']);

    // Save the full label so old records keep the price they signed up for
    $data['package'] = $packages[$data['package']];

    Registration::create($data);

    return redirect()->route('register')->with('success', 'Registrasi berhasil dikirim.');
})->middleware('throttle:10,1')->name('register.store');

/*
| Admin
*/
Route::get('/admin/login', fn () => Auth::check() ? redirect()->route('admin') : view('admin.login'))
    ->name('login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (! Auth::attempt($credentials)) {
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    $request->session()->regenerate();

    return redirect()->intended('/admin');
})->middleware('throttle:5,1')->name('login.store');

Route::middleware('auth')->group(function () {
    Route::get('/admin', fn () => view('admin.index', [
        'registrations' => Registration::latest()->latest('id')->simplePaginate(20),
        'total' => Registration::count(),
    ]))->name('admin');

    Route::post('/admin/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
