<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

Route::post('/send-photo', function (Request $request) {
    $imageData = $request->input('image');
    $toEmail = 'targetemail@gmail.com'; // ubah ke alamat tujuanmu

    // Simpan foto sementara
    $image = str_replace('data:image/png;base64,', '', $imageData);
    $image = str_replace(' ', '+', $image);
    $imageName = 'capture_' . time() . '.png';
    $path = storage_path('app/public/' . $imageName);
    file_put_contents($path, base64_decode($image));

    // Kirim email dengan lampiran foto
    Mail::raw('Berikut hasil foto Anda dari Photobox!', function ($message) use ($path, $toEmail) {
        $message->to($toEmail)
                ->subject('📸 Hasil Foto Photobox Anda')
                ->attach($path);
    });

    return response()->json(['success' => true, 'message' => 'Foto berhasil dikirim ke email!']);
});


/*
|--------------------------------------------------------------------------
| HALAMAN UMUM (USER)
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('home'));
Route::get('/capture', fn() => view('capture'));

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login', fn() => view('login'))->name('login');

Route::post('/login', function (Request $r) {
    $username = $r->input('username');
    $password = $r->input('password');

    if ($username === 'admin' && $password === '12345') {
        session(['role' => 'admin']);
        return redirect('/admin/dashboard');
    }

    return back()->with('error', 'Username atau password salah!');
});

Route::get('/logout', function () {
    session()->forget('role');
    return redirect('/');
});

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT USER
|--------------------------------------------------------------------------
*/
Route::get('/payment', fn() => view('payment'));

Route::get('/user/login', fn() => view('user.login'))->name('user.login');

Route::post('/user/login', function (Request $r) {
    $username = $r->input('username');
    $password = $r->input('password');

    if ($username === 'user' && $password === '12345') {
        session(['role' => 'user']);
        return redirect('/capture');
    }

    return back()->with('error', 'Username atau password salah!');
});

Route::get('/user/logout', function () {
    session()->forget('role');
    return redirect('/');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (DILINDUNGI MIDDLEWARE)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'));
    Route::get('/statistik', fn() => view('admin.statistik'));
    Route::get('/upload-template', fn() => view('admin.upload-template'));
});
