<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class UserController extends Controller
{
    public function dashboard()
    {
        $categories = Category::all();
        return view('user.dashboard', compact('categories'));
    }
}
