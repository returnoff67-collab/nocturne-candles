<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cartService): View|RedirectResponse
    {
        $summary = $cartService->summary();
        if (empty($summary['lines'])) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $user = Auth::user()->load(['companies', 'addresses']);
        $deliveryMethods = collect(json_decode((string) Setting::get('delivery_methods', '[]'), true) ?: [])
            ->filter(fn ($m) => ! empty($m['enabled']))->values();
        $paymentMethods = collect(json_decode((string) Setting::get('payment_methods', '[]'), true) ?: []);

        return view('checkout.index', compact('summary', 'user', 'deliveryMethods', 'paymentMethods'));
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $needsNewCompany = fn () => $request->input('customer_type') === 'company' && ! $request->filled('company_id');

        $data = $request->validate([
            'customer_type' => ['required', 'in:person,company'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'legal_name' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'string', 'max:255'],
            'unp_inn' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'regex:/^\d{9}$/'],
            'legal_address' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'string', 'max:500'],
            'iban' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'string', 'max:50'],
            'bank_name' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'string', 'max:255'],
            'bic' => ['nullable', \Illuminate\Validation\Rule::requiredIf($needsNewCompany), 'string', 'max:20'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:40'],
            'delivery_method' => ['required', 'string', 'max:80'],
            'delivery_address' => ['nullable', 'string', 'max:500'],
            'desired_delivery_date' => ['nullable', 'date'],
            'warehouse_comment' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'max:80'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'accept_offer' => ['accepted'],
            'accept_privacy' => ['accepted'],
        ], [
            'unp_inn.regex' => 'Tax ID (UNP/INN) must be 9 digits.',
            'accept_offer.accepted' => 'You must agree to the Public Offer / Supply Contract terms.',
            'accept_privacy.accepted' => 'You must agree to the Personal Data Processing Policy.',
        ]);

        $user = Auth::user();

        if ($data['customer_type'] === 'company' && empty($data['company_id'])) {
            $company = Company::create([
                'user_id' => $user->id,
                'legal_name' => $data['legal_name'],
                'unp_inn' => $data['unp_inn'],
                'legal_address' => $data['legal_address'],
                'iban' => $data['iban'],
                'bank_name' => $data['bank_name'],
                'bic' => $data['bic'],
            ]);
            $data['company_id'] = $company->id;
        }

        // Lookup shipping cost
        $deliveryMethods = collect(json_decode((string) Setting::get('delivery_methods', '[]'), true) ?: []);
        $chosenMethod = $deliveryMethods->firstWhere('code', $data['delivery_method']);
        $data['shipping'] = (float) ($chosenMethod['cost'] ?? 0);

        $order = $orderService->createFromCart($user, $data);

        return redirect()->route('checkout.success', $order->number);
    }

    public function success(string $number): View
    {
        $order = Auth::user()->orders()->where('number', $number)->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
