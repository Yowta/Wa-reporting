<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Models\DailyReportDelivery;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->role === 'owner') {
        return redirect()->route('owner.dashboard');
    }

    return redirect('/admin-dashboard');
})->name('dashboard');
/*
|--------------------------------------------------------------------------
| OWNER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'owner'])->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('owner.dashboard');

    Route::resource(
        'branches',
        BranchController::class
    );

    Route::resource(
        'users',
        UserController::class
    );

    Route::get(
        '/products',
        [ProductController::class, 'index']
    )->name('products.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get(
        '/admin-dashboard',
        [DashboardController::class, 'adminDashboard']
    )->name('admin.dashboard');

    Route::get(
        '/reports-pdf',
        [DailyReportController::class, 'exportPdf']
    )->name('reports.pdf');

    Route::post(
        '/reports/{report}/send-now',
        [DailyReportController::class, 'sendNow']
    )->name('reports.send-now');

    Route::post(
        '/reports/send-month',
        [DailyReportController::class, 'sendMonth']
    )->name('reports.send-month');

    Route::resource(
        'reports',
        DailyReportController::class
    );
});

/*
|--------------------------------------------------------------------------
| SHARED
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

    Route::get('/summary-wa', function () {
        $startDate = request('start_date');
        $endDate = request('end_date');

        $deliveries = DailyReportDelivery::with([
            'report.branch',
            'user',
        ])
            ->when(Auth::user()->role === 'admin', function ($query) {
                $query->whereHas('report', function ($reportQuery) {
                    $reportQuery->where(
                        'branch_id',
                        Auth::user()->branch_id
                    );
                });
            })
            ->when($startDate, function ($query, $startDate) {
                $query->whereHas('report', function ($reportQuery) use ($startDate) {
                    $reportQuery->where('report_date', '>=', $startDate);
                });
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereHas('report', function ($reportQuery) use ($endDate) {
                    $reportQuery->where('report_date', '<=', $endDate);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'summary-wa',
            compact('deliveries')
        );
    })->name('summary-wa');
});
Route::get('/force-logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect('/login');
});

require __DIR__ . '/auth.php';
