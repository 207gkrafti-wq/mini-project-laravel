<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicRequest;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\LogRequest;
use App\Http\Requests\RegRequest;
use App\Models\Application;
use App\Models\Comment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FormController extends Controller
{
    public function reg(RegRequest $request)
    {
        if (!($this->sessionCheck()))
            return redirect()->route('home');

        $reg = new User();
        $reg->login = $request->input('login');
        $reg->password = Hash::make($request->input('password'));
        $reg->full_name = $request->input('full_name');
        $reg->phone = $request->input('phone');
        $reg->email = $request->input('email');
        if ($reg->save()) {
            session()->flash('flashOk', 'Регистрация прошла успешна');
        }
        return redirect()->route('log')->withInput();
    }
    public function log(LogRequest $request)
    {
        if (!($this->sessionCheck()))
            return redirect()->route('home');

        $user = User::where('login', $request->login)->first();
        if (!Hash::check($request->password, $user->password)) {
            session()->flash('flashErr', 'Неправильный логин или пароль');
            return redirect()->route('log')->withInput();
        }
        session()->put('id',$user->id);
        session()->put('login',$user->login);
        session()->put('email',$user->email);
        session()->put('phone',$user->phone);
        session()->put('full_name',$user->full_name);
        session()->put('admin',$user->admin);
        return redirect()->route('home');
    }

    public function application(ApplicRequest $request)
    {
        if($this->sessionCheck()) return redirect()->route('log');
        if (Application::where('id_user', session()->get('id'))->exists()) {
            session()->flash('flashErr', 'Заявка уже оставлена!');
            return redirect()->route('application')->withInput();
        }
        $app = new Application();
        $app->id_user = session('id');
        $app->course = $request->course;
        $app->date = $request->date;
        $app->payment = $request->payment;
        $app->type = 1;
        
        if ($app->save()) {
            session()->flash('flashOk', 'Заявка отправлена');
        }

        return redirect()->route('application')->withInput();
    }
    public function comment(CommentRequest $request)
    {
        if($this->sessionCheck()) return redirect()->route('log');

        $comment = new Comment();
        $comment->id_user = session('id');
        $comment->comment = $request->comment;
        
        if ($comment->save()) {
            session()->flash('flashOk', 'Отзыв оставлен');
        }

        return redirect()->route('view');
    }

    public function admin(Request $request)
    {
        if($this->sessionCheck()) return redirect()->route('log');
        if($this->adminCheck()) return abort(404);

        $upd = Application::findOrFail($request->app_id);
        $upd->type = $request->type;
        if ($upd->save()) {
            session()->flash('flashOk', 'Заявка обновлена');
        }
        return redirect()->route('admin');
    }
    public function adminCheck()
    {
        if (session('admin')==1) {
            return false;
        }
        return true;
    }
    public function sessionCheck()
    {
        if (session('id')) {
            return false;
        }
        return true;
    }
}
