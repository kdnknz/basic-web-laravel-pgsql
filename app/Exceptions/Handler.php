<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Spatie\Permission\Exceptions\UnauthorizedException; // pastikan ini di-import
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }


    public function render($request, Throwable $exception)
    {
        //handle bila kena exception diarahin ke url sebelumnya dan dikasih notif error sesuai terdeteksi sebagai error apa, misalnya di class UnauthorizedException
        if ($exception instanceof UnauthorizedException) {
            //saat gapunya akses ke permissiion yg dituju
            // return Redirect::route('home.index')->with('info', $exception->getMessage());
            return redirect()->back()->with('error', $exception->getMessage());
            //nanti ditangkep di base_view yg bagian @include('layouts.partials.messages')
        }

        if ($exception instanceof ModelNotFoundException) {
            //saat manggil fungsion findOrFail biasanya
            return redirect()->back()->with('error', 'Data not found !');
        }

        return parent::render($request, $exception);
    }
}
