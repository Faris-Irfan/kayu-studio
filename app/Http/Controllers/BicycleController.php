<?php

namespace App\Http\Controllers;

use App\Models\Bicycle;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class BicycleController extends Controller
{
    /**
     * Display the public shop page.
     */
    public function index(): Response
    {
        $bicycles = Bicycle::query()
            ->orderByDesc('featured')
            ->orderBy('price')
            ->get();

        $categories = Bicycle::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return Inertia::render('Shop/Index', [
            'bicycles' => $bicycles->map(fn (Bicycle $bike) => $this->localize($bike))->values(),
            'categories' => $categories,
            'canResetPassword' => Route::has('password.request'),
        ]);
    }

    /**
     * Display a single bicycle with order form.
     */
    public function show(Bicycle $bicycle): Response
    {
        $related = Bicycle::query()
            ->where('id', '!=', $bicycle->id)
            ->where('category', $bicycle->category)
            ->limit(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Bicycle::query()
                ->where('id', '!=', $bicycle->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();
        }

        return Inertia::render('Shop/Show', [
            'bicycle' => $this->localize($bicycle),
            'related' => $related->map(fn (Bicycle $bike) => $this->localize($bike))->values(),
        ]);
    }

    /**
     * Store a new order.
     */
    public function storeOrder(Request $request, Bicycle $bicycle): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $quantity = (int) $validated['quantity'];

        if ($bicycle->stock < $quantity) {
            return back()->withErrors([
                'quantity' => __('shop.detail.stock_error'),
            ])->withInput();
        }

        Order::query()->create([
            'bicycle_id' => $bicycle->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'quantity' => $quantity,
            'total_price' => $bicycle->price * $quantity,
            'status' => 'pending',
        ]);

        $bicycle->decrement('stock', $quantity);

        return redirect()
            ->route('shop.show', $bicycle)
            ->with('order_success', __('shop.detail.order_success'));
    }

    /**
     * Return bicycle fields in the active application locale.
     *
     * @return array<string, mixed>
     */
    private function localize(Bicycle $bicycle): array
    {
        $data = $bicycle->toArray();

        if (app()->getLocale() === 'en') {
            $data['name'] = $bicycle->name_en ?: $bicycle->name;
            $data['description'] = $bicycle->description_en ?: $bicycle->description;
        }

        return $data;
    }
}
