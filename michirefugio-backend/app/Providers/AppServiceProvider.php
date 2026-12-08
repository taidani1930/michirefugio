<?php

namespace App\Providers;

use App\Contracts\AdopcionServiceInterface;
use App\Contracts\AdoptanteServiceInterface;
use App\Contracts\EvaluacionHogarServiceInterface;
use App\Contracts\GatoServiceInterface;
use App\Services\AdopcionService;
use App\Services\AdoptanteService;
use App\Services\EvaluacionHogarService;
use App\Services\GatoService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AdoptanteServiceInterface::class, AdoptanteService::class);
        $this->app->bind(EvaluacionHogarServiceInterface::class, EvaluacionHogarService::class);
        $this->app->bind(GatoServiceInterface::class, GatoService::class);
        $this->app->bind(AdopcionServiceInterface::class, AdopcionService::class);
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
