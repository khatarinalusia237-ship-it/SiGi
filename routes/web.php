<?php

use App\Models\User;
use App\Models\ScanRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

$sigiUser = function (Request $request) {
    return $request->session()->get('sigi_user_id')
        ? User::find($request->session()->get('sigi_user_id'))
        : null;
};

$adminGuard = function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    return $user && $user->role === 'Admin' ? null : redirect('/auth');
};

$caregiverGuard = function (Request $request) use ($sigiUser) {
    $user = $sigiUser($request);
    return $user && in_array($user->role, ['Pendamping Disabilitas', 'Admin'], true) ? null : redirect('/auth');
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

Route::middleware([])->group(function () use ($adminGuard) {
    Route::view('/onboarding', 'onboarding');
    Route::view('/questionnaire', 'questionnaire');
    Route::view('/scanner', 'scanner');
    Route::view('/mapping', 'mapping');
    Route::view('/education', 'education');
    Route::view('/progress', 'progress');
    Route::view('/shop', 'shop');
    Route::view('/notifications', 'notifications');
    Route::view('/profile', 'profile');
    Route::view('/support', 'support');
    Route::get('/admin', function (Request $request) use ($adminGuard) {
        if ($guard = $adminGuard($request)) return $guard;
        return view('admin');
    });
});

foreach ([
    '/medical-record' => 'medical-record',
    '/medical-record/profiles' => 'medical-profiles',
    '/medical-record/scans' => 'medical-scans',
    '/medical-record/habits' => 'medical-habits',
    '/medical-record/education' => 'medical-education',
    '/medical-record/reports' => 'medical-reports',
    '/medical-record/privacy' => 'medical-privacy',
] as $path => $view) {
    Route::get($path, function (Request $request) use ($caregiverGuard, $view) {
        if ($guard = $caregiverGuard($request)) return $guard;
        return view($view);
    });
}

Route::view('/checkout', 'checkout');
Route::view('/payment', 'payment');
Route::view('/orders', 'orders');
Route::view('/orders/{id}/track', 'order-track');

Route::get('/admin/scans/create', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-scan-form', ['scan' => null]);
});
Route::get('/admin/scans', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    $scans = ScanRecord::latest()->get();
    $title = 'Monitoring Hasil Scan & Validasi AI';
    $slug = 'scans';
    $sections = $GLOBALS['adminSections'] ?? [];
    return view('admin-scans', compact('scans', 'title', 'slug', 'sections'));
});
Route::get('/admin/scans/{scan}', function (Request $request, ScanRecord $scan) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-scan-show', compact('scan'));
});
Route::get('/admin/scans/{scan}/edit', function (Request $request, ScanRecord $scan) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-scan-form', compact('scan'));
});
Route::post('/admin/scans', function (Request $request) {
    $user = session('sigi_user_id') ? User::find(session('sigi_user_id')) : null;
    if (! $user || $user->role !== 'Admin') return redirect('/auth');
    $data = $request->validate([
        'anonymous_id' => 'required|string|max:30|unique:scan_records,anonymous_id',
        'profile_code' => 'nullable|string|max:30',
        'profile_label' => 'nullable|string|max:100',
        'process_seconds' => 'required|numeric|min:0|max:999',
        'plaque' => 'required|integer|min:0|max:100',
        'debris' => 'required|integer|min:0|max:100',
        'gingiva' => 'required|integer|min:0|max:100',
        'quality' => 'required|string|max:50',
        'status' => 'required|string|max:50',
        'note' => 'nullable|string|max:1000',
    ]);
    ScanRecord::create($data);
    return redirect('/admin/scans')->with('success', 'Monitoring scan berhasil ditambahkan.');
});
Route::put('/admin/scans/{scan}', function (Request $request, ScanRecord $scan) {
    $user = session('sigi_user_id') ? User::find(session('sigi_user_id')) : null;
    if (! $user || $user->role !== 'Admin') return redirect('/auth');
    $data = $request->validate([
        'anonymous_id' => 'required|string|max:30|unique:scan_records,anonymous_id,' . $scan->id,
        'profile_code' => 'nullable|string|max:30',
        'profile_label' => 'nullable|string|max:100',
        'process_seconds' => 'required|numeric|min:0|max:999',
        'plaque' => 'required|integer|min:0|max:100',
        'debris' => 'required|integer|min:0|max:100',
        'gingiva' => 'required|integer|min:0|max:100',
        'quality' => 'required|string|max:50',
        'status' => 'required|string|max:50',
        'note' => 'nullable|string|max:1000',
    ]);
    $scan->update($data);
    return redirect('/admin/scans')->with('success', 'Monitoring scan berhasil diperbarui.');
});
Route::delete('/admin/scans/{scan}', function (ScanRecord $scan) {
    $user = session('sigi_user_id') ? User::find(session('sigi_user_id')) : null;
    if (! $user || $user->role !== 'Admin') return redirect('/auth');
    $scan->delete();
    return redirect('/admin/scans')->with('success', 'Monitoring scan berhasil dihapus.');
});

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
    if ($slug === 'scans') {
        continue;
    }
    Route::get("/admin/$slug", function (Request $request) use ($slug, $title, $adminSections, $adminGuard) {
        if ($guard = $adminGuard($request)) return $guard;
        return view('admin-section', ['title' => $title, 'slug' => $slug, 'sections' => $adminSections]);
    });
}

Route::get('/admin/orders', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-commerce', ['slug' => 'orders', 'title' => 'Pemesanan & Pengiriman Alat SiGi']);
});
Route::get('/admin/products', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-commerce', ['slug' => 'products', 'title' => 'Produk, Kategori & Persediaan Stok']);
});
Route::get('/admin/refunds', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-commerce', ['slug' => 'refunds', 'title' => 'Pengembalian Dana & Ulasan Produk']);
});
Route::get('/admin/promotions', function (Request $request) use ($adminGuard) {
    if ($guard = $adminGuard($request)) return $guard;
    return view('admin-commerce', ['slug' => 'promotions', 'title' => 'Banner Promosi & Laporan Penjualan']);
});
