<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $counts = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'users' => User::count(),
        ];

        return view('admin.dashboard', compact('user', 'counts'));
    }
}
