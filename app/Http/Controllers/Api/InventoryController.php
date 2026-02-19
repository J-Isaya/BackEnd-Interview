<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function purchase(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $request) {
                $total = 0;
                $orderItems = [];

                foreach ($validated['items'] as $item) {
                    $product = Product::lockForUpdate()->find($item['product_id']);

                    if ($product->stock < $item['quantity']) {
                        throw new \RuntimeException(
                            "Insufficient stock for {$product->name}. Available: {$product->stock}, requested: {$item['quantity']}"
                        );
                    }

                    $product->decrement('stock', $item['quantity']);

                    $lineTotal = $product->price * $item['quantity'];
                    $total += $lineTotal;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                    ];
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'status' => 'completed',
                    'total' => $total,
                ]);

                foreach ($orderItems as $itemData) {
                    $order->items()->create($itemData);
                }

                return $order->load('items.product');
            });

            return response()->json([
                'message' => 'Purchase completed successfully',
                'data' => $order,
            ], 201);
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    public function stock(Product $product): JsonResponse
    {
        return response()->json([
            'data' => [
                'product_id' => $product->id,
                'name' => $product->name,
                'stock' => $product->stock,
                'price' => $product->price,
            ],
        ]);
    }
}
