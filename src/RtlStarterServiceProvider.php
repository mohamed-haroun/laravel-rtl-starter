<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

final class RtlStarterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/rtl-starter.php', 'rtl-starter');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'rtl');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'rtl');

        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'rtl');

        Blade::directive('dir', fn () => "<?php echo \\MohamedHaroun\\RtlStarter\\Direction::dir(app()->getLocale()); ?>");

        $this->publishes([
            __DIR__.'/../config/rtl-starter.php' => config_path('rtl-starter.php'),
        ], 'rtl-starter-config');

        $this->publishes([
            __DIR__.'/../resources/lang/ar' => lang_path('ar'),
        ], 'rtl-starter-lang');
    }
}
