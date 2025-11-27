# Ejemplos de Uso - WooCommerce ZipCode Order Number

## Casos de Uso Comunes

### Caso 1: Negocio de Reparto Local

**Escenario:**
Una pizzería que reparte en diferentes zonas de Madrid y quiere organizar los pedidos por código postal para optimizar las rutas de entrega.

**Configuración Recomendada:**

```
Activar Plugin: ✓
Prefijo: PIZZA-
Sufijo: (vacío)
Longitud Mínima: 5
Longitud Máxima: 5
Permitir Alfanuméricos: ✗
Manejo de Colisiones: Añadir sufijo numérico
Modo de Respaldo: Secuencial
Logs: Activados
```

**Resultados:**
```
Pedido 1 (CP: 28001): PIZZA-28001
Pedido 2 (CP: 28001): PIZZA-28001-01
Pedido 3 (CP: 28002): PIZZA-28002
Pedido 4 (CP: 28002): PIZZA-28002-01
Pedido 5 (CP: inválido): PIZZA-FB000001
```

**Beneficios:**
- Rápida identificación de zona de entrega
- Organización automática por rutas
- Fácil clasificación de pedidos

---

### Caso 2: Tienda Internacional

**Escenario:**
Una tienda online que vende a España, USA, UK y Canadá, necesita soportar diferentes formatos de códigos postales.

**Configuración Recomendada:**

```
Activar Plugin: ✓
Prefijo: (vacío)
Sufijo: -INT
Longitud Mínima: 3
Longitud Máxima: 10
Permitir Alfanuméricos: ✓
Manejo de Colisiones: Añadir sufijo numérico
Modo de Respaldo: Hash
Logs: Activados
```

**Resultados:**
```
España (28001): 28001-INT
USA (90210): 90210-INT
UK (SW1A1AA): SW1A1AA-INT
Canadá (K1A0B1): K1A0B1-INT
Inválido: HS1A2B3C4D-INT
```

**Código Personalizado (functions.php):**
```php
// Añadir prefijo del país al número de pedido
add_filter('wc_zipcode_order_number_generated', function($order_number, $zipcode, $order_id) {
    $order = wc_get_order($order_id);
    $country = $order->get_billing_country();

    return $country . '-' . $order_number;
}, 10, 3);

// Resultado: ES-28001-INT, US-90210-INT, GB-SW1A1AA-INT
```

---

### Caso 3: Empresa de Logística

**Escenario:**
Una empresa de logística que maneja cientos de pedidos diarios y necesita máxima eficiencia en la clasificación.

**Configuración Recomendada:**

```
Activar Plugin: ✓
Prefijo: LOG
Sufijo: (vacío)
Longitud Mínima: 4
Longitud Máxima: 8
Permitir Alfanuméricos: ✗
Manejo de Colisiones: Añadir sufijo numérico
Modo de Respaldo: Timestamp
Logs: Activados
Debug: Activado
```

**Resultados:**
```
Zona A (28001): LOG28001
Zona A (28001): LOG28001-01
Zona A (28001): LOG28001-02
Zona B (08001): LOG08001
Urgente (sin CP): LOGTS1704720000
```

**Integración con Sistema de Rutas:**
```php
// Añadir metadato de zona basado en código postal
add_action('wc_zipcode_order_number_assigned', function($order_id, $order_number, $zipcode) {
    // Determinar zona según código postal
    $zone = substr($zipcode, 0, 2);

    // Guardar zona como metadato
    update_post_meta($order_id, '_delivery_zone', $zone);

    // Ejemplo: 28001 -> Zona 28
}, 10, 3);
```

---

### Caso 4: Tienda con Múltiples Almacenes

**Escenario:**
Una tienda con almacenes en diferentes ciudades que asigna pedidos según el código postal del cliente.

**Configuración Recomendada:**

```
Activar Plugin: ✓
Prefijo: (vacío)
Sufijo: (vacío)
Longitud Mínima: 5
Longitud Máxima: 5
Permitir Alfanuméricos: ✗
Manejo de Colisiones: Usar número alternativo
Modo de Respaldo: Secuencial
Logs: Activados
```

