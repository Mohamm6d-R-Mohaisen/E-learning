<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
    }

    // protected function guard()
    // {
    //     return Auth::guard('student');
    // }

    protected function credentials(Request $request)
    {
        $phone = $this->getPhoneNumber($request->input('phone'));
    
        return [
            'phone_code' => $request->input('phone_code'),
            'phone' => $phone,
            'password' => $request->input('password')
        ];
    }

    protected function validateLogin(Request $request)
    {
        $request->merge(['phone' => $this->convertArNumberToEnNumber($request->phone)]);

        return $request->validate([
            'phone_code' => 'required',
            'phone' => 'required',
            'password' => 'required',
            'mac_id' => 'required',
        ]);
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        // return $this->response_api(false, __('auth.admin.failed'),200);
        return redirect()->back()->withErrors([ __('auth.admin.failed')]);
    }

    public function username()
    {
        return ['phone_code', 'phone'];
    }

    protected function attemptLogin(Request $request)
    {

        return Auth::guard('student')->attempt(
            $this->credentials($request), $request->boolean('remember')
        );
    }
    // public function logout()
    // {
    //     $this->guard()->logout();
    //     return redirect()->route('home');
    // }

    protected function getPhoneNumber($phone)
    {
        $phone = $this->convertArNumberToEnNumber($phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = substr($phone, 1);
        }
        return $phone;
    }

    function convertArNumberToEnNumber($number)
    {
        $arabic_eastern = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
        $arabic_western = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        return str_replace($arabic_eastern, $arabic_western, $number);
    }
}
