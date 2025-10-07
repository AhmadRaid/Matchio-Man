<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use App\Interfaces\UserRepositoryInterface;
use App\Repositories\UserRepository;
use App\Models\About;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Banner;
use App\Models\Brand;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        // $this->app->bind('path.public', function() {
        //     return base_path('public_html');
        // });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot()
    {
        Paginator::useBootstrap();
        \Carbon\Carbon::setWeekStartsAt(\Carbon\Carbon::SATURDAY);
        view()->composer('*', function ($view) 
        {
            $abouts = About::where('status','show')->when(\Route::currentRouteName() === 'home', function ($query) {
        $query->where('in_home', 'yes'); })->get();
      $privacyExists = \App\Models\Page::where('link', 'privacy-policy')->where('status', 'show')->exists();
      $termExists = \App\Models\Page::where('link', 'term-conditions')->where('status', 'show')->exists();
      $returnExists = \App\Models\Page::where('link', 'return-policy')->where('status', 'show')->exists();
        $home_banners = \App\Models\Banner::pluck('title_'.\App::getLocale());

            $view->with(compact('abouts','privacyExists','termExists','returnExists','home_banners'));

        });   

        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }
        
        // $options = new Options();
        // $options->set('defaultFont', 'amiri');
        // $pdf = new Dompdf($options);
    
        // $fontDir = resource_path('fonts');
        // $fontMetrics = $pdf->getFontMetrics();
    
        // $fontMetrics->registerFontFamily('amiri', [
        //     'normal' => $fontDir . '/Amiri-Regular.ttf',
        // ]);

    }
}
