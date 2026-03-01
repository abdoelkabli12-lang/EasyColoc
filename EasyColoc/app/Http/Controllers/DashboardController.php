<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Flatshare;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        return view('dashboard.show', [
            'expenses' => Expense::where('user_id', auth()->id())->latest()->take(10)->get(),
            'flatshare' => Flatshare::where('user_id', auth()->id()->get())
        ]);
    }
}
