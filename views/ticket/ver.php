<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?php echo $num_ticket; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', Courier, monospace; background: #374151; padding: 20px; }
        .ticket { width: 302px; margin: 0 auto; background: #fff; padding: 14px; font-size: 11px; color: #000; line-height: 1.4; }
        .center  { text-align: center; }
        .right   { text-align: right; }
        .bold    { font-weight: bold; }
        .line       { border-bottom: 1px dashed #000; margin: 5px 0; }
        .line-solid { border-bottom: 1px solid  #000; margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 2px 0; vertical-align: top; font-size: 11px; }
        .sar-block { border: 1px solid #000; padding: 5px; margin: 6px 0; font-size: 9px; line-height: 1.6; }
        .acciones { margin-top: 18px; display: flex; gap: 8px; justify-content: center; }
        .btn-ticket { padding: 9px 18px; border: none; cursor: pointer; font-weight: bold; font-size: 11px; border-radius: 4px; }
        .btn-imprimir { background: #111; color: #fff; }
        .btn-cerrar   { background: #6b7280; color: #fff; }
        @media print {
            html, body { background: none !important; padding: 0 !important; margin: 0 !important; }
            .ticket { width: 100%; max-width: none; padding: 0; margin: 0; }
            .no-print { display: none !important; }
            @page { size: 80mm auto; margin: 4mm; }
        }
    </style>
</head>
<body>
<div class="ticket">
    <div class="center">
        <div style="font-size:14px;font-weight:bold;text-transform:uppercase;"><?php echo htmlspecialchars($conf['nombre_empresa']); ?></div>
        <div>RTN: <?php echo htmlspecialchars($conf['rtn']); ?></div>
        <div><?php echo htmlspecialchars($conf['direccion']); ?></div>
        <?php if (!empty($conf['telefono'])): ?><div>Tel: <?php echo htmlspecialchars($conf['telefono']); ?></div><?php endif; ?>
    </div>
    <div class="line"></div>
    <div>
        <span class="bold">FACTURA N°:</span> <?php echo htmlspecialchars($conf['rango_inicial']); ?><br>
        <span class="bold">TICKET:</span> <?php echo $num_ticket; ?><br>
        <span class="bold">FECHA:</span> <?php echo date("d/m/Y", strtotime($venta['fecha'])); ?> <span class="bold">HORA:</span> <?php echo date("h:i A", strtotime($venta['fecha'])); ?><br>
        <span class="bold">USUARIO:</span> <?php echo htmlspecialchars(strtoupper($venta['username'] ?? 'SIN USUARIO')); ?><br>
        <span class="bold">ROL:</span> <?php echo htmlspecialchars(strtoupper($venta['id_rol'] ?? 'SIN ROL')); ?><br>
        <span class="bold">ESTADO:</span> <?php echo htmlspecialchars($venta['estado']); ?>
    </div>
    <div class="line"></div>
    <div>
        <span class="bold">CLIENTE:</span> <?php echo htmlspecialchars(strtoupper($nombre_cliente)); ?><br>
        <span class="bold">RTN:</span> ___________________
    </div>
    <div class="line"></div>
    <table>
        <thead>
            <tr>
                <th style="text-align:left;border-bottom:1px solid #000;">DESCRIPCIÓN</th>
                <th style="text-align:right;border-bottom:1px solid #000;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalles as $d):
                $pl = floatval($d['precio_unitario_aplicado']);
                $cl = intval($d['cantidad']);
                $sl = $pl * $cl;
            ?>
            <tr>
                <td><?php echo $cl; ?> x <?php echo htmlspecialchars($d['nombre_producto']); ?><br><span style="font-size:9px;color:#555;">L.<?php echo number_format($pl,2); ?> c/u</span></td>
                <td class="right">L.<?php echo number_format($sl,2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="line"></div>
    <table>
        <tr><td class="right">SUBTOTAL:</td><td class="right" style="min-width:75px;">L.<?php echo number_format($subtotal_base,2); ?></td></tr>
        <tr><td class="right">DESCUENTOS:</td><td class="right">L.0.00</td></tr>
        <tr><td class="right">EXENTO:</td><td class="right">L.0.00</td></tr>
        <tr><td class="right">GRAVADO 15%:</td><td class="right">L.<?php echo number_format($subtotal_base,2); ?></td></tr>
        <tr><td class="right">GRAVADO 18%:</td><td class="right">L.0.00</td></tr>
        <tr><td class="right">I.S.V. 15%:</td><td class="right">L.<?php echo number_format($isv_monto,2); ?></td></tr>
        <tr><td colspan="2"><div class="line-solid"></div></td></tr>
        <tr style="font-size:13px;font-weight:bold;">
            <td class="right">TOTAL A PAGAR:</td>
            <td class="right">L.<?php echo number_format($total_venta,2); ?></td>
        </tr>
    </table>
    <br>
    <div class="sar-block center">
        <span class="bold">DATOS DEL RÉGIMEN DE FACTURACIÓN SAR</span><br>
        CAI: <?php echo htmlspecialchars($conf['cai']); ?><br>
        RANGO AUTORIZADO:<br>
        DEL: <?php echo htmlspecialchars($conf['rango_inicial']); ?><br>
        AL: <?php echo htmlspecialchars($conf['rango_final']); ?><br>
        <span class="bold">FECHA LÍMITE:</span> <?php echo date("d/m/Y", strtotime($conf['fecha_limite'])); ?>
    </div>
    <div class="center" style="margin-top:6px;line-height:1.6;">
        "<?php echo htmlspecialchars($conf['leyenda_sar'] ?? 'GRACIAS POR SU COMPRA'); ?>"<br>
        <small>ORIGINAL: CLIENTE / COPIA: EMISOR</small>
    </div>
    <div class="acciones no-print">
        <button class="btn-ticket btn-imprimir" onclick="window.print()">🖨️ IMPRIMIR</button>
        <button class="btn-ticket btn-cerrar"   onclick="window.close()">✕ CERRAR</button>
    </div>
</div>
</body>
</html>