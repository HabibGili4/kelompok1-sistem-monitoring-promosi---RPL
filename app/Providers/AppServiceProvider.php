<?php

namespace App\Providers;

use App\Http\Responses\LoginResponse;
use App\Models\Anggaran;
use App\Models\Campaign;
use App\Models\DokumentasiKegiatan;
use App\Models\Feedback;
use App\Models\KpiParameter;
use App\Models\MatrikIklanHarian;
use App\Observers\AnggaranObserver;
use App\Observers\CampaignObserver;
use App\Observers\DokumentasiKegiatanObserver;
use App\Observers\FeedbackObserver;
use App\Observers\KpiParameterObserver;
use App\Observers\MatrikIklanHarianObserver;
use App\Services\KpiAchievementService;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(KpiAchievementService::class);
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);
    }

    public function boot(): void
    {
        // Auto-register observers for audit trail
        Campaign::observe(CampaignObserver::class);
        MatrikIklanHarian::observe(MatrikIklanHarianObserver::class);
        KpiParameter::observe(KpiParameterObserver::class);
        Anggaran::observe(AnggaranObserver::class);
        DokumentasiKegiatan::observe(DokumentasiKegiatanObserver::class);
        Feedback::observe(FeedbackObserver::class);
    }
}
