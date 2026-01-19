# Configuración de WordPress para Sitio de Pintor

Este archivo contiene la configuración básica de WordPress.

## Variables Importantes

```php
// Base de datos
define('DB_NAME', 'wordpress_pintor');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', 'localhost');

// Seguridad
define('AUTH_KEY',         'your-secret-key-here');
define('SECURE_AUTH_KEY',  'your-secret-key-here');
define('LOGGED_IN_KEY',    'your-secret-key-here');
define('NONCE_KEY',        'your-secret-key-here');
```

## Instrucciones

1. Edita este archivo con tus credenciales de base de datos
2. Cambia las claves de seguridad generadas desde: https://api.wordpress.org/secret-key/1.1/salt/
3. Sube el archivo al servidor
