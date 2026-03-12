<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use App\Models\UserClient;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    function __construct()
    {
        $this->middleware(function ($request, $next) {
            $logged = Auth::user();
            if ($logged) {

                //buat di kontroler
                $this->logged_user_id = $logged->id;
                $this->logged_username = $logged->username;
                $this->logged_name = $logged->fullname;
                $this->logged_email = $logged->email;
                $this->f_need_change_password = $logged->f_need_change_password; //flagging need change password
                $this->logged_role_id = 0;
                $this->logged_role_name = '';
                //buat di view
                View::share('logged_user_id', $this->logged_user_id);
                View::share('logged_username', $this->logged_username);
                View::share('logged_name', $this->logged_name);
                View::share('logged_email', $this->logged_email);
                View::share('f_need_change_password', $this->f_need_change_password);
                //kalo abis di reset password paksa buat bikin password baru
                if ($this->f_need_change_password && $this->f_need_change_password != '' && !in_array(request()->route()->getName(), array('logout.perform', 'users.change-password', 'users.store'))) {
                    return redirect()->route('users.change-password', $this->logged_user_id);
                }

                View::share(
                    'select_clients',
                    UserClient::where('users_clients.user_id', $this->logged_user_id)
                        ->join('m_clients', 'users_clients.client_id', '=', 'm_clients.id')
                        ->select('m_clients.id', 'm_clients.name')
                        ->get()
                );


                $saldo = 0;
                $client_name = '';

                if (session('client_selected')) {
                    $client = Client::select('balance', 'name')
                        ->where('id', session('client_selected'))
                        ->first();

                    if ($client) {
                        $saldo = number_format($client->balance, 0, ',', '.');
                        $client_name = $client->name;
                    }
                }

                View::share('saldo', $saldo);
                View::share('client_name', $client_name);

                $menusRaw = DB::select("
                                        SELECT replace(replace(e.name, '.index', ''), 'reports.', '') AS menus
                                        FROM users a
                                        JOIN model_has_roles b ON b.model_id = a.id AND b.model_type = 'App\Models\User'
                                        JOIN roles c ON c.id = b.role_id
                                        JOIN role_has_permissions d ON d.role_id = c.id
                                        JOIN permissions e ON e.id = d.permission_id
                                        WHERE a.id = " . $logged->id . " AND (e.name ILIKE '%.index' or e.name ILIKE '%reports%')
                                    ");

                // Ubah dari array of stdClass jadi array biasa
                $menus = array_map(fn($row) => $row->menus, $menusRaw);
                View::share('menus', $menus);
                // echo '<pre>';
                // print_r($menus);
                // exit;

                if ($logged->roles->pluck('name')->toArray()) {
                    $this->logged_role_id = ucwords($logged->roles->pluck('id')->toArray()[0]);
                    $this->logged_role_name = ucwords($logged->roles->pluck('name')->toArray()[0]);
                    View::share('logged_role_id', $this->logged_role_id);
                    View::share('logged_role_name', $this->logged_role_name);
                } else {
                    //kalo tidak punya peran/roles dipaksa logout
                    Session::flush();
                    Auth::logout();
                    return redirect('login')->with('noready', 'Peran (roles) pengguna belum ditentukan! silahkan hubungi administrator')->with('username', $logged->username);
                }
            }

            return $next($request);
        });
    }

    public function getPrmGlobal($key)
    {
        $result = DB::selectOne("SELECT value FROM m_parameter_globals WHERE UPPER(TRIM(key)) = UPPER(TRIM(?))", [$key]);
        return $result->value ?? null;
    }
}
