<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Driver;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('order.view');
        $orders = Order::with(['customer'])
            ->where('branch_id', Auth::user()->branch_id)
            ->orderByDesc('id')
            ->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $this->authorize('order.create');
        $branchId = Auth::user()->branch_id;
        if (!$branchId) {
            return redirect()->route('orders.index')->with('error', 'User belum terhubung ke cabang. Set "branch_id" pada user terlebih dahulu.');
        }
        $customers = Customer::where('branch_id', $branchId)->orderBy('name')->get();
        $products = Product::with(['branches' => function($q) use ($branchId) {
            $q->where('branches.id', $branchId);
        }])->where('is_active', true)->orderBy('name')->get();
        $selectedCustomerId = $request->integer('customer_id');
        return view('admin.orders.create', compact('customers', 'products', 'branchId', 'selectedCustomerId'));
    }

    public function store(Request $request)
    {
        $this->authorize('order.create');
        $branchId = Auth::user()->branch_id;
        if (!$branchId) {
            return back()->withInput()->with('error', 'User belum terhubung ke cabang. Set cabang di Profil terlebih dahulu.');
        }
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_type' => 'required|in:pickup_delivery,drop_off',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'pickup_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        // Pastikan customer sesuai cabang
        $customerBranchId = Customer::where('id', $validated['customer_id'])->value('branch_id');
        if ((int)$customerBranchId !== (int)$branchId) {
            return back()->withInput()->with('error', 'Pelanggan tidak berasal dari cabang yang sama.');
        }

        // Build order number simple example
        $orderNumber = 'ORD-' . date('Ymd-His');

        $order = Order::create([
            'order_number' => $orderNumber,
            'branch_id' => $branchId,
            'customer_id' => $validated['customer_id'],
            'created_by' => Auth::id(),
            'service_type' => $validated['service_type'],
            'status' => 'pending',
            'pickup_at' => $validated['pickup_at'] ?? null,
            'subtotal' => 0,
            'discount' => 0,
            'delivery_fee' => 0,
            'tax' => 0,
            'total' => 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $product = Product::with(['branches' => function($q) use ($branchId) {
                $q->where('branches.id', $branchId);
            }])->findOrFail($item['product_id']);

            $branchPrice = optional($product->branches->first())->pivot->price;
            $unitPrice = $branchPrice ?? $product->base_price;
            $lineTotal = $unitPrice * (float)$item['quantity'];

            $order->items()->create([
                'product_id' => $product->id,
                'branch_id' => $branchId,
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'discount' => 0,
                'total_price' => $lineTotal,
            ]);

            $subtotal += $lineTotal;
        }

        $order->update([
            'subtotal' => $subtotal,
            'total' => $subtotal, // no discount/tax for now
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil dibuat');
    }

    public function show(Order $order)
    {
        $this->authorize('order.view');
        $this->authorize('order.view');
        $this->authorize('order.view');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $order->load(['customer', 'items.product', 'payments', 'assignedDriver']);
        $drivers = Driver::where('branch_id', Auth::user()->branch_id)->where('is_active', true)->orderBy('name')->get();
        return view('admin.orders.show', compact('order','drivers'));
    }

    public function storePayment(Request $request, Order $order)
    {
        $this->authorize('order.edit');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $validated = $request->validate([
            'method' => 'required|in:cash,transfer,ewallet',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
        ]);
        $validated['paid_at'] = now();
        $order->payments()->create($validated);

        return back()->with('success', 'Pembayaran ditambahkan');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('order.edit');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,ready,delivered,cancelled',
        ]);
        $order->update(['status' => $validated['status']]);
        return back()->with('success', 'Status order diperbarui');
    }

    public function quickPay(Request $request, Order $order)
    {
        $this->authorize('order.edit');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $remaining = $order->total - $order->payments()->sum('amount');
        if ($remaining > 0) {
            $order->payments()->create([
                'method' => 'cash',
                'amount' => $remaining,
                'paid_at' => now(),
                'reference' => 'QuickPay',
            ]);
        }
        return back()->with('success', 'Order ditandai lunas');
    }

    public function print(Order $order)
    {
        $this->authorize('order.view');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $order->load(['customer', 'items.product', 'payments']);
        return view('admin.orders.print', compact('order'));
    }

    public function assign(Request $request, Order $order)
    {
        $this->authorize('order.edit');
        abort_unless($order->branch_id === Auth::user()->branch_id, 403);
        $validated = $request->validate([
            'assigned_driver_id' => 'nullable|exists:drivers,id',
            'scheduled_pickup_at' => 'nullable|date',
            'scheduled_delivery_at' => 'nullable|date',
        ]);
        $order->update($validated);
        return back()->with('success', 'Order berhasil di-assign');
    }
}


