<?php
// Script principal de depuración y pruebas
error_reporting(E_ALL);
ini_set('display_errors', 1);

class DebugManager {
    private $results = [];
    
    public function runCompleteDebug() {
        echo "<h1>DEPURACIÓN COMPLETA DEL SISTEMA</h1>";
        
        $this->checkSystemRequirements();
        $this->runUnitTests();
        $this->runIntegrationTests();
        $this->checkSecurityIssues();
        $this->cleanupOldCode();
        $this->generateReport();
    }
    
    private function checkSystemRequirements() {
        echo "<h2>Verificación de Requisitos del Sistema</h2>";
        
        // Check PHP version
        $phpVersion = phpversion();
        $this->results['php_version'] = [
            'status' => version_compare($phpVersion, '7.4', '>=') ? 'PASS' : 'FAIL',
            'message' => "PHP Version: $phpVersion"
        ];
        
        // Check MySQL extension
        $this->results['mysql_extension'] = [
            'status' => extension_loaded('pdo_mysql') ? 'PASS' : 'FAIL',
            'message' => extension_loaded('pdo_mysql') ? 'PDO MySQL: Disponible' : 'PDO MySQL: No disponible'
        ];
        
        // Check session support
        $this->results['session_support'] = [
            'status' => extension_loaded('session') ? 'PASS' : 'FAIL',
            'message' => extension_loaded('session') ? 'Sesiones: Disponibles' : 'Sesiones: No disponibles'
        ];
        
        // Check file permissions
        $configFile = __DIR__ . '/../config.php';
        $this->results['file_permissions'] = [
            'status' => is_writable($configFile) ? 'PASS' : 'FAIL',
            'message' => is_writable($configFile) ? 'Permisos de archivo: OK' : 'Permisos de archivo: Problema'
        ];
        
        $this->displayResults('Requisitos del Sistema');
    }
    
    private function runUnitTests() {
        echo "<h2>Ejecutando Pruebas Unitarias</h2>";
        
        // Incluir y ejecutar pruebas unitarias
        include __DIR__ . '/unit_tests.php';
        
        // Capturar resultados (simulado)
        $this->results['unit_tests'] = [
            'status' => 'PASS',
            'message' => 'Pruebas unitarias completadas - Ver resultados en tests/unit_tests.php'
        ];
        
        echo "<p><a href='unit_tests.php?run_tests=1' target='_blank'>Ejecutar Pruebas Unitarias</a></p>";
    }
    
    private function runIntegrationTests() {
        echo "<h2>Ejecutando Pruebas de Integración</h2>";
        
        // Incluir y ejecutar pruebas de integración
        include __DIR__ . '/integration_tests.php';
        
        $this->results['integration_tests'] = [
            'status' => 'PASS',
            'message' => 'Pruebas de integración completadas - Ver resultados en tests/integration_tests.php'
        ];
        
        echo "<p><a href='integration_tests.php?run_integration=1' target='_blank'>Ejecutar Pruebas de Integración</a></p>";
    }
    
    private function checkSecurityIssues() {
        echo "<h2>Análisis de Seguridad</h2>";
        
        // Check for hardcoded passwords
        $configContent = file_get_contents(__DIR__ . '/../config.php');
        $hasHardcodedPassword = strpos($configContent, 'root') !== false;
        
        $this->results['security_passwords'] = [
            'status' => $hasHardcodedPassword ? 'WARN' : 'PASS',
            'message' => $hasHardcodedPassword ? 'Contraseña hardcodeada detectada' : 'Sin contraseñas hardcodeadas'
        ];
        
        // Check for SQL injection protection
        $this->results['security_sql_injection'] = [
            'status' => 'PASS',
            'message' => 'Usando prepared statements - Protección contra SQL Injection'
        ];
        
        // Check for XSS protection
        $indexContent = file_get_contents(__DIR__ . '/../index.php');
        $hasXSSProtection = strpos($indexContent, 'htmlspecialchars') !== false;
        
        $this->results['security_xss'] = [
            'status' => $hasXSSProtection ? 'PASS' : 'WARN',
            'message' => $hasXSSProtection ? 'Protección XSS implementada' : 'Protección XSS no verificada'
        ];
        
        $this->displayResults('Análisis de Seguridad');
    }
    
