<?php
$numero = null;
$resultado = null;
$error = null;

function calcularFactorial(int $n): string {
    $digitos = [1];
    for ($i = 2; $i <= $n; $i++) {
        $acarreo = 0;
        $len = count($digitos);
        for ($j = 0; $j < $len; $j++) {
            $producto = $digitos[$j] * $i + $acarreo;
            $digitos[$j] = $producto % 10;
            $acarreo = intdiv($producto, 10);
        }
        while ($acarreo > 0) {
            $digitos[] = $acarreo % 10;
            $acarreo = intdiv($acarreo, 10);
        }
    }
    return implode('', array_reverse($digitos));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrada = trim($_POST['numero'] ?? '');

    if ($entrada === '' || !preg_match('/^-?\d+$/', $entrada)) {
        $error = 'Ingresa un número entero válido.';
    } else {
        $numero = (int) $entrada;
        if ($numero < 0) {
            $error = 'El factorial no está definido para números negativos.';
        } elseif ($numero > 1000) {
            $error = 'Ingresa un número menor o igual a 1000 para evitar sobrecargar el servidor.';
        } else {
            $resultado = calcularFactorial($numero);
        }
    }
}
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de Factorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f4f5f7;
        color: #1c1e21;
      }
      .calc-card {
        max-width: 600px;
        margin: 0 auto;
        border: 1px solid #e2e5e9;
        border-top: 4px solid #d90416;
        border-radius: 6px;
      }
      .result-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        font-family: monospace;
        font-size: 1.15rem;
        font-weight: 700;
        word-break: break-all;
      }
    </style>
  </head>

  <body>
    <header class="bg-dark text-white py-4 mb-4">
      <div class="container text-center">
        <h1 class="h3 mb-1">Calculadora de Factorial</h1>
        <p class="mb-0 text-light">Calcula el factorial ($n!$) de cualquier número entero positivo</p>
      </div>
    </header>

    <main class="container">
      <div class="card calc-card shadow-sm">
        <div class="card-body p-4">
          <form method="POST" action="">
            <div class="form-group">
              <label for="numero" class="font-weight-bold">Ingresa un número (0 - 1000):</label>
              <input
                type="number"
                class="form-control form-control-lg"
                id="numero"
                name="numero"
                min="0"
                max="1000"
                step="1"
                placeholder="Ej. 5"
                value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                required
              >
            </div>
            <button type="submit" class="btn btn-danger btn-lg btn-block font-weight-bold">
              Calcular Factorial
            </button>
          </form>

          <?php if ($error !== null): ?>
            <div class="alert alert-warning mt-4 mb-0">
              <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          <?php elseif ($resultado !== null): ?>
            <div class="mt-4">
              <h2 class="h6 text-muted mb-2">Resultado de <?php echo $numero; ?>!:</h2>
              <div class="result-box"><?php echo $resultado; ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </body>
</html>
