// js/logica.js

function calcular() {
    const ipStr = document.getElementById('ipInput').value.trim();
    const cidr = parseInt(document.getElementById('prefixInput').value);
    
    if (!validarIP(ipStr)) {
        alert("⚠️ Por favor ingresa una dirección IP válida (Ej: 192.168.0.1)");
        return;
    }

    // --- CÁLCULOS MATEMÁTICOS ---
    const ipParts = ipStr.split('.').map(Number);
    const ipNum = ((ipParts[0] << 24) | (ipParts[1] << 16) | (ipParts[2] << 8) | ipParts[3]) >>> 0;

    const maskNum = (~0 << (32 - cidr)) >>> 0;
    const maskParts = [ (maskNum >>> 24) & 255, (maskNum >>> 16) & 255, (maskNum >>> 8) & 255, maskNum & 255 ];
    const maskStr = maskParts.join('.');

    const netNum = (ipNum & maskNum) >>> 0;
    const netParts = [ (netNum >>> 24) & 255, (netNum >>> 16) & 255, (netNum >>> 8) & 255, netNum & 255 ];
    const netStr = netParts.join('.');

    const broadcastNum = (netNum | (~maskNum)) >>> 0;
    const bcParts = [ (broadcastNum >>> 24) & 255, (broadcastNum >>> 16) & 255, (broadcastNum >>> 8) & 255, broadcastNum & 255 ];
    const bcStr = bcParts.join('.');

    const firstIPNum = (netNum + 1) >>> 0;
    const lastIPNum = (broadcastNum - 1) >>> 0;

    let firstStr = "N/A", lastStr = "N/A";
    if (cidr < 31) {
        firstStr = [ (firstIPNum >>> 24) & 255, (firstIPNum >>> 16) & 255, (firstIPNum >>> 8) & 255, firstIPNum & 255 ].join('.');
        lastStr = [ (lastIPNum >>> 24) & 255, (lastIPNum >>> 16) & 255, (lastIPNum >>> 8) & 255, lastIPNum & 255 ].join('.');
    }

    const oct1 = ipParts[0];
    const oct2 = ipParts[1];
    let clase = "E";
    let defaultCidr = 0;

    if (oct1 >= 1 && oct1 <= 126) { clase = "A"; defaultCidr = 8; }
    else if (oct1 >= 128 && oct1 <= 191) { clase = "B"; defaultCidr = 16; }
    else if (oct1 >= 192 && oct1 <= 223) { clase = "C"; defaultCidr = 24; }
    else if (oct1 >= 224 && oct1 <= 239) { clase = "D (Multicast)"; }

    let tipo = "Pública";
    if (oct1 === 10) tipo = "Privada";
    else if (oct1 === 172 && oct2 >= 16 && oct2 <= 31) tipo = "Privada";
    else if (oct1 === 192 && oct2 === 168) tipo = "Privada";
    else if (oct1 === 127) tipo = "Loopback";
    else if (oct1 >= 224 && oct1 <= 239) tipo = "Multicast";

    const hostBits = 32 - cidr;
    const subredBits = (cidr > defaultCidr && defaultCidr > 0) ? cidr - defaultCidr : 0;
    
    let hostsUtilizables = 0;
    if (cidr < 31) hostsUtilizables = Math.pow(2, hostBits) - 2;
    else if (cidr === 31) hostsUtilizables = 2;
    else hostsUtilizables = 1;

    const subredesTotales = (subredBits > 0) ? Math.pow(2, subredBits) : 1;

    // --- INYECTAR VALORES EN EL HTML ---
    document.getElementById('res_mask').textContent = maskStr;
    document.getElementById('res_net').textContent = netStr;
    document.getElementById('res_clase').textContent = clase;
    document.getElementById('res_tipo').textContent = tipo;
    document.getElementById('res_bc').textContent = bcStr;
    document.getElementById('res_fip').textContent = firstStr;
    document.getElementById('res_lip').textContent = lastStr;
    document.getElementById('res_sbits').textContent = subredBits;
    document.getElementById('res_hbits').textContent = hostBits;
    document.getElementById('res_hosts').textContent = hostsUtilizables.toLocaleString();
    document.getElementById('res_subnets').textContent = subredesTotales.toLocaleString();

    // 🔥 IMPORTANTE: ¡Aquí llamamos a la función para guardar! 🔥
    guardarBusquedaEnBD(ipStr, cidr);
}

// --- FUNCIONES AUXILIARES (AHORA ESTÁN FUERA, DONDE DEBEN ESTAR) ---

function validarIP(ip) {
    const regex = /^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
    return regex.test(ip);
}

// 1. Guardar búsqueda (AJAX)
function guardarBusquedaEnBD(ip, prefijo) {
    const formData = new FormData();
    formData.append('ip', ip);
    formData.append('prefijo', prefijo);

    fetch('php/guardar_historial.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => console.log("Guardado:", data))
    .catch(err => console.error("Error guardando:", err));
}

// 2. Abrir Modal y Cargar datos
function abrirHistorial() {
    const modal = document.getElementById("modalHistorial");
    const tbody = document.getElementById("tablaHistorialBody");
    
    // Mostrar modal
    modal.style.display = "block";
    tbody.innerHTML = "<tr><td colspan='3' style='text-align:center'>Cargando...</td></tr>";

    // Pedir datos a PHP
    fetch('php/obtener_historial.php')
        .then(response => response.json())
        .then(data => {
            let html = "";
            if(data.length === 0) {
                html = "<tr><td colspan='3' style='text-align:center'>No hay historial reciente.</td></tr>";
            } else {
                data.forEach(item => {
                    html += `
                    <tr>
                        <td>${item.fecha}</td>
                        <td style="font-weight:bold; color:#007bff;">${item.ip_buscada}</td>
                        <td>/${item.prefijo}</td>
                    </tr>`;
                });
            }
            tbody.innerHTML = html;
        })
        .catch(err => {
            console.error("Error cargando historial:", err);
            tbody.innerHTML = "<tr><td colspan='3' style='color:red'>Error de conexión con la base de datos.</td></tr>";
        });
}

// 3. Cerrar Modal
function cerrarHistorial() {
    document.getElementById("modalHistorial").style.display = "none";
}

// Cerrar si hacen clic fuera del cuadro
window.onclick = function(event) {
    const modal = document.getElementById("modalHistorial");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}