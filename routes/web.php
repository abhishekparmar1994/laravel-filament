<?php

use App\Http\Controllers\Admin\OrderDocumentController;
use App\Support\ImpersonationManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (): RedirectResponse => redirect('/admin'));

$swaggerMiddleware = app()->environment(['local', 'testing']) ? ['web'] : ['web', 'auth'];

Route::middleware($swaggerMiddleware)->group(function (): void {
    Route::view('/swagger', 'swagger')->name('swagger.ui');

    Route::get('/swagger.json', function (): Response {
        $path = base_path('swagger.json');
        abort_unless(is_file($path), 404);

        return response((string) file_get_contents($path), 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    })->name('swagger.spec');
});

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/admin/orders/{order}/invoice', [OrderDocumentController::class, 'invoice'])->name('admin.orders.invoice');
    Route::get('/admin/orders/{order}/packing-slip', [OrderDocumentController::class, 'packingSlip'])->name('admin.orders.packing-slip');

    Route::post('/admin/impersonation/stop', function (): RedirectResponse {
        ImpersonationManager::stop();

        return redirect('/admin');
    })->name('impersonation.stop');
});
