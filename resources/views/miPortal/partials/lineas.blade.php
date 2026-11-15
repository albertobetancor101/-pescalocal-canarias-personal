{{-- Parcial: tabla de líneas de una factura o de un ticket.
     Recibe: $lineas (colección de líneas con producto, cantidad y precio_unitario),
             $total (importe total ya calculado) y $etiqueta (texto de la fila del total). --}}
<table>
    <tr>
        <th>Producto</th>
        <th class="num">Cantidad (kg)</th>
        <th class="num">Precio unitario</th>
        <th class="num">Importe</th>
    </tr>
    @foreach ($lineas as $linea)
        <tr>
            <td>{{ $linea->producto->nombre }}</td>
            <td class="num">{{ number_format($linea->cantidad, 2, ',', '.') }}</td>
            <td class="num">{{ number_format($linea->precio_unitario, 2, ',', '.') }} €</td>
            <td class="num">{{ number_format($linea->cantidad * $linea->precio_unitario, 2, ',', '.') }} €</td>
        </tr>
    @endforeach
    <tr class="total">
        <td colspan="3">{{ $etiqueta }}</td>
        <td class="num">{{ number_format($total, 2, ',', '.') }} €</td>
    </tr>
</table>