**Asignación Automática de Almacén:**
```php
// Asignar almacén según código postal
add_action('wc_zipcode_order_number_assigned', function($order_id, $order_number, $zipcode) {
    $warehouse_map = array(
        '28' => 'Almacén Madrid',      // 28xxx
        '08' => 'Almacén Barcelona',   // 08xxx
        '46' => 'Almacén Valencia',    // 46xxx
        '41' => 'Almacén Sevilla',     // 41xxx
    );

    $prefix = substr($zipcode, 0, 2);
    $warehouse = isset($warehouse_map[$prefix]) ? $warehouse_map[$prefix] : 'Almacén Central';

    update_post_meta($order_id, '_assigned_warehouse', $warehouse);

    // Enviar notificación al almacén
    do_action('notify_warehouse', $warehouse, $order_id);
}, 10, 3);
```

---

### Caso 5: Sistema de Fidelización por Zonas

**Escenario:**
Una tienda que ofrece descuentos especiales a clientes de ciertas zonas postales.

**Configuración:**
```php
// Descuento automático por zona
add_filter('woocommerce_cart_calculate_fees', function($cart) {
    if (!is_checkout()) {
        return;
    }

    $zipcode = WC()->customer->get_shipping_postcode();
    if (empty($zipcode)) {
        $zipcode = WC()->customer->get_billing_postcode();
    }

    // Zonas premium
    $premium_zones = array('28001', '28002', '08001');

    if (in_array($zipcode, $premium_zones)) {
        $cart->add_fee('Descuento Zona Premium', -5);
    }
});
```

---

## Ejemplos de Validación

### Validar Códigos Postales Españoles

```php
// Validación estricta para España
add_filter('wc_zipcode_order_validated_zipcode', function($zipcode, $original) {
    // España: 5 dígitos, primera cifra 01-52
    if (preg_match('/^(0[1-9]|[1-4]\d|5[0-2])\d{3}$/', $zipcode)) {
        return $zipcode;
    }

    // Si no es válido, lanzar error
    throw new Exception('Código postal español inválido: ' . $original);
}, 10, 2);
```

### Normalización de Códigos Postales UK

```php
// Normalizar códigos postales UK (eliminar espacios)
add_filter('wc_zipcode_order_validated_zipcode', function($zipcode, $original) {
    $order = WC()->session->get('order_awaiting_payment');

    if ($order && $order->get_billing_country() === 'GB') {
        // Eliminar espacios y convertir a mayúsculas
        return strtoupper(str_replace(' ', '', $zipcode));
    }

    return $zipcode;
}, 10, 2);
```

---

## Ejemplos de Manejo de Colisiones

### Estrategia de Sufijo con Timestamp

```php
// Añadir timestamp en lugar de sufijo numérico
add_filter('wc_zipcode_order_collision_suffix', function($suffix, $base_number, $attempt) {
    // En lugar de 28001-01, usar 28001-150000
    return '-' . date('His'); // HourMinuteSecond
}, 10, 3);
```

### Notificación de Colisiones Frecuentes

```php
// Alertar cuando hay muchas colisiones
add_action('wc_zipcode_order_collision_detected', function($zipcode, $count) {
    if ($count > 10) {
        // Enviar email al admin
        wp_mail(
            get_option('admin_email'),
            'Alta frecuencia de colisiones',
            "El código postal {$zipcode} tiene {$count} colisiones hoy."
        );
    }
}, 10, 2);
```

---

## Ejemplos de Integración

### Integración con Webhooks

```php
// Enviar datos a sistema externo después de asignar número
add_action('wc_zipcode_order_number_assigned', function($order_id, $order_number, $zipcode) {
    $order = wc_get_order($order_id);

    $webhook_data = array(
        'order_number' => $order_number,
        'zipcode' => $zipcode,
        'customer_name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
        'total' => $order->get_total(),
        'timestamp' => current_time('mysql')
    );

    wp_remote_post('https://tu-sistema.com/webhook', array(
        'body' => json_encode($webhook_data),
        'headers' => array('Content-Type' => 'application/json')
    ));
}, 10, 3);
```

### Integración con Google Sheets

```php
// Registrar pedidos en Google Sheets
add_action('wc_zipcode_order_number_assigned', function($order_id, $order_number, $zipcode) {
    require_once 'vendor/autoload.php';

    $client = new Google_Client();
    $client->setApplicationName('WooCommerce Orders');
    $client->setScopes([Google_Service_Sheets::SPREADSHEETS]);
    $client->setAuthConfig('credentials.json');

    $service = new Google_Service_Sheets($client);
    $spreadsheetId = 'YOUR_SPREADSHEET_ID';

    $order = wc_get_order($order_id);

    $values = array(
        array(
            date('Y-m-d H:i:s'),
            $order_number,
            $zipcode,
            $order->get_billing_city(),
            $order->get_total()
        )
    );

    $body = new Google_Service_Sheets_ValueRange(array('values' => $values));
    $params = array('valueInputOption' => 'RAW');

    $service->spreadsheets_values->append($spreadsheetId, 'A1', $body, $params);
}, 10, 3);
```

