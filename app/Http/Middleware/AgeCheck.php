<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgeCheck
{
   
    public function handle(Request $request, Closure $next): Response
    {
       if($request->age < 18){
           die("Sorry you can not visit this site") ; 
       }

        return $next($request);
    }
}