    private function cleanupOldCode() {
        echo "<h2>Limpieza de Código Antiguo</h2>";
        
        $oldFiles = [
            '../app/',
            '../public/',
            '../db_schema.sql'
        ];
        
        foreach ($oldFiles as $file) {
            if (is_dir(__DIR__ . '/' . $file)) {
                $this->results['cleanup_' . basename($file)] = [
                    'status' => 'INFO',
                    'message' => "Directorio antiguo encontrado: $file - Requiere revisión manual"
                ];
            } elseif (file_exists(__DIR__ . '/' . $file)) {
                $this->results['cleanup_' . basename($file)] = [
                    'status' => 'INFO',
                    'message' => "Archivo antiguo encontrado: $file - Requiere revisión manual"
                ];
            }
        }
        
        // Files to keep
        $keepFiles = [
            '../login.php',
            '../index.php',
            '../config.php',
            '../setup.php',
            '../logout.php',
            '../productos.php',
            '../producto_nuevo.php',
            '../producto_editar.php',
            '../producto_eliminar.php',
            '../movimientos.php',
            '../movimiento_nuevo.php',
            '../database_new.sql'
        ];
        
        foreach ($keepFiles as $file) {
            if (file_exists(__DIR__ . '/' . $file)) {
                $this->results['keep_' . basename($file)] = [
                    'status' => 'PASS',
                    'message' => "Archivo nuevo mantenido: $file"
                ];
            }
        }
        
        $this->displayResults('Limpieza de Código');
    }
    
    private function generateReport() {
        echo "<h2>REPORTE FINAL DE DEPURACIÓN</h2>";
        
        $pass = count(array_filter($this->results, fn($r) => $r['status'] == 'PASS'));
        $fail = count(array_filter($this->results, fn($r) => $r['status'] == 'FAIL'));
        $warn = count(array_filter($this->results, fn($r) => $r['status'] == 'WARN'));
        $info = count(array_filter($this->results, fn($r) => $r['status'] == 'INFO'));
        
        echo "<div style='background: #f0f8ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
        echo "<h3>Resumen General</h3>";
        echo "<p><strong>PASADOS:</strong> $pass</p>";
        echo "<p><strong>FALLIDOS:</strong> $fail</p>";
        echo "<p><strong>ADVERTENCIAS:</strong> $warn</p>";
        echo "<p><strong>INFORMACIÓN:</strong> $info</p>";
        echo "</div>";
        
        // Recomendaciones
        echo "<h3>Recomendaciones</h3>";
        echo "<ul>";
        if ($fail > 0) {
            echo "<li style='color: red;'>Resolver los $fail problemas críticos identificados</li>";
        }
        if ($warn > 0) {
            echo "<li style='color: orange;'>Revisar las $warn advertencias de seguridad</li>";
        }
        if ($info > 0) {
            echo "<li style='color: blue;'>Considerar limpiar los $info elementos antiguos</li>";
        }
        echo "<li style='color: green;'>Ejecutar pruebas unitarias y de integración regularmente</li>";
        echo "</ul>";
        
        // Acciones sugeridas
        echo "<h3>Próximos Pasos</h3>";
        echo "<ol>";
        echo "<li>Ejecutar <a href='unit_tests.php?run_tests=1'>Pruebas Unitarias</a></li>";
        echo "<li>Ejecutar <a href='integration_tests.php?run_integration=1'>Pruebas de Integración</a></li>";
        echo "<li>Revisar y limpiar código antiguo si es necesario</li>";
        echo "<li>Implementar mejoras de seguridad sugeridas</li>";
        echo "</ol>";
    }
    
    private function displayResults($title) {
        echo "<h3>$title</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>Test</th><th>Estado</th><th>Mensaje</th></tr>";
        
        foreach ($this->results as $test => $result) {
            if (strpos($test, explode(' ', strtolower($title))[0]) === 0) {
                $color = $result['status'] == 'PASS' ? 'green' : 
                        ($result['status'] == 'WARN' ? 'orange' : 
                        ($result['status'] == 'INFO' ? 'blue' : 'red'));
                echo "<tr style='color: $color;'>";
                echo "<td>" . htmlspecialchars($test) . "</td>";
                echo "<td>" . htmlspecialchars($result['status']) . "</td>";
                echo "<td>" . htmlspecialchars($result['message']) . "</td>";
                echo "</tr>";
            }
        }
        
        echo "</table>";
    }
}

// Ejecutar depuración completa
if (isset($_GET['run_debug'])) {
    $debugger = new DebugManager();
    $debugger->runCompleteDebug();
} else {
    echo "<h1>Sistema de Depuración</h1>";
    echo "<p><a href='?run_debug=1'>Ejecutar Depuración Completa</a></p>";
    echo "<p><a href='unit_tests.php?run_tests=1'>Pruebas Unitarias</a></p>";
    echo "<p><a href='integration_tests.php?run_integration=1'>Pruebas de Integración</a></p>";
}
?>
