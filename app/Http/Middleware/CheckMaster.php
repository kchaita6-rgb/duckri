<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use App\Http\Controllers\f_cache;
use App\Http\Controllers\b_dashboardController;

class CheckMaster
{
    protected $b_dashboardController;
    public function __construct(b_dashboardController $b_dashboardController)
    {
        $this->b_dashboardController = $b_dashboardController;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        
        if(session()->has('logined')) {
            
            $loginStatus = session()->get('logined','false');
            $userType = session()->get('user_type');
            if($loginStatus == 'true' && 
                (($userType == 8) || ($userType == 4)) 
                )            
            {                
                
                return $next($request);
            }
        }
        
        return redirect('/backend-login');
    }
}