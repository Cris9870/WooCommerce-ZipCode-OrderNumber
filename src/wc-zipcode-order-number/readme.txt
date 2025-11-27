=== WooCommerce ZipCode Order Number ===
Contributors: cristhianmurillo
Tags: woocommerce, order number, zipcode, postal code, custom order number
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Establece el número de pedido de WooCommerce como el código postal del cliente con manejo robusto de errores y escenarios especiales.

== Description ==

**WooCommerce ZipCode Order Number** es un plugin profesional que permite usar el código postal del cliente como número de pedido en WooCommerce, con manejo inteligente de múltiples escenarios y casos especiales.

= Características Principales =

* **Números de Pedido Basados en Código Postal**: Utiliza automáticamente el código postal del cliente como número de pedido
* **Validación Inteligente**: Soporta formatos de códigos postales de múltiples países (España, USA, UK, Canadá, México, Argentina, Brasil, etc.)
* **Manejo de Colisiones**: Sistema robusto para manejar pedidos duplicados del mismo código postal
* **Múltiples Modos de Respaldo**: Fallback automático cuando el código postal es inválido
* **Prefijos y Sufijos Personalizables**: Añade texto antes o después del código postal
* **Sistema de Logs**: Registro detallado de eventos para diagnóstico
* **Panel de Estadísticas**: Visualiza métricas de uso y códigos postales más frecuentes
* **Prueba de Validación**: Herramienta integrada para probar códigos postales
* **Compatible con Plugins de Numeración Secuencial**: Se integra con otros plugins de numeración de pedidos

= Escenarios Manejados =

* ✅ Códigos postales duplicados (múltiples pedidos del mismo código postal)
* ✅ Códigos postales inválidos o mal formateados
* ✅ Códigos postales vacíos o nulos
* ✅ Formatos internacionales (alfanuméricos y numéricos)
* ✅ Longitudes variables de códigos postales
* ✅ Caracteres especiales y espacios
* ✅ Normalización automática según país

= Formatos de Código Postal Soportados =

* **España**: 28001, 08001 (5 dígitos)
* **USA**: 90210, 90210-1234 (5 o 9 dígitos)
* **Reino Unido**: SW1A 1AA (alfanumérico)
* **Canadá**: K1A 0B1 (alfanumérico)
* **México**: 01000 (5 dígitos)
* **Argentina**: C1001, 1001 (4 dígitos con letra opcional)
* **Brasil**: 12345-678 (8 dígitos)
* **Chile**: 1234567 (7 dígitos)
* **Colombia**: 123456 (6 dígitos)
* **Perú**: 15001 (5 dígitos)
* Y muchos más...

= Modos de Manejo de Colisiones =

1. **Añadir Sufijo Numérico**: 28001-01, 28001-02, etc.
2. **Usar Número Alternativo**: Cambia a sistema de respaldo
3. **Rechazar Pedido**: Bloquea el pedido (no recomendado)

= Modos de Respaldo (Fallback) =

1. **Secuencial**: FB000001, FB000002, etc.
2. **Timestamp**: TS1234567890
3. **Hash**: HS1A2B3C4D

= Casos de Uso =

* Negocios con entrega local que organizan pedidos por zona postal
* Empresas de logística que necesitan clasificación rápida por ubicación
* Tiendas con servicio a domicilio organizado por códigos postales
* Sistemas de gestión que requieren números de pedido significativos

== Installation ==

= Instalación Automática =

1. Ve a Plugins > Añadir nuevo en tu panel de WordPress
2. Busca "WooCommerce ZipCode Order Number"
3. Haz clic en "Instalar ahora" y luego en "Activar"
4. Ve a WooCommerce > ZipCode Orders para configurar

= Instalación Manual =

1. Descarga el archivo ZIP del plugin
2. Ve a Plugins > Añadir nuevo > Subir plugin
3. Selecciona el archivo ZIP y haz clic en "Instalar ahora"
4. Activa el plugin
5. Ve a WooCommerce > ZipCode Orders para configurar

= Configuración Inicial =

1. Activa el plugin marcando "Usar código postal como número de pedido"
2. Configura prefijo/sufijo si lo deseas (opcional)
3. Ajusta las longitudes mínima y máxima según tus necesidades
4. Selecciona el modo de manejo de colisiones
5. Elige el modo de respaldo
6. Activa los logs para monitoreo (recomendado)
7. Guarda los cambios

== Frequently Asked Questions ==

