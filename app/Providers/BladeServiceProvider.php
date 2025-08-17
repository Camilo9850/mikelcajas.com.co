<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Directiva para FontAwesome
        Blade::directive('fontawesome', function () {
            return '<?php echo fontawesome_css(); ?>';
        });

        // Directiva para assets con versión
        Blade::directive('assetv', function ($expression) {
            return "<?php echo asset_version($expression); ?>";
        });

        // Directiva para iconos FontAwesome
        Blade::directive('icon', function ($expression) {
            $parts = explode(',', str_replace(['(', ')', '"', "'"], '', $expression));
            $icon = trim($parts[0]);
            $class = isset($parts[1]) ? trim($parts[1]) : '';

            return "<?php echo '<i class=\"fas fa-{$icon} {$class}\"></i>'; ?>";
        });
    }
}
