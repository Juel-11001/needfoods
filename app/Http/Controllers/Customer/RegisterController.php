<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/profile';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:customer');
    }
    
    
    
    public function userRegisterForm(){
        
        return view('auth.register');
        
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'numeric','digits:11' ,'unique:users'],
            'password' => ['required', 'string', 'min:4'],
        ]);
        
    }



    public function customerRegister(Request $request){
        
         Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'numeric','digits:11' ,'unique:users'],
            'password' => ['required', 'string', 'min:4'],
        ]);
        
        
        $customer=Customer::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'address' => $request['address'],
            'thana' => $request['thana'],
            'district' => $request['district'],
            'division' => $request['division'],
            'password' => Hash::make($request['password']),
        ]);
        
        Auth::guard('customer')->login($customer);
        
        return redirect()->back()->with('msg-success', 'Registration success');
        
    } 



    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Customer
     */
    protected function create(array $data)
    {
       
        return Customer::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'thana' => $data['thana'],
            'district' => $data['district'],
            'division' => $data['division'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
