# Guía de Instalación - WooCommerce ZipCode Order Number

## Requisitos Previos

Antes de instalar el plugin, asegúrate de que tu servidor cumple con los siguientes requisitos:

### Requisitos del Sistema

- **WordPress**: 5.8 o superior
- **WooCommerce**: 6.0 o superior
- **PHP**: 7.4 o superior (8.0+ recomendado)
- **MySQL**: 5.6 o superior (o MariaDB equivalente)
- **Memoria PHP**: Mínimo 128MB (256MB recomendado)
- **Permisos de escritura**: En `wp-content/uploads/` para logs

### Requisitos de WooCommerce

- WooCommerce debe estar correctamente instalado y configurado
- Se recomienda tener al menos un método de pago configurado
- Configurar el país predeterminado en WooCommerce > Ajustes > General

## Métodos de Instalación

### Método 1: Instalación desde WordPress Admin (Recomendado)

1. **Accede al panel de WordPress**
   - Inicia sesión en tu sitio WordPress
   - Ve a `Plugins > Añadir nuevo`

2. **Busca el plugin**
   - En el buscador, escribe "WooCommerce ZipCode Order Number"
   - Localiza el plugin en los resultados

3. **Instala y activa**
   - Haz clic en "Instalar ahora"
   - Una vez instalado, haz clic en "Activar"

4. **Verifica la instalación**
   - Ve a `WooCommerce > ZipCode Orders`
   - Si ves la página de configuración, la instalación fue exitosa

### Método 2: Subida Manual desde WordPress Admin

1. **Descarga el plugin**
   - Descarga el archivo ZIP del plugin
   - Guárdalo en tu computadora

2. **Sube el plugin**
   - Ve a `Plugins > Añadir nuevo`
   - Haz clic en "Subir plugin"
   - Haz clic en "Seleccionar archivo"
   - Selecciona el archivo ZIP descargado
   - Haz clic en "Instalar ahora"

3. **Activa el plugin**
   - Una vez instalado, haz clic en "Activar plugin"

4. **Verifica la instalación**
   - Ve a `WooCommerce > ZipCode Orders`

### Método 3: Instalación por FTP

1. **Descarga y descomprime**
   - Descarga el archivo ZIP del plugin
   - Descomprímelo en tu computadora
   - Deberías tener una carpeta llamada `wc-zipcode-order-number`

2. **Sube por FTP**
   - Conéctate a tu servidor por FTP
   - Navega a `/wp-content/plugins/`
   - Sube la carpeta `wc-zipcode-order-number` completa

3. **Activa desde WordPress**
   - Ve a `Plugins` en el panel de WordPress
   - Localiza "WooCommerce ZipCode Order Number"
   - Haz clic en "Activar"

4. **Verifica permisos**
   ```bash
   chmod 755 /wp-content/plugins/wc-zipcode-order-number
   chmod 755 /wp-content/uploads
   ```

### Método 4: Instalación mediante WP-CLI

Si tienes acceso a WP-CLI:

```bash
# Navega al directorio de WordPress
cd /path/to/wordpress

# Instala el plugin
wp plugin install wc-zipcode-order-number.zip

# Activa el plugin
wp plugin activate wc-zipcode-order-number

# Verifica la instalación
wp plugin list | grep wc-zipcode
```

## Configuración Inicial

### Paso 1: Activar el Plugin

1. Ve a `WooCommerce > ZipCode Orders`
2. En la pestaña "Configuración"
3. Marca la casilla "Usar código postal como número de pedido"
4. Haz clic en "Guardar Cambios"

### Paso 2: Configuración Básica

#### Configurar Prefijos y Sufijos (Opcional)

```
Prefijo: CP-
Sufijo: (vacío)

Resultado: CP-28001, CP-08001, etc.
```

#### Configurar Longitudes

```
Longitud Mínima: 3
Longitud Máxima: 10

Rechazará códigos postales de menos de 3 caracteres
Truncará códigos postales de más de 10 caracteres
```

#### Permitir Alfanuméricos

- **Marca esta opción si tu tienda opera en:**
  - Reino Unido (SW1A 1AA)
  - Canadá (K1A 0B1)
  - Países con códigos postales alfanuméricos

- **Desmarca si solo usas:**
  - España (28001)
  - USA (90210)
  - México (01000)
  - Otros países solo numéricos

### Paso 3: Configurar Manejo de Colisiones

**Opción recomendada:** Añadir sufijo numérico

```
Primer pedido: 28001
Segundo pedido: 28001-01
Tercer pedido: 28001-02
```

**Otras opciones:**
- **Usar número alternativo**: Cambia a sistema de respaldo
- **Rechazar pedido**: NO RECOMENDADO (bloqueará pedidos)

### Paso 4: Configurar Modo de Respaldo

**Para códigos postales inválidos o vacíos:**

- **Secuencial** (recomendado para producción)
  ```
  FB000001, FB000002, FB000003
  ```

- **Timestamp** (útil para testing)
  ```
  TS1234567890123456
  ```

- **Hash** (para máxima unicidad)
  ```
  HS1A2B3C4D
  ```

### Paso 5: Activar Logs (Recomendado)

1. Marca "Activar registro de eventos"
2. Opcional: Marca "Modo debug" solo para desarrollo

**Los logs se guardarán en:**
```
/wp-content/uploads/wc-zipcode-logs/
```

## Verificación de Instalación

### Prueba de Validación

1. Ve a `WooCommerce > ZipCode Orders`
2. En la pestaña "Configuración"
3. Busca "Prueba de Validación"
4. Ingresa un código postal de prueba (ej: 28001)
5. Haz clic en "Validar"
6. Deberías ver: "Código postal válido"

