
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EditeurController;
use App\Http\Controllers\RevueController;

Route::get('/', function () {
    return redirect()->route('editeurs.index');
});

Route::resource('editeurs', EditeurController::class);

Route::resource('revues', RevueController::class);
