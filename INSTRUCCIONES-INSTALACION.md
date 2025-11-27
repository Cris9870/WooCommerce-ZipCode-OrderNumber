# 📦 Instrucciones de Instalación - WooCommerce ZipCode Order Number

## 🎯 Archivos de Instalación Disponibles

Se han generado dos paquetes para instalar el plugin:

- **`wc-zipcode-order-number-v1.0.0.zip`** (26 KB) - **RECOMENDADO**
- **`wc-zipcode-order-number-v1.0.0.tar.gz`** (21 KB) - Para instalación manual avanzada

## 🚀 Método 1: Instalación desde WordPress Admin (Recomendado)

### Paso 1: Descarga el archivo
Usa el archivo: **`wc-zipcode-order-number-v1.0.0.zip`**

### Paso 2: Sube el plugin a WordPress

1. **Accede a tu panel de WordPress**
   - Inicia sesión en: `https://tu-sitio.com/wp-admin`

2. **Ve a la sección de plugins**
   - Menú lateral: `Plugins > Añadir nuevo`

3. **Sube el archivo ZIP**
   - Haz clic en el botón **"Subir plugin"** (parte superior)
   - Haz clic en **"Seleccionar archivo"**
   - Selecciona: `wc-zipcode-order-number-v1.0.0.zip`
   - Haz clic en **"Instalar ahora"**

4. **Espera la instalación**
   - WordPress descomprimirá y copiará los archivos automáticamente
   - Verás un mensaje: "Plugin instalado correctamente"

5. **Activa el plugin**
   - Haz clic en **"Activar plugin"**

### Paso 3: Verifica la instalación

1. Deberías ver un mensaje de confirmación verde
2. Ve a: `WooCommerce > ZipCode Orders`
3. Si ves la página de configuración, ¡la instalación fue exitosa!

---

## 💻 Método 2: Instalación Manual por FTP

### Requisitos previos
- Cliente FTP (FileZilla, Cyberduck, etc.)
- Credenciales FTP de tu servidor

### Paso 1: Descomprime el archivo

**Opción A - En tu computadora:**
```bash
# Windows: Clic derecho > Extraer aquí
# Mac: Doble clic en el archivo
# Linux:
unzip wc-zipcode-order-number-v1.0.0.zip
```

Esto creará una carpeta llamada: `wc-zipcode-order-number/`

### Paso 2: Sube por FTP

1. **Conéctate a tu servidor FTP**
   - Host: `ftp.tu-sitio.com`
   - Usuario: `tu-usuario`
   - Contraseña: `tu-contraseña`

2. **Navega al directorio de plugins**
   ```
   /public_html/wp-content/plugins/
   ```
   (O `/httpdocs/`, `/www/`, según tu hosting)

3. **Sube la carpeta completa**
   - Arrastra la carpeta `wc-zipcode-order-number/`
   - Asegúrate de subir TODO el contenido (16 archivos)

### Paso 3: Verifica permisos

Los permisos correctos deben ser:
```bash
Carpetas: 755
Archivos: 644
```

Si tienes acceso SSH:
```bash
cd /path/to/wp-content/plugins/
chmod -R 755 wc-zipcode-order-number/
find wc-zipcode-order-number/ -type f -exec chmod 644 {} \;
```

### Paso 4: Activa desde WordPress

1. Ve a: `Plugins` en el panel de WordPress
2. Busca: "WooCommerce ZipCode Order Number"
3. Haz clic en: **"Activar"**

---

## 🔧 Método 3: Instalación por SSH/Terminal

Si tienes acceso SSH a tu servidor:

```bash
# 1. Conéctate a tu servidor
ssh usuario@tu-servidor.com

# 2. Navega al directorio de plugins
cd /path/to/wp-content/plugins/

# 3. Sube el archivo (usa SCP o wget)
# Opción A: Con SCP desde tu computadora local
scp /ruta/local/wc-zipcode-order-number-v1.0.0.zip usuario@servidor:/path/to/plugins/

# Opción B: Con wget si está en un servidor web
wget https://tu-servidor.com/path/wc-zipcode-order-number-v1.0.0.zip

# 4. Descomprime el archivo
unzip wc-zipcode-order-number-v1.0.0.zip

# 5. Establece permisos correctos
chmod -R 755 wc-zipcode-order-number/
find wc-zipcode-order-number/ -type f -exec chmod 644 {} \;

# 6. Verifica la estructura
ls -la wc-zipcode-order-number/

# 7. Limpia el ZIP (opcional)
rm wc-zipcode-order-number-v1.0.0.zip
```

Luego activa desde WordPress Admin.

---

## 📋 Verificación de Instalación Correcta

### 1. Verifica los archivos

La estructura debe ser:
```
wp-content/plugins/wc-zipcode-order-number/
├── wc-zipcode-order-number.php (archivo principal)
├── readme.txt
├── README.md
├── .gitignore
├── includes/
│   ├── class-zipcode-validator.php
│   ├── class-order-number-manager.php
│   ├── class-admin-settings.php
│   └── class-logger.php
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
└── languages/
    └── wc-zipcode-order-number.pot
```

### 2. Verifica en WordPress