### Crear un Pedido de Prueba

1. **Modo Testing:**
   ```bash
   # Añade esto a wp-config.php
   define('WC_ZIPCODE_ORDER_DEBUG', true);
   ```

2. **Crea un pedido de prueba:**
   - Ve a tu tienda
   - Añade un producto al carrito
   - Procede al checkout
   - Usa estos datos de prueba:
     ```
     Nombre: Test User
     Email: test@example.com
     Código Postal: 28001
     ```

3. **Verifica el número de pedido:**
   - Ve a `WooCommerce > Pedidos`
   - El número de pedido debería ser: `28001` (o con tu prefijo/sufijo)

### Revisar Logs

1. Ve a `WooCommerce > ZipCode Orders > Registros`
2. Deberías ver entradas como:
   ```
   [2025-01-08 10:30:00] [info] Processing order #123 with zipcode: 28001
   [2025-01-08 10:30:00] [info] Order #123 assigned number: 28001
   ```

## Actualización del Plugin

### Actualización desde WordPress Admin

1. Cuando haya una actualización disponible:
   - WordPress te notificará en `Plugins`
   - Haz clic en "Actualizar ahora"

2. **Backup recomendado antes de actualizar:**
   - Base de datos
   - Carpeta del plugin

### Actualización Manual

1. **Backup completo:**
   ```bash
   # Backup de la base de datos
   wp db export backup-$(date +%Y%m%d).sql

   # Backup del plugin
   cp -r wp-content/plugins/wc-zipcode-order-number backup-plugin/
   ```

2. **Desactiva el plugin antiguo:**
   - Ve a `Plugins`
   - Desactiva "WooCommerce ZipCode Order Number"

3. **Reemplaza los archivos:**
   - Sube la nueva versión por FTP o admin
   - Reemplaza la carpeta antigua

4. **Reactiva el plugin:**
   - Ve a `Plugins`
   - Activa el plugin

5. **Verifica la configuración:**
   - Los ajustes se mantienen automáticamente
   - Verifica en `WooCommerce > ZipCode Orders`

## Solución de Problemas de Instalación

### Error: "WooCommerce no está instalado"

**Solución:**
1. Instala y activa WooCommerce primero
2. Luego activa WC ZipCode Order Number

### Error: "No se pudo crear la tabla"

**Solución:**
```sql
-- Ejecuta manualmente en phpMyAdmin:
CREATE TABLE IF NOT EXISTS wp_wc_zipcode_order_numbers (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    order_id bigint(20) NOT NULL,
    order_number varchar(50) NOT NULL,
    zipcode varchar(20) NOT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY order_number (order_number),
    KEY order_id (order_id),
    KEY zipcode (zipcode)
);
```

### Error: "No se pueden escribir logs"

**Solución:**
```bash
# Verifica permisos
ls -la wp-content/uploads/

# Corrige permisos
chmod 755 wp-content/uploads
chown www-data:www-data wp-content/uploads
```

### El plugin se desactiva automáticamente

**Posibles causas:**
1. **Versión de PHP incompatible**
   - Verifica: `php -v`
   - Actualiza a PHP 7.4+

2. **Memoria insuficiente**
   - Aumenta en `wp-config.php`:
   ```php
   define('WP_MEMORY_LIMIT', '256M');
   ```

3. **Conflicto con otro plugin**
   - Desactiva otros plugins uno por uno
   - Identifica el conflicto

### Página de configuración no aparece

**Solución:**
1. Limpia la caché de WordPress
2. Limpia la caché del navegador
3. Desactiva y reactiva el plugin
4. Verifica permisos de usuario (debe ser "manage_woocommerce")

## Configuración Avanzada

### Configuración para Múltiples Países

Si tu tienda acepta pedidos de múltiples países:

```php
// Añade a functions.php del tema
add_filter('wc_zipcode_order_validated_zipcode', function($zipcode, $order) {
    $country = $order->get_billing_country();

    // Añade prefijo del país
    return $country . '-' . $zipcode;
}, 10, 2);
```

### Integración con Plugins de Numeración Secuencial

El plugin es compatible con:
- Sequential Order Numbers
- Custom Order Numbers for WooCommerce
- WooCommerce Sequential Order Numbers Pro

**No requiere configuración adicional** - se integra automáticamente.

### Configuración de Logs Avanzada

```php
// En wp-config.php
define('WC_ZIPCODE_LOG_LEVEL', 'debug'); // error, warning, info, debug
define('WC_ZIPCODE_LOG_MAX_SIZE', 5242880); // 5MB
define('WC_ZIPCODE_LOG_RETENTION_DAYS', 30); // 30 días
```

## Checklist Post-Instalación

- [ ] Plugin activado correctamente
- [ ] WooCommerce funcionando
- [ ] Configuración básica completada
- [ ] Prueba de validación exitosa
- [ ] Pedido de prueba creado
- [ ] Logs activados y funcionando
- [ ] Estadísticas visibles
- [ ] Backup de base de datos realizado
- [ ] Documentación revisada

## Siguientes Pasos

1. **Lee la documentación completa**: `README.md`
2. **Configura según tu caso de uso**: Ver sección "Casos de Uso"
3. **Realiza pruebas en staging**: Antes de producción
4. **Monitorea los logs**: Primeras 24 horas
5. **Ajusta la configuración**: Según los resultados

## Soporte

Si encuentras problemas durante la instalación:

- **Email**: soporte@littlebigpro.com
- **Web**: https://littlebigpro.com/
- **Documentación**: Ver `README.md` y archivos `/docs`

---

**Última actualización**: 2025-01-08
**Versión del documento**: 1.0.0
