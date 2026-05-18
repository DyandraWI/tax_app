<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaxController extends Controller
{
    public function index()
    {
        return view('calculate');
    }

    public function calculate(Request $request)
    {
        $income = $request->input('income');

        $taxRate = DB::table('tax_rates')
            ->where('income_from', '<=', $income)
            ->where('income_to', '>', $income)
            ->first();

        $tax = $income * ($taxRate->percentage / 100);

        return view('calculate', [
            'tax'    => $tax,
            'income' => $income,
        ]);
    }
}