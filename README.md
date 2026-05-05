# Sistema web de trazabilidad contractual y reposición inteligente

Proyecto académico desarrollado para la asignatura Proyecto de Título de Ingeniería en Informática.

## Descripción

Sistema web orientado a la gestión de trazabilidad contractual, control de stock por lote y apoyo a decisiones de reposición inteligente para Comercio y Servicios Ltda.

La solución permite administrar empresas, contratos, productos, categorías, proveedores, lotes, usuarios, movimientos de stock, alertas y solicitudes de reposición. El sistema utiliza una arquitectura cliente-servidor monolítica en capas, con frontend en HTML5, CSS3 y JavaScript, backend en PHP y base de datos relacional MySQL/MariaDB.

## Enlace del prototipo publicado

https://trazabilidadangel.infinityfreeapp.com

## Tecnologías utilizadas

- PHP 8.2 o superior
- MySQL 8 / MariaDB 10.6 o superior
- Apache 2.4
- HTML5
- CSS3
- JavaScript ES6
- XAMPP / phpMyAdmin para entorno local
- InfinityFree para publicación académica

## Estructura principal

```text
app/                 Lógica de autenticación, conexión, helpers y reglas de negocio
assets/css/          Estilos visuales del sistema
assets/js/           Funciones JavaScript básicas
config/              Configuración local segura del sistema
database/            Scripts SQL de estructura y datos de prueba
pages/               Pantallas y módulos funcionales
partials/            Encabezado y pie de página reutilizables
index.php            Punto de entrada principal
```

## Instalación local con XAMPP

1. Copiar la carpeta del proyecto dentro de `htdocs`.
2. Iniciar Apache y MySQL desde XAMPP.
3. Crear en phpMyAdmin una base de datos llamada `trazabilidad_contractual`.
4. Importar primero `database/schema_mysql.sql`.
5. Importar después `database/seed_mysql.sql`.
6. Abrir el sistema desde:

```text
http://localhost/sistema-trazabilidad-contractual/
```

Si se conserva el nombre original de carpeta, usar:

```text
http://localhost/proyecto_trazabilidad_contractual_profesor/
```

## Credenciales académicas locales

Administrador:

```text
Usuario: admin.demo@local.test
Contraseña: AdminLocal2026!
```

Operador:

```text
Usuario: operador.demo@local.test
Contraseña: OperadorLocal2026!
```

## Base de datos

Los scripts se encuentran en la carpeta `database`:

- `schema_mysql.sql`: contiene la estructura física de la base de datos.
- `seed_mysql.sql`: contiene datos académicos de prueba.

La base de datos incluye tablas para roles, usuarios, empresas, contratos, categorías, productos, proveedores, lotes, tipos de movimiento, movimientos de stock, alertas y solicitudes de reposición.

## Seguridad y credenciales

Esta versión fue preparada para revisión académica y repositorio público. No incluye credenciales reales del hosting. El archivo `config/app.php` trabaja con valores locales por defecto y permite usar variables de entorno para producción:

- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

No se deben subir credenciales reales del hosting, claves FTP, contraseñas privadas ni datos sensibles a este repositorio.

## Autor

Ángel Anes  
Proyecto de Título - Ingeniería en Informática  
Año 2026
