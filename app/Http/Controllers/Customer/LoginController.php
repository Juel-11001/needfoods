<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Cart;
use App\Product;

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

    public function userLoginForm()
    {
        return view('front-end.auth.login');
    }
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    


    protected function authenticated(Request $request, $user)
    {
        //
        
    $cartItems=Cart::content();

    foreach ($cartItems as $cartItem) {
    $productId = $cartItem->id;
     $product=Product::find($productId);
    if ($product){
        $cartItem->price =$product->sprice;
    }
    }
        
       if(!$cartItems->isEmpty()){
           
             return redirect()->route('cart');
       }
        
        
        
   
        
    }




    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:customer')->except('logout');
    }
    

    public function logout(){
        Auth::guard('customer')->logout();
        return redirect()->route('user.login.get');
    }

    protected function guard()
    {
        return Auth::guard('customer');
    }
}
