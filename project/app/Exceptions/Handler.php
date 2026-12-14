<?php

namespace App\Exceptions;

use App\Support\AppLogger;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    public function report(Throwable $exception): void
    {
        if ($this->shouldReport($exception)) {
            AppLogger::exception($exception);
        }

        parent::report($exception);
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof PostTooLargeException) {
            return redirect()->back()
                ->withInput($request->except('update_file'))
                ->with('error', 'ফাইল সাইজ খুব বড়! সার্ভারের upload_max_filesize ও post_max_size ১ GB (১০২৪ MB) হতে হবে। cPanel MultiPHP INI Editor থেকে এগুলো বাড়িয়ে দিন।');
        }

        return parent::render($request, $exception);
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if ($request->is('admin') || $request->is('admin/*')) {
            return redirect()->guest('/admin/login');
        }

        return redirect()->guest(route('login'));
    }
}
