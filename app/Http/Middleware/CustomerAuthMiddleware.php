<?php

namespace App\Http\Middleware;

use Closure;
use App\Customer;

class CustomerAuthMiddleware
{
   public function handle($request, Closure $next)
{
    
   
    $token = $request->header('Authorization');
    

    if (!$token || !Customer::where('api_token', hash('sha256', $token))->exists()) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    
    $customer = Customer::where('api_token', hash('sha256', $token))->first();

    if (!$customer) {
            return response()->json(['error' => 'Invalid access token'], 401);
    }
    
     $request->customer = $customer;

    return $next($request);
}

}