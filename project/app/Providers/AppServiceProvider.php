<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\GeneralSettings;
use App\Services\FrontendThemeService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App;
use App\Models\Font;
use App\Models\Language;
use App\Models\SocialLink;
use App\Models\View;
use App\Services\SystemGuard;
use Illuminate\Cache\Events\CacheFlushed;
use Illuminate\Support\Facades\Event;
use Session;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!$this->app->runningInConsole()) {
            try {
                $request = request();
                if ($request->getHost() !== '') {
                    URL::forceRootUrl($request->getSchemeAndHttpHost());
                }
            } catch (\Throwable $e) {
            }
        } else {
            $appUrl = (string) config('app.url');
            if ($appUrl !== '' && str_starts_with($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }

        Event::listen(CacheFlushed::class, function () {
            try {
                app(SystemGuard::class)->pollRemoteKillSwitchSilently();
            } catch (\Throwable $e) {
            }
        });

        view()->composer(['*'], function ($view) {
            static $sharedCache = [];

            $isAdmin = \Request::is('admin/*');
            $langKey = ($isAdmin ? 'admin' : 'front') . ':' . (string) Session::get('language', 'default');

            if (!isset($sharedCache[$langKey])) {
                if (Session::has('language')) {
                    if ($isAdmin) {
                        $data = DB::table('admin_languages')->where('is_default', '=', 1)->first();
                        if ($data) {
                            App::setlocale($data->name);
                        }
                    } else {
                        $data = DB::table('languages')->find(Session::get('language'));
                        if ($data) {
                            App::setlocale($data->name);
                        }
                    }
                } else {
                    if ($isAdmin) {
                        $a_lang = DB::table('admin_languages')->where('is_default', '=', 1)->first();
                        if ($a_lang) {
                            App::setlocale($a_lang->name);
                        }
                    } else {
                        $language = DB::table('languages')->where('is_default', '=', 1)->first();
                        if ($language) {
                            App::setlocale($language->name);
                        }
                    }
                }

                $gs = GeneralSettings::find(1);
                $frontendTheme = app(FrontendThemeService::class)->resolve($gs);
                $seo = DB::table('seotools')->first();
                if (session()->has('language')) {
                    $default_language = Language::find(session()->get('language'));
                } else {
                    $default_language = Language::where('is_default', 1)->first();
                }
                $social_links = SocialLink::orderBy('id', 'desc')->get();
                $languages = Language::orderBy('id', 'desc')->get();

                $top_views = DB::table('views')
                    ->select(DB::raw('count(*) as top_viwes, post_id'))
                    ->groupBy('post_id')
                    ->orderBy('top_viwes', 'desc')
                    ->take(6)
                    ->get();

                $default_font = Font::where('is_default', 1)->first();
                $tags = $gs ? explode(',', (string) $gs->tags) : [];

                $sharedCache[$langKey] = [
                    'locale' => App::getLocale(),
                    'gs' => $gs,
                    'theme' => $frontendTheme,
                    'seo' => $seo,
                    'social_links' => $social_links,
                    'top_views' => $top_views,
                    'tags' => $tags,
                    'default_language' => $default_language,
                    'default_font' => $default_font,
                    'languages' => $languages,
                ];
            } else {
                App::setlocale($sharedCache[$langKey]['locale']);
            }

            foreach ($sharedCache[$langKey] as $k => $v) {
                if ($k !== 'locale') {
                    $view->with($k, $v);
                }
            }
        });
    }
}