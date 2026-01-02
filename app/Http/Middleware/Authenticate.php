<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
//        return $request->expectsJson() ? null : route('login');

        $prefix = $request->segments()[0];

        switch ($prefix){
            case 'admin':
                $prefix = 'admin.';
                break;
            default:
                $prefix = '';
                break;
        }

        return $request->expectsJson() ? null : route($prefix.'login');
    }
}
