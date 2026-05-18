<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIncome
{
    public function handle(Request $request, Closure $next): Response
    {
        $income = $request->input('income');

        if (!is_numeric($income) || $income <= 0) {
            return redirect()->back()
                ->withErrors(['income' => 'Income must be positive and numerical'])
                ->withInput();
        }

        return $next($request);
    }
}