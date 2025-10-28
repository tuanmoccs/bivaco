<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\RewardCalculationService;
use App\Services\ContentExtractorService;

class RewardServiceProvider extends ServiceProvider
{
  public function register()
  {
    $this->app->singleton(RewardCalculationService::class, function ($app) {
      return new RewardCalculationService();
    });

    $this->app->singleton(ContentExtractorService::class, function ($app) {
      return new ContentExtractorService();
    });
  }

  public function boot()
  {
    //
  }
}