---

## Ejemplos de Reportes

### Reporte de Pedidos por Zona

```php
// Shortcode para mostrar pedidos por zona
add_shortcode('orders_by_zipcode', function($atts) {
    global $wpdb;

    $table_name = $wpdb->prefix . 'wc_zipcode_order_numbers';

    $results = $wpdb->get_results("
        SELECT zipcode, COUNT(*) as count
        FROM {$table_name}
        GROUP BY zipcode
        ORDER BY count DESC
        LIMIT 20
    ");

    ob_start();
    ?>
    <table class="zipcode-orders-report">
        <thead>
            <tr>
                <th>Código Postal</th>
                <th>Cantidad de Pedidos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?php echo esc_html($row->zipcode); ?></td>
                    <td><?php echo esc_html($row->count); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php
    return ob_get_clean();
});
```

### Dashboard Widget con Estadísticas

```php
// Widget en el dashboard de WordPress
add_action('wp_dashboard_setup', function() {
    wp_add_dashboard_widget(
        'wc_zipcode_stats_widget',
        'Estadísticas de Códigos Postales',
        function() {
            $manager = new WC_ZipCode_Order_Number_Manager(
                get_option('wc_zipcode_order_settings')
            );
            $stats = $manager->get_statistics();
            ?>
            <div class="zipcode-stats">
                <p><strong>Total de Pedidos:</strong> <?php echo $stats['total_orders']; ?></p>
                <p><strong>Respaldos Usados:</strong> <?php echo $stats['fallback_used']; ?></p>
                <p><strong>Colisiones:</strong> <?php echo $stats['collisions_handled']; ?></p>

                <h4>Top 5 Zonas:</h4>
                <ul>
                    <?php foreach (array_slice($stats['top_zipcodes'], 0, 5) as $zip): ?>
                        <li><?php echo $zip['zipcode']; ?>: <?php echo $zip['count']; ?> pedidos</li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
        }
    );
});
```

---

## Ejemplos de Exportación

### Exportar Pedidos por Código Postal

```php
// Función para exportar a CSV
function export_orders_by_zipcode($zipcode) {
    global $wpdb;

    $table_name = $wpdb->prefix . 'wc_zipcode_order_numbers';

    $orders = $wpdb->get_results($wpdb->prepare("
        SELECT order_id, order_number, created_at
        FROM {$table_name}
        WHERE zipcode = %s
        ORDER BY created_at DESC
    ", $zipcode), ARRAY_A);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="orders-' . $zipcode . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Order ID', 'Order Number', 'Date'));

    foreach ($orders as $order) {
        fputcsv($output, $order);
    }

    fclose($output);
    exit;
}
```

---

## Mejores Prácticas

### 1. Backup Regular

```php
// Backup automático semanal de la tabla
add_action('wp_scheduled_delete', function() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'wc_zipcode_order_numbers';
    $backup_file = WP_CONTENT_DIR . '/backups/zipcode-orders-' . date('Y-m-d') . '.sql';

    $command = sprintf(
        'mysqldump -u%s -p%s %s %s > %s',
        DB_USER,
        DB_PASSWORD,
        DB_NAME,
        $table_name,
        $backup_file
    );

    exec($command);
});
```

### 2. Monitoreo de Rendimiento

```php
// Medir tiempo de procesamiento
add_action('wc_zipcode_order_number_assigned', function($order_id) {
    $start_time = get_post_meta($order_id, '_zipcode_process_start', true);

    if ($start_time) {
        $process_time = microtime(true) - $start_time;

        if ($process_time > 1.0) {
            WC_ZipCode_Logger::log(
                "Slow processing for order #{$order_id}: {$process_time}s",
                'warning'
            );
        }
    }
});
```

### 3. Limpieza de Datos Antiguos

```php
// Limpiar registros antiguos mensualmente
add_action('wp_scheduled_delete', function() {
    $manager = new WC_ZipCode_Order_Number_Manager(
        get_option('wc_zipcode_order_settings')
    );

    // Eliminar registros de más de 1 año
    $deleted = $manager->cleanup_old_entries(365);

    WC_ZipCode_Logger::log("Cleaned up {$deleted} old entries");
});
```

---

**¿Necesitas más ejemplos?** Contacta a soporte@littlebigpro.com
