<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?php echo $num_ticket; ?> — <?php echo htmlspecialchars($conf['nombre_empresa']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e5e7eb;
            padding: 30px;
            font-size: 13px;
            color: #1e293b;
        }

        .factura {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        /* ── Encabezado azul ── */
        .fac-header {
            background: #0f172a;
            color: #fff;
            padding: 32px 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .fac-header .empresa-nombre {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #38bdf8;
        }
        .fac-header .empresa-datos {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 6px;
            line-height: 1.7;
        }
        .fac-header .fac-numero {
            text-align: right;
        }
        .fac-header .fac-numero .label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .fac-header .fac-numero .valor {
            font-size: 26px;
            font-weight: 800;
            color: #38bdf8;
            display: block;
            margin-top: 4px;
        }
        .fac-header .fac-numero .estado {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #22c55e;
            color: #fff;
        }
        .fac-header .fac-numero .estado.anulada {
            background: #ef4444;
        }

        /* ── Banda de datos ── */
        .fac-datos {
            background: #f8fafc;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e2e8f0;
        }
        .fac-datos .bloque { line-height: 1.8; }
        .fac-datos .bloque .etq {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            font-weight: 700;
        }
        .fac-datos .bloque .val {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        /* ── Tabla de productos ── */
        .fac-body { padding: 30px 40px; }

        .fac-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .fac-table thead tr {
            background: #0f172a;
            color: #38bdf8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .fac-table thead th {
            padding: 12px 14px;
            font-weight: 700;
        }
        .fac-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }
        .fac-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .fac-table tbody td {
            padding: 12px 14px;
            color: #334155;
        }
        .fac-table tfoot td {
            padding: 8px 14px;
            font-size: 13px;
        }

        /* ── Totales ── */
        .totales-wrap {
            display: flex;
            justify-content: flex-end;
        }
        .totales-box {
            width: 300px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        .totales-box .fila {
            display: flex;
            justify-content: space-between;
            padding: 9px 18px;
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
        }
        .totales-box .fila.total-final {
            background: #0f172a;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            padding: 14px 18px;
        }
        .totales-box .fila.total-final span:last-child {
            color: #38bdf8;
        }

        /* ── Bloque SAR ── */
        .sar-wrap {
            margin: 28px 40px;
            border: 1.5px solid #334155;
            border-radius: 6px;
            padding: 14px 18px;
            font-size: 10px;
            color: #475569;
            line-height: 1.8;
            background: #f8fafc;
        }
        .sar-wrap .sar-titulo {
            font-weight: 800;
            font-size: 11px;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        .sar-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 30px;
        }
        .sar-grid .sar-item { display: flex; gap: 6px; }
        .sar-grid .sar-item strong { color: #1e293b; min-width: 100px; }

        /* ── Pie ── */
        .fac-footer {
            background: #0f172a;
            color: #94a3b8;
            text-align: center;
            padding: 16px 40px;
            font-size: 11px;
            line-height: 1.7;
        }
        .fac-footer span { color: #38bdf8; font-weight: 700; }

        /* ── Botones ── */
        .no-print {
            display: flex;
            gap: 10px;
            justify-content: center;
            padding: 20px;
            background: #f1f5f9;
        }
        .btn-fac {
            padding: 11px 26px;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-imprimir { background: #0f172a; color: #38bdf8; }
        .btn-cerrar   { background: #6b7280; color: #fff; }

        /* ── Print A4 ── */
        @media print {
            body { background: none; padding: 0; }
            .factura { box-shadow: none; border-radius: 0; }
            .no-print { display: none !important; }
            @page { size: A4; margin: 10mm; }
        }
    </style>
</head>
<body>
<div class="factura">

    <!-- ══ ENCABEZADO ══ -->
    <div class="fac-header">
        <div>
            <div class="empresa-nombre">⚡ <?php echo htmlspecialchars($conf['nombre_empresa']); ?></div>
            <div class="empresa-datos">
                RTN: <?php echo htmlspecialchars($conf['rtn']); ?><br>
                <?php echo htmlspecialchars($conf['direccion']); ?><br>
                <?php if (!empty($conf['telefono'])): ?>Tel: <?php echo htmlspecialchars($conf['telefono']); ?><?php endif; ?>
            </div>
        </div>
        <div class="fac-numero">
            <div class="label">Factura N°</div>
            <span class="valor"><?php echo str_pad($venta['id_venta'], 6, "0", STR_PAD_LEFT); ?></span>
            <div>
                <span class="estado <?php echo ($venta['estado'] === 'ANULADA') ? 'anulada' : ''; ?>">
                    <?php echo htmlspecialchars($venta['estado']); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- ══ DATOS DE EMISIÓN Y CLIENTE ══ -->
    <div class="fac-datos">
        <div class="bloque">
            <div class="etq">Fecha de Emisión</div>
            <div class="val"><?php echo date("d/m/Y", strtotime($venta['fecha'])); ?></div>
            <div class="etq" style="margin-top:10px;">Hora</div>
            <div class="val"><?php echo date("h:i A", strtotime($venta['fecha'])); ?></div>
        </div>
        <div class="bloque">
            <div class="etq">Cajero / Vendedor</div>
            <div class="val"><?php echo htmlspecialchars(strtoupper($venta['nombre_completo'] ?? 'SIN USUARIO')); ?></div>
            <div class="etq" style="margin-top:10px;">N° Rango SAR</div>
            <div class="val"><?php echo htmlspecialchars($conf['rango_inicial']); ?></div>
        </div>
        <div class="bloque">
            <div class="etq">Cliente</div>
            <div class="val"><?php echo htmlspecialchars(strtoupper($nombre_cliente)); ?></div>
            <div class="etq" style="margin-top:10px;">RTN Cliente</div>
            <div class="val">___________________</div>
        </div>
    </div>

    <!-- ══ PRODUCTOS ══ -->
    <div class="fac-body">
        <table class="fac-table">
            <thead>
                <tr>
                    <th style="text-align:left;">#</th>
                    <th style="text-align:left;">Descripción del Producto</th>
                    <th style="text-align:center;">Cant.</th>
                    <th style="text-align:right;">Precio Unit.</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($detalles as $d):
                    $pl = floatval($d['precio_unitario_aplicado']);
                    $cl = intval($d['cantidad']);
                    $sl = $pl * $cl;
                ?>
                <tr>
                    <td style="color:#94a3b8;"><?php echo $i++; ?></td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($d['nombre_producto']); ?></td>
                    <td style="text-align:center;"><?php echo $cl; ?></td>
                    <td style="text-align:right;">L. <?php echo number_format($pl, 2); ?></td>
                    <td style="text-align:right;font-weight:700;color:#0f172a;">L. <?php echo number_format($sl, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- TOTALES -->
        <div class="totales-wrap">
            <div class="totales-box">
                <div class="fila"><span>Subtotal (sin ISV)</span><span>L. <?php echo number_format($subtotal_base, 2); ?></span></div>
                <div class="fila"><span>Descuentos</span><span>L. 0.00</span></div>
                <div class="fila"><span>Importe Exento</span><span>L. 0.00</span></div>
                <div class="fila"><span>Importe Gravado 15%</span><span>L. <?php echo number_format($subtotal_base, 2); ?></span></div>
                <div class="fila"><span>Importe Gravado 18%</span><span>L. 0.00</span></div>
                <div class="fila"><span>I.S.V. 15%</span><span>L. <?php echo number_format($isv_monto, 2); ?></span></div>
                <div class="fila total-final"><span>TOTAL A PAGAR</span><span>L. <?php echo number_format($total_venta, 2); ?></span></div>
            </div>
        </div>
    </div>

    <!-- ══ BLOQUE SAR ══ -->
    <div class="sar-wrap">
        <div class="sar-titulo">📋 Datos del Régimen de Facturación — SAR Honduras</div>
        <div class="sar-grid">
            <div class="sar-item"><strong>CAI:</strong><span><?php echo htmlspecialchars($conf['cai']); ?></span></div>
            <div class="sar-item"><strong>Fecha Límite:</strong><span><?php echo date("d/m/Y", strtotime($conf['fecha_limite'])); ?></span></div>
            <div class="sar-item"><strong>Rango Inicial:</strong><span><?php echo htmlspecialchars($conf['rango_inicial']); ?></span></div>
            <div class="sar-item"><strong>Rango Final:</strong><span><?php echo htmlspecialchars($conf['rango_final']); ?></span></div>
        </div>
    </div>

    <!-- ══ PIE ══ -->
    <div class="fac-footer">
        <span>"<?php echo htmlspecialchars($conf['leyenda_sar'] ?? 'GRACIAS POR SU COMPRA'); ?>"</span><br>
        ORIGINAL: CLIENTE &nbsp;/&nbsp; COPIA: EMISOR &nbsp;|&nbsp; <?php echo htmlspecialchars($conf['nombre_empresa']); ?> © <?php echo date('Y'); ?>
    </div>

    <!-- ══ BOTONES ══ -->
    <div class="no-print">
        <button class="btn-fac btn-imprimir" onclick="window.print()">🖨️ IMPRIMIR FACTURA A4</button>
        <button class="btn-fac btn-cerrar"   onclick="window.close()">✕ CERRAR</button>
    </div>

</div>
</body>
</html>