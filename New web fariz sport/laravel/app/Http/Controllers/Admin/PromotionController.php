<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.promotions.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:kupon,code',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean'
        ]);

        Coupon::create($this->couponData($request));

        return redirect()->route('admin.promotions.index')->with('success', 'Kupon berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.promotions.edit', compact('coupon'));
    }

    public function update(Request $request, string $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:50|unique:kupon,code,'.$coupon->id,
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $coupon->update($this->couponData($request));

        return redirect()->route('admin.promotions.index')->with('success', 'Kupon berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        
        return back()->with('success', 'Kupon berhasil dihapus.');
    }

    public function toggle(string $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update(['is_active' => !$coupon->is_active]);
        
        return back()->with('success', 'Status kupon berhasil diperbarui.');
    }

    /** Normalisasi input form kupon sesuai kolom tabel `kupon`. */
    private function couponData(Request $request): array
    {
        $data = $request->only([
            'code', 'type', 'value', 'min_purchase', 'max_discount',
            'usage_limit', 'valid_from', 'valid_until', 'description',
        ]);
        $data['code'] = strtoupper(trim($data['code']));
        $data['min_purchase'] = $data['min_purchase'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
