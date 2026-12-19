<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

$sigiUser = function (Request $request) {
    return $request->session()->get('sigi_user_id')
        ? User::find($request->session()->get('sigi_user_id'))
        : null;
};

Route::view('/', 'landing')->name('landing');
Route::view('/public-education', 'public-education')->name('public.education');
Route::get('/auth', fn () => view('auth'))->name('auth');

Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'role' => 'required|string',
        'privacy_consent' => 'accepted',
    ]);
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => $data['role'],
        'privacy_consent' => true,
    ]);
    $request->session()->put('sigi_user_id', $user->id);
    return redirect('/home');
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    $user = User::where('email', $credentials['email'])->first();
    if (! $user || ! Hash::check($credentials['password'], $user->password)) {
        return back()->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }
    $request->session()->put('sigi_user_id', $user->id);
    return redirect('/home');
});

Route::post('/logout', function (Request $request) {
    $request->session()->forget('sigi_user_id');
    return redirect('/');
})->name('logout');

Route::get('/home', function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    if (! $user) return redirect('/auth');

    return match ($user->role) {
        'Pendamping Disabilitas' => redirect('/home/caregiver'),
        'Dokter Perintis' => redirect('/home/doctor'),
        default => redirect('/home/user'),
    };
})->name('home');

Route::get('/home/user', function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    if (! $user) return redirect('/auth');
    if ($user->role !== 'Pengguna Umum') return redirect('/home');
    return view('home-user', compact('user'));
})->name('home.user');

Route::get('/home/caregiver', function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    if (! $user) return redirect('/auth');
    if ($user->role !== 'Pendamping Disabilitas') return redirect('/home');
    return view('home-caregiver', compact('user'));
})->name('home.caregiver');

Route::get('/home/doctor', function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    if (! $user) return redirect('/auth');
    if ($user->role !== 'Dokter Perintis') return redirect('/home');
    return view('home-doctor', compact('user'));
})->name('home.doctor');

Route::middleware([])->group(function () {
    Route::view('/onboarding', 'onboarding');
    Route::view('/questionnaire', 'questionnaire');
    Route::view('/scanner', 'scanner');
    Route::view('/mapping', 'mapping');
    Route::view('/education', 'education');
    Route::view('/progress', 'progress');
    Route::view('/medical-record', 'medical-record');
    Route::view('/medical-record/profiles', 'medical-profiles');
    Route::view('/shop', 'shop');
    Route::view('/notifications', 'notifications');
    Route::view('/profile', 'profile');
    Route::view('/support', 'support');
    Route::view('/admin', 'admin');
});

Route::view('/checkout', 'checkout');
Route::view('/payment', 'payment');
Route::view('/orders', 'orders');
Route::view('/orders/{id}/track', 'order-track');

$adminSections = [
    'users' => 'Manajemen Pengguna & Peran',
    'devices' => 'Monitoring Perangkat IoT',
    'scans' => 'Monitoring Hasil Scan & Validasi AI',
    'education' => 'CMS Dental Edukasi',
    'questionnaire' => 'Manajemen Kuisioner',
    'reminders' => 'Otomasi & Log Pengingat Email H+3',
    'analytics' => 'Analitik Dampak Kesehatan',
    'audit-logs' => 'Log Aktivitas & Keamanan',
    'support' => 'Pusat Bantuan',
    'accessibility' => 'Aksesibilitas & Bahasa',
    'ai-dataset' => 'Dataset & Pelatihan Ulang AI',
    'pages' => 'CMS Halaman Publik',
    'notifications' => 'Pengumuman & Notifikasi',
    'backup' => 'Backup & Ekspor Data',
];

foreach ($adminSections as $slug => $title) {
    Route::get("/admin/$slug", fn () => view('admin-section', [
        'title' => $title,
        'slug' => $slug,
        'sections' => $adminSections,
    ]));
}