**Checklist de verificación:**
- [ ] Plugin aparece en la lista de plugins
- [ ] No hay mensajes de error al activar
- [ ] Aparece menú "ZipCode Orders" en WooCommerce
- [ ] Puedes acceder a la configuración
- [ ] No hay errores en PHP (revisa debug.log)

### 3. Prueba de funcionamiento

```bash
# Si tienes WP-CLI instalado
wp plugin list | grep zipcode
wp plugin status wc-zipcode-order-number
```

---

## ⚙️ Configuración Inicial Rápida

Una vez instalado y activado:

### 1. Ve a la configuración
`WooCommerce > ZipCode Orders`

### 2. Configuración mínima recomendada

```
✓ Activar Plugin
Prefijo: (vacío o el que prefieras, ej: "CP-")
Sufijo: (vacío)
Longitud Mínima: 3
Longitud Máxima: 10
✓ Permitir Alfanuméricos (si usas códigos tipo UK o Canadá)
Manejo de Colisiones: Añadir sufijo numérico
Modo de Respaldo: Secuencial
✓ Activar registro de eventos
```

### 3. Prueba la validación

1. En la misma página de configuración
2. Sección: "Prueba de Validación"
3. Ingresa un código postal de prueba (ej: `28001`)
4. Haz clic en "Validar"
5. Deberías ver: ✅ "Código postal válido"

### 4. Crea un pedido de prueba

1. Ve a tu tienda
2. Añade un producto al carrito
3. Procede al checkout
4. Usa código postal: `28001`
5. Completa el pedido
6. Ve a `WooCommerce > Pedidos`
7. El número de pedido debería ser: `28001` (o con tu prefijo)

---

## 🔍 Solución de Problemas

### Error: "Plugin no se puede activar"

**Causa 1: WooCommerce no instalado**
```
Solución: Instala WooCommerce primero
WooCommerce debe estar activo ANTES de activar este plugin
```

**Causa 2: Versión de PHP incompatible**
```bash
# Verifica tu versión de PHP
php -v

# Debe ser PHP 7.4 o superior
# Contacta a tu hosting para actualizar
```

**Causa 3: Permisos incorrectos**
```bash
# Corrige permisos
chmod -R 755 /path/to/wp-content/plugins/wc-zipcode-order-number/
```

### Error: "No se pueden escribir logs"

```bash
# Crea el directorio de logs
mkdir -p /path/to/wp-content/uploads/wc-zipcode-logs/
chmod 755 /path/to/wp-content/uploads/wc-zipcode-logs/
chown www-data:www-data /path/to/wp-content/uploads/wc-zipcode-logs/
```

### El menú no aparece en WooCommerce

1. Limpia la caché de WordPress
2. Desactiva y reactiva el plugin
3. Verifica que tu usuario tenga capacidad `manage_woocommerce`
4. Revisa `wp-content/debug.log` para errores

### Página en blanco después de activar

1. Activa el modo debug en `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```

2. Revisa `/wp-content/debug.log`

3. Posibles causas:
   - Conflicto con otro plugin (desactiva otros temporalmente)
   - Memoria PHP insuficiente (aumenta en wp-config.php)
   - Error de sintaxis (reinstala el plugin)

---

## 📊 Información Técnica del Paquete

### Contenido del ZIP

- **Archivos totales**: 16
- **Tamaño comprimido**: 26 KB
- **Tamaño descomprimido**: ~90 KB
- **Formato**: ZIP estándar compatible con WordPress

### Checksums (Verificación de integridad)

```
MD5 (ZIP): c7575d888bdd9d0525ba82d349d84ff8
MD5 (TAR.GZ): 11669202f0239e21161bfb3246d2d1fd
```

### Archivos incluidos

```
✓ Archivo principal del plugin
✓ 4 clases PHP (validación, manager, settings, logger)
✓ 1 archivo CSS
✓ 1 archivo JavaScript
✓ Archivo de traducción (POT)
✓ Documentación (README.md, readme.txt)
✓ .gitignore
```

---

## 🆘 Soporte

Si tienes problemas durante la instalación:

**Email**: soporte@littlebigpro.com
**Web**: https://littlebigpro.com/

**Información útil para soporte:**
- Versión de WordPress
- Versión de WooCommerce
- Versión de PHP
- Mensaje de error completo
- Contenido de debug.log

---

## ✅ Checklist Post-Instalación

- [ ] Plugin instalado correctamente
- [ ] Plugin activado sin errores
- [ ] Menú visible en WooCommerce
- [ ] Configuración accesible
- [ ] Prueba de validación exitosa
- [ ] Pedido de prueba creado correctamente
- [ ] Número de pedido usa código postal
- [ ] Logs funcionando (si activados)
- [ ] Sin errores en debug.log
- [ ] Backup de base de datos realizado

---

## 🎓 Siguientes Pasos

1. **Lee la documentación completa**: `README.md`
2. **Revisa ejemplos de uso**: `docs/USAGE-EXAMPLES.md`
3. **Configura según tu caso**: Ver sección "Casos de Uso"
4. **Prueba en entorno de staging**: Antes de producción
5. **Monitorea los logs**: Primeras 24-48 horas
6. **Ajusta configuración**: Según resultados

---

**Desarrollado por**: Cristhian Murillo
**Web**: https://littlebigpro.com/
**Versión**: 1.0.0
**Última actualización**: Octubre 2025
