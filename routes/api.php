<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Simtabi\Laranail\MimeTypes\Http\Controllers\MimeTypeController;

Route::prefix((string) config('laranail.mime-types.http.prefix'))
    ->middleware((array) config('laranail.mime-types.http.middleware'))
    ->name('laranail-mime-types.')
    ->group(function (): void {
        Route::get('types', [MimeTypeController::class, 'index'])->name('types.index');
        Route::get('types/{type}/{subtype}', [MimeTypeController::class, 'show'])->name('types.show')
            ->where(['type' => '[a-z-]{1,30}', 'subtype' => '[A-Za-z0-9!#$&^_.+-]{1,127}']);
        Route::get('extensions/{extension}', [MimeTypeController::class, 'extension'])->name('extensions.show')
            ->where('extension', '[A-Za-z0-9_.+-]{1,30}');
        Route::get('groups', [MimeTypeController::class, 'groups'])->name('groups');
    });
