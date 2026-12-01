<?php

use App\Http\Controllers\Admin\OrderDocumentController;
use App\Http\Middleware\ApplyUserLocale;
use App\Models\User;
use App\Support\ImpersonationManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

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

Route::post('/admin/locale', function (Request $request): RedirectResponse {
    $validated = $request->validate([
        'locale' => ['required', 'string', Rule::in(ApplyUserLocale::SUPPORTED_LOCALES)],
    ]);

    $locale = (string) $validated['locale'];
    $request->session()->put('locale', $locale);

    $user = $request->user();
    if ($user instanceof User) {
        $user->forceFill(['locale' => $locale])->saveQuietly();
    }

    return redirect()->back()->withCookie(cookie('app_locale', $locale, 60 * 24 * 365));
})->middleware('web')->name('admin.locale.update');

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/admin/orders/{order}/invoice', [OrderDocumentController::class, 'invoice'])->name('admin.orders.invoice');
    Route::get('/admin/orders/{order}/packing-slip', [OrderDocumentController::class, 'packingSlip'])->name('admin.orders.packing-slip');

    Route::post('/admin/impersonation/stop', function (): RedirectResponse {
        ImpersonationManager::stop();

        return redirect('/admin');
    })->name('impersonation.stop');
});
