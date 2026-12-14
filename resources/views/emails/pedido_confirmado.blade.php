<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido Tenebrios Gold</title>
</head>
<body style="margin:0; padding:0; background-color:#fdf8f0; font-family:'Segoe UI', Arial, Helvetica, sans-serif; color:#111111;">
    @php
        $numeroPedido = $pedido->numero_pedido ?: ('PED-' . (1000 + $pedido->id_pedido));
        $nombreCliente = optional($pedido->usuario)->nombre_completo ?: 'Cliente';
    @endphp
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fdf8f0; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="620" cellspacing="0" cellpadding="0" border="0" style="max-width:620px; width:100%; background-color:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 10px 30px rgba(17,17,17,0.10); border:1px solid #f0e2c4;">

                    <!-- Encabezado -->
                    <tr>
                        <td style="background-color:#111111; padding:26px 32px; text-align:center; border-bottom:4px solid #e6a100;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#e6a100; margin-bottom:6px;">
                                Confirmación de Compra &bull; BIO-GEST
                            </div>
                            <h1 style="margin:0; font-size:25px; font-weight:800; letter-spacing:1px; color:#ffffff;">
                                TENEBRIOS <span style="color:#e6a100;">GOLD</span>
                            </h1>
                        </td>
                    </tr>

                    <!-- Saludo y Número de Pedido -->
                    <tr>
                        <td style="padding:30px 32px 18px 32px;">
                            <div style="display:inline-block; background-color:#fdf8f0; border:1px solid #e6a100; color:#111111; font-size:13px; font-weight:800; padding:6px 14px; border-radius:20px; margin-bottom:14px;">
                                Pedido #{{ $numeroPedido }}
                            </div>
                            <h2 style="margin:0 0 10px 0; font-size:21px; font-weight:800; color:#111111;">
                                ¡Hola, {{ $nombreCliente }}! Tu pedido ha sido confirmado
                            </h2>
                            <p style="margin:0; font-size:14px; line-height:1.6; color:#4b5563;">
                                Hemos recibido tu orden y nuestro equipo ya la está preparando con las condiciones óptimas de empaque y despacho.
                            </p>
                        </td>
                    </tr>

                    <!-- Tabla de Productos -->
                    <tr>
                        <td style="padding:8px 32px 18px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">
                                <thead>
                                    <tr style="background-color:#111111; color:#e6a100;">
                                        <th align="left" style="padding:11px 12px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">Producto</th>
                                        <th align="center" style="padding:11px 10px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">Cant.</th>
                                        <th align="right" style="padding:11px 12px; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pedido->detalles as $detalle)
                                        <tr>
                                            <td style="padding:11px 12px; border-bottom:1px solid #f3f4f6; font-size:14px; color:#111111; font-weight:600;">
                                                {{ optional($detalle->producto)->nombre_producto ?? ('Producto #' . $detalle->id_producto) }}
                                                <div style="font-size:12px; color:#6b7280; font-weight:400;">
                                                    ${{ number_format((float) $detalle->precio_unitario, 0, ',', '.') }} c/u
                                                </div>
                                            </td>
                                            <td align="center" style="padding:11px 10px; border-bottom:1px solid #f3f4f6; font-size:14px; color:#374151;">
                                                {{ $detalle->cantidad }}
                                            </td>
                                            <td align="right" style="padding:11px 12px; border-bottom:1px solid #f3f4f6; font-size:14px; font-weight:700; color:#111111;">
                                                ${{ number_format((float) $detalle->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Resumen Económico -->
                    <tr>
                        <td style="padding:0 32px 22px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fdf8f0; border:1px solid #f0e2c4; border-radius:10px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size:14px; color:#374151;">
                                            <tr>
                                                <td style="padding:4px 0;">Subtotal:</td>
                                                <td align="right" style="padding:4px 0; font-weight:600;">${{ number_format((float) $pedido->subtotal, 0, ',', '.') }}</td>
                                            </tr>
                                            @if((float) $pedido->descuento > 0)
                                                <tr>
                                                    <td style="padding:4px 0; color:#047857;">
                                                        Descuento {{ $pedido->nombre_promocion ? '(' . $pedido->nombre_promocion . ')' : '' }}:
                                                    </td>
                                                    <td align="right" style="padding:4px 0; font-weight:700; color:#047857;">
                                                        -${{ number_format((float) $pedido->descuento, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="padding:4px 0;">Costo de envío:</td>
                                                <td align="right" style="padding:4px 0; font-weight:600;">
                                                    {{ (float) $pedido->costo_envio <= 0 ? 'Gratis' : '$' . number_format((float) $pedido->costo_envio, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0 2px 0; border-top:1px solid #e5d5b0; font-size:17px; font-weight:800; color:#111111;">
                                                    Total a pagar:
                                                </td>
                                                <td align="right" style="padding:10px 0 2px 0; border-top:1px solid #e5d5b0; font-size:18px; font-weight:900; color:#e6a100;">
                                                    ${{ number_format((float) $pedido->total, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Dirección de Entrega y Pago -->
                    <tr>
                        <td style="padding:0 32px 26px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #e5e7eb; border-radius:10px;">
                                <tr>
                                    <td style="padding:16px 20px; font-size:13.5px; line-height:1.6; color:#374151;">
                                        <div style="font-size:13px; font-weight:800; text-transform:uppercase; color:#111111; margin-bottom:6px;">
                                            Datos de entrega y pago
                                        </div>
                                        <div><strong>Dirección:</strong> {{ $pedido->direccion_entrega }}</div>
                                        <div><strong>Ciudad:</strong> {{ $pedido->ciudad_entrega }}</div>
                                        <div><strong>Teléfono:</strong> {{ $pedido->telefono_contacto }}</div>
                                        <div><strong>Método de pago:</strong> {{ $pedido->metodo_pago }}</div>
                                        <div><strong>Fecha del pedido:</strong> {{ optional($pedido->fecha_pedido)->format('d/m/Y H:i') }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Botón CTA -->
                    <tr>
                        <td align="center" style="padding:0 32px 30px 32px;">
                            <a href="{{ url('/mi-cuenta/mis-pedidos/' . $pedido->id_pedido) }}"
                               style="display:inline-block; background-color:#e6a100; color:#111111; text-decoration:none; font-size:14px; font-weight:800; padding:13px 28px; border-radius:30px;">
                                Ver detalle de mi pedido &rarr;
                            </a>
                        </td>
                    </tr>

                    <!-- Pie -->
                    <tr>
                        <td style="background-color:#111111; padding:20px 32px; text-align:center; color:#9ca3af; font-size:12px; line-height:1.6;">
                            <div style="color:#e6a100; font-weight:700; margin-bottom:4px;">Tenebrios Gold &bull; BIO-GEST</div>
                            <div>¿Dudas con tu envío? Escríbenos a contacto@tenebriosgold.com o desde tu cuenta.</div>
                            <div style="margin-top:6px;">&copy; {{ date('Y') }} Tenebrios Gold. Todos los derechos reservados.</div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
