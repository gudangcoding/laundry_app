<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;

class CashierController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('order.create');
        $branchId = Auth::user()->branch_id;
        $q = trim((string)$request->get('q', ''));
        $customers = Customer::where('branch_id', $branchId)
            ->when($q, function($query) use ($q) {
                $query->where(function($sub) use ($q){
                    $sub->where('name', 'like', "%$q%")
                        ->orWhere('phone', 'like', "%$q%");
                });
            })
            ->orderBy('name')
            ->limit(20)
            ->get();
        return view('admin.cashier.index', compact('customers','q'));
    }
}


