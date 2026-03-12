<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckClientSession
{
    public function handle(Request $request, Closure $next)
    {
        //route yg boleh tanpa session client
        $allowedRoutes = [
            'home.index',
            'logout.perform',
            'login.perform',
            'login',
            'change.client', // endpoint AJAX
        ];

        $allowedModules = [
            'permissions',
            'roles',
            'users',
            'categories',
            'parameter_globals',
            'clients'
        ];

        // if (!session()->has('client_selected') && !in_array($request->route()->getName(), $allowedRoutes)) {
        $routeName = $request->route()->getName();
        if (
            !session()->has('client_selected') &&
            !in_array($routeName, $allowedRoutes) &&
            !collect($allowedModules)->contains(fn($module) => str_contains($routeName, $module))
        ) {
            return redirect()->route('home.index')->with('info', 'Please select a client first !');
        }

        return $next($request);
    }
}
