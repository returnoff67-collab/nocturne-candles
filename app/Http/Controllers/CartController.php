<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\InvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(): View
    {
        $summary = $this->cartService->summary();

        return view('cart.index', compact('summary'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'exists:product_variants,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->cartService->addItem((int) $data['variant_id'], (int) ($data['qty'] ?? 1));

        return back()->with('success', 'Product added to your cart.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $this->cartService->updateQty((int) $data['item_id'], (int) $data['qty']);

        return redirect()->route('cart.index');
    }

    public function remove(int $itemId): RedirectResponse
    {
        $this->cartService->removeItem($itemId);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function updateComment(Request $request): RedirectResponse
    {
        $request->validate(['comment' => ['nullable', 'string', 'max:2000']]);
        $this->cartService->updateComment($request->input('comment'));

        return back()->with('success', 'Order comment saved.');
    }

    public function preliminaryPdf(InvoiceService $invoiceService)
    {
        $summary = $this->cartService->summary();
        abort_if(empty($summary['lines']), 400, 'Cart is empty');

        return $invoiceService->generatePreliminaryCartPdf($summary)->download('preliminary-calculation.pdf');
    }
}
