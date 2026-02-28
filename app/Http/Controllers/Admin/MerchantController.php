<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function index()
    {
        $merchants = User::where('role', 'merchant')->get();

        return view('admin.manajemen-merchant', compact('merchants'));
    }
}
