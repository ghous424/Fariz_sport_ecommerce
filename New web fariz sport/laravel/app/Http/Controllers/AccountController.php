<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function profile()
    {
        return view('account.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'gender'    => 'nullable|in:male,female,other',
            'birthdate' => 'nullable|date|before:today',
            'avatar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = $request->only('name', 'phone', 'gender', 'birthdate');

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        auth()->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function orders(Request $request)
    {
        $status = $request->get('status');

        $ordersQuery = Order::with(['items.product.images', 'payment', 'shipment'])
            ->where('pengguna_id', auth()->id())
            ->latest();

        if ($status) {
            $ordersQuery->where('status', $status);
        }

        $orders = $ordersQuery->paginate(10);

        return view('account.orders', compact('orders', 'status'));
    }

    public function addresses()
    {
        $addresses = auth()->user()->addresses()->get();
        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label'          => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'province'       => 'required|string',
            'province_id'    => 'required|string',
            'city'           => 'required|string',
            'city_id'        => 'required|string',
            'postal_code'    => 'required|string|max:10',
            'full_address'   => 'required|string',
        ]);

        $data = $request->all();
        $data['pengguna_id'] = auth()->id();

        // If first address, make it default
        if (auth()->user()->addresses()->count() === 0) {
            $data['is_default'] = true;
        }

        Address::create($data);

        return back()->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function updateAddress(Request $request, int $id)
    {
        $address = Address::where('id', $id)->where('pengguna_id', auth()->id())->firstOrFail();

        $request->validate([
            'label'          => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'province'       => 'required|string',
            'city'           => 'required|string',
            'postal_code'    => 'required|string|max:10',
            'full_address'   => 'required|string',
        ]);

        $address->update($request->only([
            'label', 'recipient_name', 'phone',
            'province', 'province_id', 'city', 'city_id',
            'district', 'postal_code', 'full_address',
        ]));

        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    public function deleteAddress(int $id)
    {
        $address = Address::where('id', $id)->where('pengguna_id', auth()->id())->firstOrFail();

        if ($address->is_default) {
            return back()->with('error', 'Tidak dapat menghapus alamat utama.');
        }

        $address->delete();
        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    public function setDefaultAddress(int $id)
    {
        $user = auth()->user();
        $user->addresses()->update(['is_default' => false]);
        $user->addresses()->where('id', $id)->update(['is_default' => true]);

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }
}
