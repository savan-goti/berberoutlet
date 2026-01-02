<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::all()->count();
        $totalUsers = User::all()->count();
        $data = [
            'totalOrders' => $totalOrders,
            'totalUsers' => $totalUsers,
        ];

        return view('admin.dashboard.index',$data);
    }
}