= ¿Qué pasa si dos clientes tienen el mismo código postal? =

El plugin maneja esto automáticamente según la configuración de "Manejo de Colisiones". Por defecto, añade un sufijo numérico (28001-01, 28001-02, etc.).

= ¿Funciona con códigos postales internacionales? =

Sí, el plugin soporta formatos de códigos postales de más de 10 países diferentes, incluyendo formatos alfanuméricos como los de UK y Canadá.

= ¿Qué pasa si el código postal está vacío o es inválido? =

El plugin utiliza el sistema de respaldo configurado (secuencial, timestamp o hash) para generar un número de pedido alternativo.

= ¿Es compatible con otros plugins de numeración de pedidos? =

Sí, el plugin se integra con plugins populares de numeración secuencial de pedidos y tiene prioridad sobre ellos cuando está activado.

= ¿Puedo usar prefijos o sufijos personalizados? =

Sí, puedes configurar texto personalizado que se añade antes (prefijo) o después (sufijo) del código postal.

= ¿Cómo puedo probar si un código postal es válido? =

En la página de configuración del plugin hay una herramienta de "Prueba de Validación" donde puedes probar cualquier código postal.

= ¿Dónde se guardan los logs? =

Los logs se guardan en wp-content/uploads/wc-zipcode-logs/ y también se integran con el sistema de logs de WooCommerce.

= ¿Afecta al rendimiento de la tienda? =

No, el plugin es muy ligero y solo se ejecuta durante el proceso de creación de pedidos. No afecta la velocidad de carga de la tienda.

= ¿Puedo desactivar el plugin sin perder datos? =

Sí, los números de pedido ya asignados se mantendrán. Si reactivas el plugin, seguirá funcionando normalmente.

= ¿Es seguro para producción? =

Sí, el plugin incluye validación robusta, manejo de errores, logs detallados y ha sido probado exhaustivamente.

== Screenshots ==

1. Panel principal de configuración
2. Estadísticas de uso y códigos postales más frecuentes
3. Visor de logs del sistema
4. Herramienta de prueba de validación
5. Ejemplo de pedido con código postal como número

== Changelog ==

= 1.0.0 - 2025-01-XX =
* Lanzamiento inicial
* Soporte para códigos postales como números de pedido
* Validación inteligente multi-país
* Sistema de manejo de colisiones
* Múltiples modos de respaldo
* Panel de estadísticas
* Sistema de logs
* Herramienta de prueba de validación
* Prefijos y sufijos personalizables
* Compatibilidad con plugins de numeración secuencial

== Upgrade Notice ==

= 1.0.0 =
Lanzamiento inicial del plugin.

== Support ==

Para soporte técnico, reportes de bugs o sugerencias:

* Email: soporte@littlebigpro.com
* Web: https://littlebigpro.com/

== Privacy Policy ==

Este plugin no recopila, almacena ni transmite información personal de usuarios. Únicamente procesa códigos postales que ya están almacenados por WooCommerce.

== Technical Details ==

= Requisitos del Sistema =

* WordPress 5.8 o superior
* WooCommerce 6.0 o superior
* PHP 7.4 o superior
* MySQL 5.6 o superior

= Tablas de Base de Datos =

El plugin crea una tabla personalizada: `wp_wc_zipcode_order_numbers` para tracking de números de pedido y detección de colisiones.

= Hooks y Filtros =

* `woocommerce_order_number` - Modifica el número de pedido mostrado
* `woocommerce_checkout_order_processed` - Procesa el número de pedido después del checkout
* `wc_seq_order_number_for_new_order` - Compatible con plugins de numeración secuencial

= Desarrolladores =

El plugin está diseñado para ser extensible. Puedes usar los siguientes filtros personalizados:

* `wc_zipcode_order_validated_zipcode` - Modifica el código postal después de validación
* `wc_zipcode_order_number_generated` - Modifica el número de pedido generado
* `wc_zipcode_order_fallback_number` - Modifica el número de respaldo

Ejemplo:

```php
add_filter('wc_zipcode_order_number_generated', function($order_number, $zipcode) {
    return 'CUSTOM-' . $order_number;
}, 10, 2);
```

== Credits ==

Desarrollado por Cristhian Murillo
Web: https://littlebigpro.com/

== License ==

Este plugin es software libre; puedes redistribuirlo y/o modificarlo bajo los términos de la GNU General Public License como está publicada por la Free Software Foundation; ya sea la versión 2 de la Licencia, o cualquier versión posterior.
