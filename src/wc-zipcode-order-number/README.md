# WooCommerce ZipCode Order Number

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.8+-green.svg)
![WooCommerce](https://img.shields.io/badge/WooCommerce-6.0+-purple.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)
![License](https://img.shields.io/badge/license-GPL--2.0+-red.svg)

Plugin profesional de WooCommerce que establece el número de pedido como el código postal del cliente, con manejo robusto de errores y escenarios especiales.

## 🚀 Características Principales

- ✅ **Números de Pedido Basados en Código Postal**: Utiliza automáticamente el código postal del cliente
- ✅ **Validación Multi-País**: Soporta formatos de 10+ países
- ✅ **Manejo Inteligente de Colisiones**: Sistema robusto para pedidos duplicados
- ✅ **Múltiples Modos de Respaldo**: Fallback automático cuando el código postal es inválido
- ✅ **Prefijos y Sufijos Personalizables**: Añade texto personalizado
- ✅ **Sistema de Logs Completo**: Registro detallado para diagnóstico
- ✅ **Panel de Estadísticas**: Métricas de uso y análisis
- ✅ **Prueba de Validación Integrada**: Herramienta de testing en admin
- ✅ **Compatible con Plugins de Numeración**: Integración con otros plugins

## 📋 Requisitos

- WordPress 5.8 o superior
- WooCommerce 6.0 o superior
- PHP 7.4 o superior
- MySQL 5.6 o superior

## 📥 Instalación

### Método 1: Instalación Manual

1. Descarga el plugin
2. Sube la carpeta `wc-zipcode-order-number` a `/wp-content/plugins/`
3. Activa el plugin desde el menú 'Plugins' en WordPress
4. Ve a WooCommerce > ZipCode Orders para configurar

### Método 2: Instalación Directa

1. Ve a Plugins > Añadir nuevo
2. Busca "WooCommerce ZipCode Order Number"
3. Haz clic en "Instalar ahora"
4. Activa el plugin

## ⚙️ Configuración

### Configuración Básica

1. **Activar Plugin**: Marca "Usar código postal como número de pedido"
2. **Prefijo/Sufijo**: Añade texto opcional antes/después del código postal
3. **Longitudes**: Ajusta min/max de caracteres (default: 3-10)
4. **Alfanuméricos**: Permite letras en códigos postales (UK, Canadá, etc.)

### Configuración Avanzada

#### Manejo de Colisiones

Cuando múltiples pedidos tienen el mismo código postal:

- **Sufijo Numérico** (recomendado): `28001`, `28001-01`, `28001-02`
- **Número Alternativo**: Usa el sistema de respaldo
- **Rechazar Pedido**: Bloquea el pedido (no recomendado)

#### Modos de Respaldo

Para códigos postales inválidos:

- **Secuencial**: `FB000001`, `FB000002`, `FB000003`...
- **Timestamp**: `TS1234567890123456`
- **Hash**: `HS1A2B3C4D`

## 🌍 Formatos de Código Postal Soportados

| País | Formato | Ejemplo |
|------|---------|---------|
| España | 5 dígitos | `28001`, `08001` |
| USA | 5 o 9 dígitos | `90210`, `90210-1234` |
| Reino Unido | Alfanumérico | `SW1A 1AA` |
| Canadá | Alfanumérico | `K1A 0B1` |
| México | 5 dígitos | `01000` |
| Argentina | 4 dígitos + letra | `C1001`, `1001` |
| Brasil | 8 dígitos | `12345-678` |
| Chile | 7 dígitos | `1234567` |
| Colombia | 6 dígitos | `123456` |
| Perú | 5 dígitos | `15001` |

## 📊 Características del Panel Admin

### Panel de Configuración

- Activación/desactivación del plugin
- Configuración de prefijos y sufijos
- Ajustes de validación
- Configuración de manejo de colisiones
- Opciones de respaldo
- Configuración de logs

### Estadísticas

- Total de pedidos procesados
- Números de respaldo utilizados
- Colisiones manejadas
- Top 10 códigos postales más frecuentes
- Estadísticas de logs (errores, warnings, info)

### Visor de Logs

- Logs en tiempo real
- Filtrado por nivel (error, warning, info, debug)
- Exportación de logs
- Limpieza de logs antiguos
- Integración con WooCommerce Logger

### Herramienta de Prueba

- Validación de códigos postales en tiempo real
- Preview de cómo se procesará el código postal
- Mensajes de error detallados
- Código sanitizado resultante

## 💻 Uso para Desarrolladores

### Hooks Disponibles

```php
// Modificar código postal después de validación
add_filter('wc_zipcode_order_validated_zipcode', function($zipcode, $original) {
    return strtoupper($zipcode);
}, 10, 2);

// Modificar número de pedido generado
add_filter('wc_zipcode_order_number_generated', function($order_number, $zipcode, $order_id) {
    return 'ORDER-' . $order_number;
}, 10, 3);

// Modificar número de respaldo
add_filter('wc_zipcode_order_fallback_number', function($fallback_number, $order_id) {
    return 'FB-' . date('Ymd') . '-' . $order_id;
}, 10, 2);

// Acción después de asignar número de pedido
add_action('wc_zipcode_order_number_assigned', function($order_id, $order_number, $zipcode) {
    // Tu código aquí
}, 10, 3);
```

### Acceso Programático

```php
// Obtener el manager de números de pedido
$settings = get_option('wc_zipcode_order_settings');
$manager = new WC_ZipCode_Order_Number_Manager($settings);

// Validar un código postal
$validator = new WC_ZipCode_Validator($settings);
$validated = $validator->validate_and_sanitize('28001');

// Obtener estadísticas
$stats = $manager->get_statistics();

// Verificar colisión
$has_collision = $manager->check_collision('28001', $order_id);

// Obtener pedido por número personalizado
$order = $manager->get_order_by_number('28001-01');
```

### Estructura de Base de Datos

El plugin crea la tabla `{prefix}_wc_zipcode_order_numbers`:

```sql
CREATE TABLE wp_wc_zipcode_order_numbers (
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

## 🔒 Seguridad

- ✅ Validación y sanitización de todos los inputs
- ✅ Nonces para acciones AJAX
- ✅ Escapado de outputs
- ✅ Prepared statements para queries SQL
- ✅ Verificación de permisos de usuario
- ✅ Protección contra inyección SQL
- ✅ XSS prevention

## 🐛 Solución de Problemas

### Los números de pedido no cambian

1. Verifica que el plugin esté activado en la configuración
2. Revisa los logs para ver si hay errores
3. Activa el modo debug y revisa el error log de PHP
4. Verifica que WooCommerce esté correctamente instalado

### Códigos postales no se validan correctamente

1. Verifica la configuración de longitud mínima/máxima
2. Activa "Permitir alfanuméricos" si usas códigos con letras
3. Usa la herramienta de prueba para verificar el código postal
4. Revisa el país configurado en WooCommerce

### Colisiones frecuentes

1. Cambia el modo de manejo de colisiones a "Sufijo numérico"
2. Considera añadir un prefijo o sufijo personalizado
3. Revisa las estadísticas para identificar códigos postales problemáticos

### Logs no se generan

1. Verifica que "Activar registro de eventos" esté marcado
2. Comprueba los permisos de escritura en wp-content/uploads
3. Activa el modo debug para más información

## 📈 Casos de Uso

### Negocio de Entrega Local

```
Configuración recomendada:
- Prefijo: "CP-"
- Manejo de colisiones: Sufijo numérico
- Fallback: Secuencial

Resultado: CP-28001, CP-28001-01, CP-28002
```

### Empresa de Logística

```
Configuración recomendada:
- Sin prefijo/sufijo
- Manejo de colisiones: Sufijo numérico
- Fallback: Timestamp

Resultado: 28001, 28001-01, TS1234567890
```

### Tienda Internacional

```
Configuración recomendada:
- Permitir alfanuméricos: Sí
- Manejo de colisiones: Número alternativo
- Fallback: Hash

Resultado: SW1A1AA, K1A0B1, HS1A2B3C4D
```

## 📝 Changelog

### Version 1.0.0 (2025-01-XX)

- Lanzamiento inicial
- Soporte para códigos postales como números de pedido
- Validación multi-país
- Sistema de manejo de colisiones
- Múltiples modos de respaldo
- Panel de estadísticas
- Sistema de logs
- Herramienta de validación

## 🤝 Contribuir

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📞 Soporte

- **Email**: soporte@littlebigpro.com
- **Web**: [https://littlebigpro.com/](https://littlebigpro.com/)
- **Issues**: Reporta bugs en GitHub Issues

## 👨‍💻 Autor

**Cristhian Murillo**

- Website: [https://littlebigpro.com/](https://littlebigpro.com/)
- Email: soporte@littlebigpro.com

## 📄 Licencia

Este plugin está licenciado bajo GPL v2 o posterior.

```
Copyright (C) 2025 Cristhian Murillo

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

## 🙏 Agradecimientos

Gracias a todos los que han contribuido y proporcionado feedback para hacer este plugin mejor.

---

**¿Te gusta este plugin? ⭐ Dale una estrella en GitHub!**
