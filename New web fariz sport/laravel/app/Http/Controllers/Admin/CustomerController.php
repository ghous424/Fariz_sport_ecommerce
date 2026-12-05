<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = User::where('role', 'user')->latest();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(15);
        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function show(string $id)
    {
        $customer = User::where('role', 'user')->with(['addresses', 'orders' => function($q) {
            $q->latest()->take(5);
        }])->withCount('orders')->findOrFail($id);
        
        $totalSpent = $customer->orders()->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed'])->sum('total');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggleActive(string $id)
    {
        $customer = User::where('role', 'user')->findOrFail($id);
        
        // Toggle the active status (block/unblock)
        $customer->forceFill(['is_active' => !$customer->is_active])->save();
        
        $status = $customer->is_active ? 'diaktifkan' : 'diblokir';
        return back()->with('success', "Akun pelanggan berhasil $status.");
    }
}
