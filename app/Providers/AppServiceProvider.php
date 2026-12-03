<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        date_default_timezone_set('Asia/Jakarta');
        Carbon::setLocale('id');

        // Pemakaian: @rp($angka) => Rp 350.000
        Blade::directive('rp', fn ($expr) => "<?php echo 'Rp '.number_format((int) ($expr), 0, ',', '.'); ?>");
    }
}
