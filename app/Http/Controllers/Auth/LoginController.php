<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    
    public function login(Request $request)
  {
    $validate = $this->validateData($request->all());

    if ($validate->fails()) {
      return redirect('login')
      ->withErrors($validate)
      ->withInput();
    }else{
      $credentials = $request->only('email','phone','password');
      if (Auth::attempt($credentials)) {
        return redirect()->route('enter');
      }else{
        return redirect('login')->withErrors(['loginfail' => 'Ошибка при входе']);
      }
    }
  }

  public function validateData($data)
  {
    $rulse = [
      'email' => 'email|max:50|min:5',
      'phone' => 'phone|min:8|max:14',
      'password' => 'required|min:8'
    ];

    $msg = [
      'password.required' => 'Поле обязательно для заполнения.',
      'email.email' => 'Введено некорректное название эл.почты',
      'min' => 'Минимальное количество символов :min',
      'max' => 'Максимальное количество символов :max',

    ];

    return Validator::make($data,$rulse,$msg);
  }
    
}
