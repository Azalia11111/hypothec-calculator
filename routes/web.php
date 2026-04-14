<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CalculatorController;
use App\Http\Controllers\Admin\CalculatorAdminController;

Route::get('/', [CalculatorController::class,'index'])->name('calc.index');
Route::post('/calculate', [CalculatorController::class,'calculate'])->name('calc.calculate');

require __DIR__.'/auth.php'; 

Route::prefix('admin')->name('admin.')->group(function () { 

    
    Route::get('/calculators', [CalculatorAdminController::class, 'index'])->name('calculators.index');

   
    Route::get('/calculators/create', [CalculatorAdminController::class, 'create'])->name('calculators.create');

   
    Route::post('/calculators', [CalculatorAdminController::class, 'store'])->name('calculators.store');

  
    Route::get('/calculators/{calculator}/edit', [CalculatorAdminController::class, 'edit'])->name('calculators.edit');

   
    Route::put('/calculators/{calculator}', [CalculatorAdminController::class, 'update'])->name('calculators.update');

    
    Route::delete('/calculators/{calculator}', [CalculatorAdminController::class, 'destroy'])->name('calculators.destroy');

  
    
    Route::get('/calculations', [CalculatorAdminController::class, 'calculations'])->name('calculations.index');

    
    Route::get('/calculations/export', [CalculatorAdminController::class, 'exportCsv'])->name('calculations.export');

    

});