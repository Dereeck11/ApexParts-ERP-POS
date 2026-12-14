<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico de Arqueos de Caja</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            padding: 40px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            color: #38bdf8;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.5rem;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .result-box {
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #334155;
            margin-bottom: 20px;
        }
        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .status.success {
            background: #10b981;
            color: #0f172a;
        }
        .status.warning {
            background: #f59e0b;
            color: #0f172a;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #334155;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #94a3b8;
            font-size: 0.95rem;
        }
        .info-value {
            color: #e2e8f0;
            font-weight: 600;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #38bdf8;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .back-link:hover {
            color: #0ea5e9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Diagnóstico de Arqueos de Caja</h1>
        
        <div class="result-box">
            <div class="status <?php echo $resultado['tabla_existe'] ? 'success' : 'warning'; ?>">
                <?php echo $resultado['tabla_existe'] ? '✓ Tabla Existe' : '⚠ Tabla No Existe'; ?>
            </div>
            
            <div class="info-item">
                <span class="info-label">Estado de la tabla:</span>
                <span class="info-value"><?php echo $resultado['tabla_existe'] ? 'Existe' : 'No existe'; ?></span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Total de arqueos:</span>
                <span class="info-value"><?php echo $resultado['total_arqueos']; ?></span>
            </div>
            
            <div class="info-item">
                <span class="info-label">Mensaje:</span>
                <span class="info-value"><?php echo $resultado['mensaje']; ?></span>
            </div>
        </div>
        
        <a href="index.php?url=caja" class="back-link">← Volver a Caja</a>
    </div>
</body>
</html>
