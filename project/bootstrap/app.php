<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
    dirname(__DIR__)
);

$app->usePublicPath(dirname(base_path()));

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

$isVercel = isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL') !== false;

if ($isVercel) {
    $tmpStorage = '/tmp/storage';
    foreach ([
        $tmpStorage . '/app/public',
        $tmpStorage . '/framework/cache/data',
        $tmpStorage . '/framework/sessions',
        $tmpStorage . '/framework/views',
        $tmpStorage . '/logs',
    ] as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    $bundledHome = __DIR__ . '/../storage/app/inqord-home.json';
    $tmpHome = $tmpStorage . '/app/inqord-home.json';
    if (is_file($bundledHome) && (! is_file($tmpHome) || @filemtime($bundledHome) > @filemtime($tmpHome))) {
        @copy($bundledHome, $tmpHome);
    }

    $app->useStoragePath($tmpStorage);
    $app->useEnvironmentPath($tmpStorage);
} else {
    // markury .env থাকলে সেটা, না থাকলে project/.env (cPanel deploy)
    $markuryEnv = realpath(__DIR__.'/../vendor/markury/src/');
    if ($markuryEnv !== false && is_file($markuryEnv.'/.env')) {
        $app->useEnvironmentPath($markuryEnv);
    }
}

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instancesd('contact');
| from the actual running of the application and sending responses.
|
*/

return $app;
