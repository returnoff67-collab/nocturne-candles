<?php

namespace App\Http\Controllers;

use App\Exports\WholesalePriceListExport;
use App\Models\Address;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Wishlist;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load(['priceGroup', 'companies', 'addresses']);
        $recentOrders = $user->orders()->latest()->limit(5)->get();

        return view('account.index', compact('user', 'recentOrders'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $emailChanged = $data['email'] !== $user->email;
        $user->fill($data);
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return back()->with('success', 'Profile updated. Please confirm your new e-mail address via the link sent to your inbox.');
        }

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function companies(): View
    {
        $companies = Auth::user()->companies()->latest()->get();

        return view('account.companies', compact('companies'));
    }

    public function storeCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'legal_name' => ['required', 'string', 'max:255'],
            'unp_inn' => ['required', 'string', 'max:30'],
            'legal_address' => ['required', 'string', 'max:500'],
            'postal_address' => ['nullable', 'string', 'max:500'],
            'iban' => ['required', 'string', 'max:50'],
            'bank_name' => ['required', 'string', 'max:255'],
            'bic' => ['required', 'string', 'max:20'],
            'contact_position' => ['nullable', 'string', 'max:120'],
        ]);

        Auth::user()->companies()->create($data);

        return back()->with('success', 'Company added and queued for manager verification.');
    }

    public function addresses(): View
    {
        $addresses = Auth::user()->addresses()->latest()->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'postcode' => ['nullable', 'string', 'max:20'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Auth::user()->addresses()->create($data);

        return back()->with('success', 'Delivery address saved.');
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        abort_if($address->user_id !== Auth::id(), 403);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function orders(): View
    {
        $orders = Auth::user()->orders()->with('activeInvoice')->latest()->paginate(15);

        return view('account.orders', compact('orders'));
    }

    public function showOrder(string $number): View
    {
        $order = Auth::user()->orders()
            ->where('number', $number)
            ->with(['items', 'statusHistory.user', 'invoices', 'payments', 'company'])
            ->firstOrFail();

        return view('account.order-show', compact('order'));
    }

    public function cancelOrder(string $number, OrderService $orderService): RedirectResponse
    {
        $order = Auth::user()->orders()->where('number', $number)->firstOrFail();
        if (! $order->canClientCancel()) {
            return back()->with('error', 'This order can no longer be cancelled online. Please contact our manager.');
        }

        $orderService->changeStatus($order, Order::STATUS_CANCELLED, Auth::user(), 'Cancelled by client');

        return back()->with('success', "Order {$order->number} has been cancelled.");
    }

    public function reorder(string $number, CartService $cartService): RedirectResponse
    {
        $order = Auth::user()->orders()->where('number', $number)->with('items')->firstOrFail();
        foreach ($order->items as $item) {
            if ($item->variant_id) {
                try {
                    $cartService->addItem($item->variant_id, $item->qty);
                } catch (\Throwable) {
                    // skip inactive variants
                }
            }
        }

        return redirect()->route('cart.index')->with('success', 'Available items from your previous order have been added to the cart.');
    }

    public function downloadInvoice(string $number)
    {
        $order = Auth::user()->orders()->where('number', $number)->firstOrFail();
        $invoice = $order->activeInvoice()->firstOrFail();

        abort_unless(Storage::disk('local')->exists($invoice->pdf_path), 404);

        return Storage::disk('local')->download($invoice->pdf_path, "{$invoice->number}.pdf");
    }

    public function wishlist(): View
    {
        $items = Auth::user()->wishlists()->with('product.activeVariants', 'product.categories', 'product.media')->get();

        return view('account.wishlist', compact('items'));
    }

    public function toggleWishlist(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => ['required', 'exists:products,id']]);
        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $request->integer('product_id'))->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from wishlist.');
        }

        Wishlist::create(['user_id' => Auth::id(), 'product_id' => $request->integer('product_id')]);

        return back()->with('success', 'Added to wishlist.');
    }

    public function downloadPriceList()
    {
        abort_unless(Auth::user()->isVerifiedWholesale(), 403, 'Wholesale price list is available to verified wholesale clients only.');

        return Excel::download(new WholesalePriceListExport(Auth::user()), 'wholesale-price-list.xlsx');
    }

    public function deleteAccount(Request $request): RedirectResponse
    {
        $user = Auth::user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account has been deleted.');
    }
}
