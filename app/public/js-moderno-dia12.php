<?php
/**
 * Día 12 - Bloque 1: JavaScript Moderno
 * Tienda de Ropa "Artyom"
 * 
 * Este archivo es para PRÁCTICA INTERACTIVA en el navegador.
 * Abre la consola (F12) y sigue las instrucciones.
 */
require_once __DIR__ . '/wp-load.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Día 12 - JavaScript Moderno - Consola Interactiva</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #1a1a2e; color: #eee; }
        .container { background: #16213e; padding: 30px; border-radius: 15px; margin-bottom: 20px; border: 1px solid #0f3460; }
        h1 { color: #e94560; text-align: center; }
        h2 { color: #00d9ff; border-bottom: 2px solid #e94560; padding-bottom: 10px; }
        h3 { color: #ffd700; }
        .instruction { background: #0f3460; padding: 15px 20px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #00d9ff; }
        .instruction code { background: #1a1a2e; padding: 2px 8px; border-radius: 4px; color: #00d9ff; font-family: 'Courier New', monospace; }
        .instruction code.result { color: #ffd700; background: #2d2d2d; }
        .consola-box { background: #0d0d0d; padding: 20px; border-radius: 10px; margin: 15px 0; font-family: 'Courier New', monospace; color: #0f0; }
        .btn { background: #e94560; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin: 10px 5px; transition: all 0.3s; }
        .btn:hover { background: #ff6b6b; transform: translateY(-2px); }
        .btn-secondary { background: #0f3460; border: 1px solid #00d9ff; }
        .output { background: #1a1a2e; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #28a745; white-space: pre-wrap; font-family: 'Courier New', monospace; }
        .error-msg { color: #ff6b6b; }
        .success-msg { color: #28a745; }
        .warning { background: #ffc107; color: #000; padding: 10px 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Día 12 - JavaScript Moderno</h1>
        <p style="text-align:center; color: #aaa;">Abre la <strong>Consola del navegador (F12)</strong> y sigue las instrucciones</p>
    </div>

    <div class="container">
        <h2>📝 Instrucciones de la Consola</h2>
        
        <div class="instruction">
            <h3>Tarea 1: const y let (nunca var)</h3>
            <p>En la consola escribe:</p>
            <code>const nombreProducto = "Camisa Artyom";</code><br><br>
            <code>let precioProducto = 59.99;</code><br><br>
            <code>precioProducto = 49.99; // let permite reassign</code><br><br>
            <code>// const no permite reassign: nombreProducto = "Vestido"; // Error!</code>
        </div>

        <div class="instruction">
            <h3>Tarea 2: Arrow Functions</h3>
            <p>En la consola escribe:</p>
            <code>const sumar = (a, b) => a + b;</code><br><br>
            <code>sumar(5, 3)</code><br><br>
            <code>const calcularDescuento = (precio, porcentaje) => precio - (precio * porcentaje / 100);</code><br><br>
            <code>calcularDescuento(100, 20)</code>
        </div>

        <div class="instruction">
            <h3>Tarea 3: fetch con Promises</h3>
            <p>En la consola escribe:</p>
            <code>fetch('https://api.github.com').then(r => r.json()).then(console.log)</code>
            <p style="margin-top:10px;">Este código hace una petición HTTP a la API de GitHub y muestra el resultado en la consola.</p>
        </div>

        <div class="instruction">
            <h3>Tarea 4: async/await (moderno)</h3>
            <p>Primero define la función async:</p>
            <code>const obtenerDatos = async () => { const r = await fetch('https://api.github.com'); const data = await r.json(); return data; };</code>
            <p style="margin-top:10px;">Luego llámala:</p>
            <code>obtenerDatos().then(console.log)</code>
            <p style="margin-top:10px;">O usa await directamente (dentro de una función async):</p>
            <code>const mostrarGitHubUser = async () => { const user = await obtenerDatos(); console.log('Usuario:', user.login); };</code>
        </div>

        <div class="instruction">
            <h3>Tarea 5: JSON.stringify y JSON.parse</h3>
            <p>En la consola escribe:</p>
            <code>JSON.stringify({a: 1, producto: "Camisa", precio: 59.99})</code><br><br>
            <code>JSON.parse('{"a":1, "producto": "Camisa", "precio": 59.99}')</code><br><br>
            <code>// Combinar con API:</code><br>
            <code>const producto = {nombre: "Vestido", precio: 129.99, stock: 15};</code><br>
            <code>const jsonString = JSON.stringify(producto);</code><br>
            <code>JSON.parse(jsonString)</code>
        </div>
    </div>

    <div class="container">
        <h2>🧪 Pruebas Interactivas</h2>
        <p>También puedes usar estos botones para ejecutar código de ejemplo:</p>
        
        <button class="btn" onclick="probarConstLet()">Probar const/let</button>
        <button class="btn" onclick="probarArrowFunctions()">Probar Arrow Functions</button>
        <button class="btn" onclick="probarFetch()">Probar fetch()</button>
        <button class="btn" onclick="probarAsyncAwait()">Probar async/await</button>
        <button class="btn" onclick="probarJSON()">Probar JSON</button>
        
        <div id="output-area" class="output" style="display:none;"></div>
    </div>

    <div class="container">
        <h2>📚 Resumen JavaScript Moderno</h2>
        <table style="width:100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding:10px;"><code>const</code></td>
                <td>Valor que NO puede ser reasignado</td>
            </tr>
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding:10px;"><code>let</code></td>
                <td>Valor que PUEDE ser reasignado</td>
            </tr>
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding:10px;"><code>=></code></td>
                <td>Arrow function (función flecha)</td>
            </tr>
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding:10px;"><code>fetch()</code></td>
                <td>API para hacer peticiones HTTP</td>
            </tr>
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding:10px;"><code>async/await</code></td>
                <td>Sintaxis moderna para Promises</td>
            </tr>
            <tr>
                <td style="padding:10px;"><code>JSON.stringify/parse</code></td>
                <td>Convertir objetos a texto y viceversa</td>
            </tr>
        </table>
    </div>

    <div class="container" style="text-align:center;">
        <h2>🎯 Siguiente Paso</h2>
        <p><a href="practica-ajax-dia12.php" style="color: #00d9ff;">← Ir a la práctica completa de AJAX</a></p>
    </div>

    <?php wp_footer(); ?>
    
    <script>
    // ============================================
    // Funciones de prueba interactivas
    // ============================================
    
    function mostrarOutput(texto) {
        const output = document.getElementById('output-area');
        output.style.display = 'block';
        output.textContent = texto;
    }

    function probarConstLet() {
        const nombreProducto = "Camisa Formal Artyom";
        let precio = 59.99;
        let resultado = '=== PRUEBA const y let ===\n\n';
        resultado += 'const nombreProducto = "' + nombreProducto + '"\n';
        resultado += 'let precio = ' + precio + '\n\n';
        resultado += 'Valor: ' + nombreProducto + ' - $' + precio + '\n\n';
        
        // let permite reassign
        precio = 49.99;
        resultado += 'Precio modificado (let permite reassign): $' + precio + '\n\n';
        
        // const no permite reassign (esto fallaría)
        resultado += 'const NO permite reasignación\n';
        resultado += 'Si intentas: nombreProducto = "Vestido" → Error!\n\n';
        
        resultado += '✅ const y let funcionando correctamente';
        mostrarOutput(resultado);
    }

    function probarArrowFunctions() {
        const sumar = (a, b) => a + b;
        const calcularDescuento = (precio, porcentaje) => precio - (precio * porcentaje / 100);
        const formatearPrecio = precio => '$' + precio.toFixed(2);
        
        let resultado = '=== PRUEBA Arrow Functions ===\n\n';
        resultado += 'const sumar = (a, b) => a + b\n';
        resultado += 'sumar(5, 3) = ' + sumar(5, 3) + '\n\n';
        
        resultado += 'const calcularDescuento = (precio, %) => precio - (precio * % / 100)\n';
        resultado += 'calcularDescuento(100, 20) = ' + calcularDescuento(100, 20) + '\n\n';
        
        resultado += 'const formatearPrecio = precio => "$" + precio.toFixed(2)\n';
        resultado += 'formatearPrecio(59.99) = ' + formatearPrecio(59.99) + '\n\n';
        
        resultado += '✅ Arrow functions funcionando';
        mostrarOutput(resultado);
    }

    function probarFetch() {
        mostrarOutput('=== PRUEBA fetch ===\n\nEjecutando fetch en la consola...\n\nAbre la consola (F12) y escribe:\n\nfetch("https://api.github.com").then(r => r.json()).then(console.log)');
        
        // Ejecutar fetch real
        fetch('https://api.github.com/zen')
            .then(response => response.text())
            .then(data => {
                const output = document.getElementById('output-area');
                output.textContent = '=== PRUEBA fetch ===\n\nRespuesta de GitHub Zen API:\n\n"' + data + '"\n\n✅ Fetch funcionando correctamente';
            })
            .catch(error => {
                mostrarOutput('Error: ' + error.message);
            });
    }

    function probarAsyncAwait() {
        mostrarOutput('=== PRUEBA async/await ===\n\n\nEjecutando en 1 segundo...');
        
        const obtenerPrecioProducto = async () => {
            // Simular delay
            await new Promise(resolve => setTimeout(resolve, 1000));
            return 59.99;
        };
        
        async function mostrarResultado() {
            const precio = await obtenerPrecioProducto();
            let resultado = '=== PRUEBA async/await ===\n\n';
            resultado += 'async function obtenerPrecioProducto() {\n';
            resultado += '  await new Promise(r => setTimeout(r, 1000));\n';
            resultado += '  return 59.99;\n';
            resultado += '}\n\n';
            resultado += 'const precio = await obtenerPrecioProducto();\n';
            resultado += 'precio = ' + precio + '\n\n';
            resultado += '✅ async/await funcionando';
            mostrarOutput(resultado);
        }
        
        mostrarResultado();
    }

    function probarJSON() {
        const producto = {
            nombre: "Vestido Elegante",
            precio: 129.99,
            stock: 15,
            colores: ["Negro", "Rojo", "Azul"]
        };
        
        let resultado = '=== PRUEBA JSON ===\n\n';
        resultado += 'Objeto original:\n';
        resultado += JSON.stringify(producto, null, 2) + '\n\n';
        
        resultado += 'JSON.stringify(obj):\n';
        resultado += JSON.stringify(producto) + '\n\n';
        
        resultado += 'JSON.parse(string):\n';
        resultado += 'Objeto reconstruido:\n';
        resultado += JSON.stringify(JSON.parse(JSON.stringify(producto)), null, 2) + '\n\n';
        
        resultado += '✅ JSON funcionando correctamente';
        mostrarOutput(resultado);
    }

    // ============================================
    // Instrucciones para la consola
    // ============================================
    console.log('%c🚀 Día 12 - JavaScript Moderno', 'font-size: 20px; color: #e94560; font-weight: bold;');
    console.log('%cAbre esta página en el navegador y sigue las instrucciones', 'font-size: 14px; color: #00d9ff;');
    </script>
</body>
</html>