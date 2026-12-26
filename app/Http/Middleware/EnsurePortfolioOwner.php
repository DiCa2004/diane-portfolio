<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $ownerEmail = config('portfolio.owner_email');
        $userEmail = $request->user()?->email;

        if (
            ! is_string($ownerEmail) ||
            trim($ownerEmail) === '' ||
            ! is_string($userEmail) ||
            strcasecmp(trim($userEmail), trim($ownerEmail)) !== 0
        ) {
            abort(403, 'You are not authorized to access the portfolio management area.');
        }

        return $next($request);
    }
}
