<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cupón Exclusivo Tenebrios Gold</title>
</head>
<body style="margin:0; padding:0; background-color:#fdf8f0; font-family:'Segoe UI', Arial, Helvetica, sans-serif; color:#111111;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fdf8f0; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 10px 30px rgba(17,17,17,0.10); border:1px solid #f0e2c4;">

                    <!-- Encabezado Oscuro con Acento Dorado -->
                    <tr>
                        <td style="background-color:#111111; padding:28px 32px; text-align:center; border-bottom:4px solid #e6a100;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#e6a100; margin-bottom:6px;">
                                BIO-GEST &bull; Alimento Vivo de Calidad
                            </div>
                            <h1 style="margin:0; font-size:26px; font-weight:800; letter-spacing:1px; color:#ffffff;">
                                TENEBRIOS <span style="color:#e6a100;">GOLD</span>
                            </h1>
                        </td>
                    </tr>

                    <!-- Cuerpo Principal -->
                    <tr>
                        <td style="padding:34px 32px 24px 32px;">
                            <h2 style="margin:0 0 12px 0; font-size:21px; font-weight:800; color:#111111;">
                                @if(!empty($esDifusion))
                                    ¡Tenemos una promoción especial para ti!
                                @else
                                    ¡Gracias por suscribirte a nuestra comunidad!
                                @endif
                            </h2>
                            <p style="margin:0 0 22px 0; font-size:15px; line-height:1.6; color:#374151;">
                                @if($promocion)
                                    Como suscriptor oficial de <strong>Tenebrios Gold</strong>, queremos premiar tu confianza con un beneficio exclusivo para tus próximas compras de larvas, pie de cría y kits especializados.
                                @else
                                    Ya haces parte del boletín oficial de <strong>Tenebrios Gold - BIO-GEST</strong>. Muy pronto recibirás novedades, guías de cuidado y promociones exclusivas directamente en tu correo.
                                @endif
                            </p>

                            @if($promocion)
                                @php
                                    $pct = rtrim(rtrim(number_format((float) $promocion->descuento_porcentaje, 2, '.', ''), '0'), '.');
                                @endphp
                                <!-- Tarjeta de Cupón -->
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fdf8f0; border:2px dashed #e6a100; border-radius:12px; margin-bottom:24px;">
                                    <tr>
                                        <td style="padding:24px 20px; text-align:center;">
                                            <div style="font-size:12px; font-weight:800; letter-spacing:1.2px; text-transform:uppercase; color:#92400e; margin-bottom:6px;">
                                                {{ $promocion->nombre_comercial }}
                                            </div>
                                            <div style="font-size:32px; font-weight:900; color:#111111; margin:4px 0 14px 0;">
                                                <span style="color:#e6a100;">{{ $pct }}%</span> DE DESCUENTO
                                            </div>

                                            <div style="display:inline-block; background-color:#111111; color:#e6a100; font-size:22px; font-weight:900; letter-spacing:3px; padding:12px 26px; border-radius:8px; border:1px solid #e6a100;">
                                                {{ $promocion->codigo_cupon }}
                                            </div>

                                            <div style="margin-top:14px; font-size:13px; color:#4b5563;">
                                                <strong>Válido hasta:</strong>
                                                {{ optional($promocion->fecha_fin)->format('d/m/Y') ?? 'Hasta agotar existencias' }}
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin:0 0 24px 0; font-size:14px; line-height:1.5; color:#4b5563; text-align:center;">
                                    Ingresa el código <strong>{{ $promocion->codigo_cupon }}</strong> en tu carrito o al finalizar la compra en el Checkout.
                                </p>
                            @endif

                            <!-- Botón CTA hacia el Catálogo -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center" style="padding:4px 0 12px 0;">
                                        <a href="{{ url('/catalogo') }}"
                                           style="display:inline-block; background-color:#e6a100; color:#111111; text-decoration:none; font-size:15px; font-weight:800; padding:14px 32px; border-radius:30px; letter-spacing:0.4px;">
                                            Ir al Catálogo de Productos &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Pie del Correo -->
                    <tr>
                        <td style="background-color:#111111; padding:20px 32px; text-align:center; color:#9ca3af; font-size:12px; line-height:1.6;">
                            <div style="color:#e6a100; font-weight:700; margin-bottom:4px;">Tenebrios Gold &bull; BIO-GEST</div>
                            <div>Alimento vivo y pie de cría con garantía de llegada viva.</div>
                            <div style="margin-top:6px;">&copy; {{ date('Y') }} Tenebrios Gold. Todos los derechos reservados.</div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
