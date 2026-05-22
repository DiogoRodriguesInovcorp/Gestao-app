Route::middleware(['auth:sanctum', 'api.tenant'])->group(function () {

    Route::get('/me/tenant', function () {
        return [
            'tenant' => app('currentTenant'),
        ];
    });

});
