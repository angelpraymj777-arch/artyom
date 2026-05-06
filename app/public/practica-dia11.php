<?php
/**
 * Día 11 - Práctica de sintaxis PHP 8
 * Ejercicios de variables, tipos, arrays asociativos, operador null coalescing y arrow functions
 */

// ============================================
// 1. Variables y tipos
// ============================================
$entero = 42;
$flotante = 3.14;
$cadena = "Hola Mundo";
$booleano = true;
$arreglo = [1, 2, 3, 4, 5];
$nulo = null;

echo "=== Variables y Tipos ===\n";
echo "Entero: $entero (tipo: " . gettype($entero) . ")\n";
echo "Flotante: $flotante (tipo: " . gettype($flotante) . ")\n";
echo "Cadena: $cadena (tipo: " . gettype($cadena) . ")\n";
echo "Booleano: " . ($booleano ? 'true' : 'false') . " (tipo: " . gettype($booleano) . ")\n";
echo "Arreglo: " . implode(', ', $arreglo) . " (tipo: " . gettype($arreglo) . ")\n";
echo "Nulo: " . ($nulo === null ? 'NULL' : 'no es null') . " (tipo: " . gettype($nulo) . ")\n";

echo "\n";

// ============================================
// 2. Arrays asociativos
// ============================================
$usuario = [
    'name' => 'Juan',
    'age' => 30,
    'email' => 'juan@example.com',
    'city' => 'Buenos Aires'
];

echo "=== Array Asociativo ===\n";
echo "Nombre: " . $usuario['name'] . "\n";
echo "Edad: " . $usuario['age'] . "\n";
echo "Email: " . $usuario['email'] . "\n";
echo "Ciudad: " . $usuario['city'] . "\n";

echo "\n";

// ============================================
// 3. Operador Null Coalescing
// ============================================
$datos = [
    'nombre' => 'María',
    'edad' => 25
];

// Con el operador ?? podemos definir un valor por defecto si la clave no existe
$nombre = $datos['nombre'] ?? 'Invitado';
$apellido = $datos['apellido'] ?? 'Sin apellido';
$telefono = $datos['telefono'] ?? 'No disponible';

echo "=== Operador Null Coalescing ===\n";
echo "Nombre (existe): $nombre\n";
echo "Apellido (no existe): $apellido\n";
echo "Teléfono (no existe): $telefono\n";

echo "\n";

// ============================================
// 4. Arrow Functions
// ============================================
$doble = fn($x) => $x * 2;
$triple = fn($x) => $x * 3;
$suma = fn($a, $b) => $a + $b;
$es_par = fn($n) => ($n % 2 === 0);

echo "=== Arrow Functions ===\n";
echo "Doble de 5: " . $doble(5) . "\n";
echo "Triple de 4: " . $triple(4) . "\n";
echo "Suma de 3 + 7: " . $suma(3, 7) . "\n";
echo "10 es par: " . ($es_par(10) ? 'Sí' : 'No') . "\n";
echo "7 es par: " . ($es_par(7) ? 'Sí' : 'No') . "\n";

// Arrow function con array
$numeros = [1, 2, 3, 4, 5];
$cuadrados = array_map(fn($n) => $n ** 2, $numeros);
echo "Cuadrados de [1,2,3,4,5]: " . implode(', ', $cuadrados) . "\n";

echo "\n";

// ============================================
// RESUMEN
// ============================================
echo "=== Resumen de Conceptos Practicados ===\n";
echo "✓ Variables y tipos de datos en PHP 8\n";
echo "✓ Arrays asociativos con acceso por clave\n";
echo "✓ Operador null coalescing (??)\n";
echo "✓ Arrow functions (fn() => )\n";
echo "\n¡Practica completada!\n";
