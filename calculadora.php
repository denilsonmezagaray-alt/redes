<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora IP Profesional</title>
    <link rel="stylesheet" href="css/calculadora.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋</h2>
        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
    </div>
    <div style="text-align: center; margin-bottom: 10px;">
        <img src="img/calculadora_logo.png" alt="Logo Calculadora" class="logo-principal">
    </div>

    <h1>Calculadora de Subredes IP</h1>
    
    <div class="input-section">
        <input type="text" id="ipInput" placeholder="Ej: 192.168.1.10">
        <select id="prefixInput">
            <?php 
            for($i=1; $i<=32; $i++) {
                $selected = ($i == 24) ? "selected" : "";
                echo "<option value='$i' $selected>/$i</option>"; 
            }
            ?>
        </select>
        <button onclick="calcular()" class="calc-btn">Calcular</button>
<button onclick="abrirHistorial()" class="history-btn">📜 Historial</button>
        
    </div>

    <div class="results-grid" id="resultados">
        
        <div class="card">
            <h3>Máscara de Red <span class="info-icon">i<span class="tooltip-text">Indica qué parte de la IP es red y cuál es host.</span></span></h3>
            <div class="value" id="res_mask">---</div>
        </div>

        <div class="card">
            <h3>Dirección de Red <span class="info-icon">i<span class="tooltip-text">Identifica a toda la subred. No se usa para hosts.</span></span></h3>
            <div class="value" id="res_net">---</div>
        </div>

        <div class="card">
            <h3>Clase <span class="info-icon">i<span class="tooltip-text">Clasificación histórica (A, B, C) según el primer octeto.</span></span></h3>
            <div class="value" id="res_clase">---</div>
        </div>

        <div class="card">
            <h3>Tipo <span class="info-icon">i<span class="tooltip-text">Pública (Internet) o Privada (LAN).</span></span></h3>
            <div class="value" id="res_tipo">---</div>
        </div>

        <div class="card">
            <h3>Broadcast <span class="info-icon">i<span class="tooltip-text">Dirección para enviar datos a todos en la red.</span></span></h3>
            <div class="value" id="res_bc">---</div>
        </div>

        <div class="card">
            <h3>Primera IP <span class="info-icon">i<span class="tooltip-text">Primera dirección asignable a un dispositivo.</span></span></h3>
            <div class="value" id="res_fip">---</div>
        </div>

        <div class="card">
            <h3>Última IP <span class="info-icon">i<span class="tooltip-text">Última dirección asignable a un dispositivo.</span></span></h3>
            <div class="value" id="res_lip">---</div>
        </div>

        <div class="card">
            <h3>Bits Subred <span class="info-icon">i<span class="tooltip-text">Bits prestados para crear subredes.</span></span></h3>
            <div class="value" id="res_sbits">---</div>
        </div>

        <div class="card">
            <h3>Bits Host <span class="info-icon">i<span class="tooltip-text">Bits disponibles para contar dispositivos.</span></span></h3>
            <div class="value" id="res_hbits">---</div>
        </div>

        <div class="card">
            <h3>Hosts Utilizables <span class="info-icon">i<span class="tooltip-text">Cantidad total de dispositivos posibles.</span></span></h3>
            <div class="value" id="res_hosts">---</div>
        </div>

        <div class="card">
            <h3>Subredes Totales <span class="info-icon">i<span class="tooltip-text">Subredes posibles con esta máscara.</span></span></h3>
            <div class="value" id="res_subnets">---</div>
        </div>

    </div>
</div>
<div id="modalHistorial" class="modal">
    <div class="modal-content">
        <span class="close" onclick="cerrarHistorial()">&times;</span>
        <h2>📜 Tu Historial Reciente</h2>
        <table class="history-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>IP</th>
                    <th>Prefijo</th>
                </tr>
            </thead>
            <tbody id="tablaHistorialBody">
                </tbody>
        </table>
    </div>
</div>

<script src="js/logica.js"></script>
</body>
</html>