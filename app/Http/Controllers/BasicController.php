<?php

namespace App\Http\Controllers;

use App\Http\Requests\BasicRequest;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;

class BasicController extends Controller
{
    public function home()
    {
        if($this->sessionCheck()) return redirect()->route('log');


        return view('layouts.home');
    }
    public function application()
    {
        if($this->sessionCheck()) return redirect()->route('log');


        return view('layouts.application');
    }
    public function view()
    {
        if($this->sessionCheck()) return redirect()->route('log');

        $info = Application::where('id_user', session()->get('id'))
        ->orderBy('id', 'desc')
        ->paginate(3);

        return view('layouts.view', compact('info'));
    }
    public function admin()
    {
        if($this->sessionCheck()) return redirect()->route('log');
        if($this->adminCheck()) return abort(404);

        $info = Application::leftJoin('users', 'applications.id_user', '=', 'users.id')
        ->select(['full_name','phone','email','applications.id as app_id','course','date','payment','type'])
        ->orderBy('app_id', 'desc')
        ->paginate(3);
        return view('layouts.admin', compact('info'));
    }

    public function loguot()
    {
        session()->flush();

        return redirect()->route('log');
    }
    public function log()
    {
        if(!($this->sessionCheck())) return redirect()->route('home');


        return view('login.log');
    }

    public function reg()
    {
        if(!($this->sessionCheck())) return redirect()->route('home');

       
        return view('login.reg');
    }

    public function sessionCheck()
    {
        if (session('id')) {
            return false;
        }
        return true;
    }
    public function adminCheck()
    {
        if (session('admin')==1) {
            return false;
        }
        return true;
    }
}
