<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientVehicleController;


Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('home');
    
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/search', [ClientController::class, 'search'])->name('search');
        Route::get('/{client}', [ClientController::class, 'show'])->name('show');
        Route::get('/{client}/vehicles/search', [ClientController::class, 'searchVehicles'])->name('vehicles.search');

        Route::post('/create', [ClientController::class, 'store'])->name('store');
        Route::post('/{client}/vehicles/create', [ClientController::class, 'storeVehicle'])->name('vehicles.store');
    });


    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/search', [\App\Http\Controllers\EmployeeController::class, 'search'])->name('search');
    });

    Route::prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', [ClientVehicleController::class, 'index'])->name('index');
        Route::get('/{clientVehicle}', [ClientVehicleController::class, 'show'])->name('show');
    });

    Route::prefix('work-orders')->name('work-orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\WorkOrderController::class, 'index'])->name('index');
        Route::get('/{workOrder}', [\App\Http\Controllers\WorkOrderController::class, 'show'])->name('show');
        Route::get('/{workOrder}/pdf/{action?}', [\App\Http\Controllers\WorkOrderController::class, 'pdf'])
            ->name('work-orders.pdf')
            ->where('action', 'stream|download');

        Route::post('/create', [\App\Http\Controllers\WorkOrderController::class, 'create'])->name('create');
        Route::post('/{workOrder}/employees/add', [\App\Http\Controllers\WorkOrderController::class, 'addEmployee'])->name('employees.store');
        Route::post('/{workOrder}/items/add', [\App\Http\Controllers\WorkOrderController::class, 'addItem'])->name('items.store');
        Route::post('/{workOrder}/start', [\App\Http\Controllers\WorkOrderController::class, 'startOrder'])->name('start');
        Route::post('/{workOrder}/finish', [\App\Http\Controllers\WorkOrderController::class, 'finishOrder'])->name('finish');
        Route::post('/{workOrder}/cancel', [\App\Http\Controllers\WorkOrderController::class, 'cancelOrder'])->name('cancel');
        Route::post('/{workOrder}/diagnosis', [\App\Http\Controllers\WorkOrderController::class, 'addDiagnosis'])->name('diagnosis.store');
        Route::post('/{workOrder}/priority', [\App\Http\Controllers\WorkOrderController::class, 'updatePriority'])->name('priority.update');
        Route::post('/{workOrder}/photos', [\App\Http\Controllers\WorkOrderController::class, 'addPhoto'])->name('photos.store');
    });

    Route::prefix('media')->name('media.')->group(function () {
        Route::get('/{media}/{conversion?}', [\App\Http\Controllers\MediaController::class, 'show'])->name('show');
        Route::get('/{media}/download', [\App\Http\Controllers\MediaController::class, 'download'])->name('download');
    });

    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProductVariantController::class, 'index'])->name('index');
        Route::get('/search', [\App\Http\Controllers\ProductVariantController::class, 'search'])->name('search');
        Route::get('/searchParent', [\App\Http\Controllers\ProductVariantController::class, 'searchParent'])->name('searchParent');
    });

    Route::prefix('quotations')->name('quotations.')->group(function () {
        Route::get('/', [\App\Http\Controllers\QuotationController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\QuotationController::class, 'create'])->name('create');
        Route::get('/{quotation}', [\App\Http\Controllers\QuotationController::class, 'show'])->name('show');
        Route::get('/{quotation}/pdf/{action?}', [\App\Http\Controllers\QuotationController::class, 'pdf'])
            ->name('quotations.pdf')
            ->where('action', 'stream|download');

        Route::post('/create', [\App\Http\Controllers\QuotationController::class, 'store'])->name('store');
        Route::post('/{quotation}/approve', [\App\Http\Controllers\QuotationController::class, 'approve'])->name('approve');
    });
});

require __DIR__.'/settings.php';
