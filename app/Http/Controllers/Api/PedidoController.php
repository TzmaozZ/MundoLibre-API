<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetallePedido;
use App\Models\Libro;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('detalles.libro')->latest()->get();
        return response()->json($pedidos, 200);
    }

    public function show($id)
    {
        $pedido = Pedido::with('detalles.libro')->find($id);

        if (!$pedido) {
            return response()->json(['message' => 'Pedido no encontrado'], 404);
        }

        return response()->json($pedido, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_cliente' => 'required|string|max:120',
            'email_cliente' => 'required|email|max:150',
            'items' => 'required|array|min:1',
            'items.*.libro_id' => 'required|integer|distinct|exists:libros,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            $pedidoCreado = DB::transaction(function () use ($validated) {
                $totalCalculado = 0;
                $itemsPreparados = [];

                foreach ($validated['items'] as $item) {
                    $libro = Libro::lockForUpdate()->findOrFail($item['libro_id']);

                    if ($libro->stock < $item['cantidad']) {
                        throw new \RuntimeException(
                            "Stock insuficiente para '{$libro->titulo}'. Disponible: {$libro->stock}, solicitado: {$item['cantidad']}."
                        );
                    }

                    $subtotal = $libro->precio * $item['cantidad'];
                    $totalCalculado += $subtotal;

                    $itemsPreparados[] = [
                        'libro' => $libro,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $libro->precio,
                    ];
                }

                $pedido = Pedido::create([
                    'nombre_cliente' => $validated['nombre_cliente'],
                    'email_cliente' => $validated['email_cliente'],
                    'total' => $totalCalculado,
                    'estado' => 'confirmado',
                ]);

                foreach ($itemsPreparados as $entry) {
                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'libro_id' => $entry['libro']->id,
                        'cantidad' => $entry['cantidad'],
                        'precio_unitario' => $entry['precio_unitario'],
                    ]);

                    $entry['libro']->decrement('stock', $entry['cantidad']);
                }

                return $pedido->load('detalles.libro');
            });

            return response()->json([
                'message' => 'Pedido registrado y stock actualizado correctamente',
                'data' => $pedidoCreado,
            ], 201);

        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al procesar el pedido',
            ], 500);
        }
    }
}