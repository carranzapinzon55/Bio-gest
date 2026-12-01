<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Comercial | TENEBRIOS GOLD</title>
    <style>
        @page {
            margin: 16px 20px 30px;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9.5px;
            color: #111111;
            line-height: 1.4;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #e5e7eb;
            padding-top: 4px;
            font-size: 7.5px;
            color: #94a3b8;
        }

        .cover {
            background-color: #111111;
            color: #ffffff;
            padding: 18px 20px;
            border-radius: 4px;
        }

        .cover td {
            color: #ffffff;
        }

        .brand {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand-sub {
            color: #e6a100;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            margin-top: 3px;
        }

        .cover-title {
            color: #e6a100;
            font-size: 23px;
            font-weight: bold;
            margin-top: 16px;
        }

        .cover-text {
            color: #e5e7eb;
            font-size: 10px;
            margin-top: 5px;
        }

        .gold-rule {
            width: 70px;
            border-top: 2px solid #e6a100;
            margin-top: 12px;
        }

        .meta-label {
            color: #e6a100;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .meta-value {
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            margin-top: 2px;
        }

        .condicion {
            background-color: #f8fafc;
            border: 1px solid #e5e7eb;
            border-top: 3px solid #e6a100;
            padding: 8px 10px;
        }

        .condicion-label {
            color: #6b7280;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .condicion-valor {
            color: #111111;
            font-size: 10px;
            font-weight: bold;
            margin-top: 3px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .section-meta {
            text-align: right;
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
        }

        .producto {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #e5e7eb;
            border-left: 4px solid #e6a100;
            margin-bottom: 11px;
            page-break-inside: avoid;
        }

        .producto td {
            vertical-align: top;
        }

        .foto {
            width: 132px;
            background-color: #f8fafc;
            border-right: 1px solid #e5e7eb;
            padding: 10px;
            text-align: center;
        }

        .foto img {
            width: 100px;
        }

        .sin-foto {
            width: 100px;
            height: 72px;
            line-height: 72px;
            background-color: #111111;
            color: #e6a100;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }

        .ref {
            color: #94a3b8;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.6px;
            margin-top: 7px;
        }

        .detalle {
            padding: 10px 13px;
        }

        .categoria {
            display: inline-block;
            background-color: #111111;
            color: #e6a100;
            padding: 2px 7px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .nombre {
            font-size: 12.5px;
            font-weight: bold;
            color: #111111;
            margin-top: 7px;
        }

        .descripcion {
            color: #4b5563;
            font-size: 9px;
            margin-top: 5px;
        }

        .beneficios-titulo {
            color: #111111;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 7px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 2px;
        }

        .beneficios {
            margin: 4px 0 0 0;
            padding-left: 14px;
            color: #374151;
            font-size: 8.5px;
        }

        .beneficios li {
            margin-bottom: 2px;
        }

        .precio-fila {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            background-color: #fef8ec;
        }

        .precio-fila td {
            padding: 6px 8px;
            border: 1px solid #f6dfae;
        }

        .precio-label {
            color: #92400e;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .precio-valor {
            color: #111111;
            font-size: 13px;
            font-weight: bold;
            text-align: right;
        }

        .precio-moneda {
            color: #b45309;
            font-size: 8px;
            font-weight: bold;
            margin-left: 3px;
        }

        .cierre {
            width: 100%;
            background-color: #111111;
            color: #ffffff;
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 4px;
        }

        .cierre strong {
            color: #e6a100;
        }
    </style>
</head>
<body>
    <div class="footer">
        TENEBRIOS GOLD · Catálogo comercial BIO-GEST · WhatsApp soporte: {{ $comercial['whatsapp'] }}
        · Envío gratis desde $ {{ number_format($comercial['monto_envio_gratis'], 0, ',', '.') }} COP
    </div>

    <!-- PORTADA -->
    <table class="cover" style="width:100%; border-collapse:separate; border-spacing:0;">
        <tr>
            <td style="width:70px; vertical-align:top;">
                @if(!empty($logo))
                    <img src="{{ $logo }}" alt="Tenebrios Gold" style="width:58px;">
                @else
                    <div style="width:52px; height:52px; background-color:#e6a100; color:#111111; text-align:center; line-height:52px; font-weight:bold; font-size:18px;">TG</div>
                @endif
            </td>
            <td style="vertical-align:top;">
                <div class="brand">TENEBRIOS GOLD</div>
                <div class="brand-sub">Alimento vivo · Pie de cría · Bioconversión</div>
                <div class="gold-rule"></div>
                <div class="cover-title">CATÁLOGO COMERCIAL</div>
                <div class="cover-text">
                    Selección oficial de larvas, pie de cría, abonos orgánicos y kits para iniciar o escalar su proyecto.
                    Precios vigentes en pesos colombianos (COP).
                </div>
            </td>
            <td style="width:125px; vertical-align:top; text-align:right;">
                <div class="meta-label">Documento</div>
                <div class="meta-value">Vigente {{ $generadoEl }}</div>
                <div class="meta-label" style="margin-top:10px;">Atención directa</div>
                <div class="meta-value">{{ $comercial['whatsapp'] }}</div>
            </td>
        </tr>
    </table>

    <!-- CONDICIONES COMERCIALES DESDE LA TABLA CONFIGURACION -->
    <table style="width:100%; border-collapse:separate; border-spacing:8px 0; margin-top:12px;">
        <tr>
            <td width="34%" class="condicion">
                <div class="condicion-label">Envío gratis desde</div>
                <div class="condicion-valor">$ {{ number_format($comercial['monto_envio_gratis'], 0, ',', '.') }} COP</div>
            </td>
            <td width="33%" class="condicion">
                <div class="condicion-label">Despacho Bogotá</div>
                <div class="condicion-valor">$ {{ number_format($comercial['costo_envio_bogota'], 0, ',', '.') }} COP</div>
            </td>
            <td width="33%" class="condicion">
                <div class="condicion-label">Despacho nacional</div>
                <div class="condicion-valor">$ {{ number_format($comercial['costo_envio_nacional'], 0, ',', '.') }} COP</div>
            </td>
        </tr>
    </table>

    <table style="width:100%; margin:18px 0 10px;">
        <tr>
            <td class="section-title">Nuestros productos</td>
            <td class="section-meta">{{ count($productos) }} referencia(s) activa(s)</td>
        </tr>
    </table>

    <!-- TARJETAS COMERCIALES DE PRODUCTOS ACTIVOS -->
    @forelse($productos as $producto)
        <table class="producto">
            <tr>
                <td class="foto">
                    @if(!empty($producto['imagen']))
                        <img src="{{ $producto['imagen'] }}" alt="{{ $producto['nombre'] }}">
                    @else
                        <div class="sin-foto">Imagen no disponible</div>
                    @endif
                    <div class="ref">{{ $producto['referencia'] }}</div>
                </td>
                <td class="detalle">
                    <span class="categoria">{{ mb_strtoupper($producto['categoria'], 'UTF-8') }}</span>
                    <div class="nombre">{{ $producto['nombre'] }}</div>
                    <div class="descripcion">{!! nl2br(e($producto['descripcion'])) !!}</div>

                    @if(count($producto['beneficios']) > 0)
                        <div class="beneficios-titulo">Beneficios</div>
                        <ul class="beneficios">
                            @foreach($producto['beneficios'] as $beneficio)
                                <li>{{ $beneficio }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <table class="precio-fila">
                        <tr>
                            <td class="precio-label">Precio vigente</td>
                            <td class="precio-valor">$ {{ $producto['precio'] }}<span class="precio-moneda">COP</span></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @empty
        <table style="width:100%; border:1px solid #e5e7eb; padding:16px; text-align:center; color:#6b7280;">
            <tr><td>No hay productos activos publicados en este momento.</td></tr>
        </table>
    @endforelse

    <table class="cierre">
        <tr>
            <td style="color:#ffffff;">
                <strong>¿Necesita asesoría o desea realizar su pedido?</strong><br>
                Escríbanos por WhatsApp al <strong>{{ $comercial['whatsapp'] }}</strong>.
                Envío gratis en compras desde <strong>$ {{ number_format($comercial['monto_envio_gratis'], 0, ',', '.') }} COP</strong>.
            </td>
        </tr>
    </table>
</body>
</html>
