<?php
// -------------------------------------------------------------
// Taller: Automatización de Pruebas de API con PHP (versión visual)
// Autor: Luis Maldonado
// -------------------------------------------------------------

$base_url = "https://jsonplaceholder.typicode.com";
$start_time = microtime(true);

function ejecutarRequest($metodo, $endpoint, $data = null) {
    global $base_url;
    $url = "$base_url$endpoint";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $metodo);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $inicio = microtime(true);
    $response = curl_exec($ch);
    $tiempo = round((microtime(true) - $inicio) * 1000, 2);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'url' => $url,
        'metodo' => $metodo,
        'status' => $status,
        'tiempo' => $tiempo,
        'body' => json_decode($response, true)
    ];
}

function validar($descripcion, $condicion) {
    return [
        'descripcion' => $descripcion,
        'resultado' => $condicion ? '✅ PASA' : '❌ FALLA',
        'color' => $condicion ? '#c8f7c5' : '#f7c5c5'
    ];
}

// -------------------------------------------------------------
// Pruebas
// -------------------------------------------------------------
$pruebas = [];

// GET /users
$r1 = ejecutarRequest("GET", "/users");
$pruebas[] = [
    'nombre' => 'GET /users',
    'resultados' => [
        validar("Código 200 OK", $r1['status'] === 200),
        validar("Tiempo < 800ms", $r1['tiempo'] < 800)
    ],
    'tiempo' => $r1['tiempo'],
    'status' => $r1['status']
];

// POST /posts
$data_post = ['title' => 'Nuevo Post', 'body' => 'Contenido de prueba', 'userId' => 1];
$r2 = ejecutarRequest("POST", "/posts", $data_post);
$post_id = $r2['body']['id'] ?? null;
$pruebas[] = [
    'nombre' => 'POST /posts',
    'resultados' => [
        validar("Código 201 Created", $r2['status'] === 201),
        validar("Tiempo < 800ms", $r2['tiempo'] < 800),
        validar("ID de Post generado", !empty($post_id))
    ],
    'tiempo' => $r2['tiempo'],
    'status' => $r2['status']
];

// PUT /posts/1
$data_put = ['id' => 1, 'title' => 'Título actualizado', 'body' => 'Contenido nuevo', 'userId' => 1];
$r3 = ejecutarRequest("PUT", "/posts/1", $data_put);
$pruebas[] = [
    'nombre' => 'PUT /posts/1',
    'resultados' => [
        validar("Código 200 OK", $r3['status'] === 200),
        validar("Tiempo < 800ms", $r3['tiempo'] < 800)
    ],
    'tiempo' => $r3['tiempo'],
    'status' => $r3['status']
];

// DELETE /posts/1
$r4 = ejecutarRequest("DELETE", "/posts/1");
$pruebas[] = [
    'nombre' => 'DELETE /posts/1',
    'resultados' => [
        validar("Código 200 o 204", in_array($r4['status'], [200, 204])),
        validar("Tiempo < 800ms", $r4['tiempo'] < 800)
    ],
    'tiempo' => $r4['tiempo'],
    'status' => $r4['status']
];

$duracion_total = round((microtime(true) - $start_time), 2);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Taller: Automatización de Pruebas API con PHP</title>
<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f7f9;
    margin: 40px;
}
h1 {
    text-align: center;
    color: #333;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th {
    background: #007BFF;
    color: #fff;
}
td.test {
    text-align: left;
}
tr:hover {
    background: #f1f1f1;
}
footer {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
    color: #666;
}
.badge {
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
}
.status-200 { background: #28a745; }
.status-201 { background: #17a2b8; }
.status-204 { background: #6c757d; }
.status-error { background: #dc3545; }
</style>
</head>
<body>
<h1>📊 Taller: Automatización de Pruebas de API con PHP</h1>

<table>
    <tr>
        <th>Prueba</th>
        <th>Validaciones</th>
        <th>Estado HTTP</th>
        <th>Tiempo (ms)</th>
    </tr>

    <?php foreach ($pruebas as $p): ?>
        <tr>
            <td><strong><?= $p['nombre'] ?></strong></td>
            <td class="test">
                <?php foreach ($p['resultados'] as $res): ?>
                    <div style="background:<?= $res['color'] ?>; padding:5px; margin-bottom:3px; border-radius:4px;">
                        <?= $res['resultado'] ?> — <?= $res['descripcion'] ?>
                    </div>
                <?php endforeach; ?>
            </td>
            <td>
                <?php
                $statusClass = in_array($p['status'], [200,201,204]) ? "status-{$p['status']}" : "status-error";
                ?>
                <span class="badge <?= $statusClass ?>">HTTP <?= $p['status'] ?></span>
            </td>
            <td><?= $p['tiempo'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<footer>
    ⏱️ Duración total: <?= $duracion_total ?> s<br>
    Desarrollado por <strong>Luis Maldonado</strong> · Taller de Calidad de Software
</footer>
</body>
</html>
