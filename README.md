<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="340" alt="Laravel Logo"/>
</p>

<h1 align="center">Sistema de Gestión Administrativa — Establecimientos Gastronómicos</h1>

<p align="center">
  Aplicación web desarrollada en Laravel para la gestión de usuarios, productos, pedidos, pagos, facturación, inventario y proveedores en negocios de comida.
</p>

---

## 📋 Descripción del proyecto

Este sistema centraliza y automatiza los procesos administrativos de un negocio gastronómico, reduciendo errores manuales y facilitando la toma de decisiones del personal. El proyecto fue desarrollado como parte del curso de Ingeniería de Software de la **Universidad Nacional de Colombia, Sede Manizales**.

**Incremento actual implementado:**
- Gestión de usuarios y roles (Administrador / Empleado)
- Autenticación con control de acceso por rol
- Gestión completa de productos (CRUD + reportes PDF/CSV)
- Registro y consulta de pedidos
- Registro de pagos con múltiples métodos
- Generación automática de facturas al completar un pedido
- Consulta y descarga de facturas en PDF
- Gestión de insumos (supplies)
- Gestión de proveedores
- Dashboard con gráficas de ventas y pedidos por mes

---

## 🛠 Tecnologías empleadas

| Tecnología | Versión | Uso |
|---|---|---|
| PHP | 8.1+ | Lenguaje principal |
| Laravel | 10.x | Framework backend |
| MySQL | 8.0+ | Base de datos relacional |
| Bootstrap | 5 | Interfaz de usuario |
| Barryvdh DomPDF | ^2.0 | Generación de PDFs |
| Composer | 2.x | Gestión de dependencias PHP |

---

## ✅ Requisitos previos

Antes de instalar el proyecto asegúrate de tener instalado:

- **PHP** 8.1 o superior
- **Composer** 2.x — [Descargar](https://getcomposer.org/)
- **MySQL** 8.0 o superior (o XAMPP / Laragon)
- **Node.js** 18+ y **npm** (para compilar assets)
- **Git**

---

## 🚀 Instalación paso a paso

### 1. Clonar o descomprimir el proyecto

```bash
# Opción A — desde Git
git clone <url-del-repositorio> proyecto-laravel-dengue
cd proyecto-laravel-dengue

# Opción B — si tienes el .zip
unzip proyecto-laravel-dengue.zip
cd proyecto-laravel-dengue
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Crear el archivo de variables de entorno

```bash
cp .env.example .env
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Configurar la base de datos

Abre el archivo `.env` y edita las siguientes líneas con tus credenciales:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_gastronomica
DB_USERNAME=root
DB_PASSWORD=
```

> 💡 Si usas XAMPP, el usuario es `root` y la contraseña está vacía por defecto.

### 6. Crear la base de datos en MySQL

```sql
CREATE DATABASE gestion_gastronomica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

O desde phpMyAdmin: crea una base de datos con el nombre `gestion_gastronomica`.

### 7. Ejecutar las migraciones y los seeders

```bash
php artisan migrate --seed
```

Este comando crea todas las tablas y carga los datos de prueba, incluyendo:
- Roles: Admin, Employee, User
- Usuario administrador por defecto
- Productos, insumos, proveedores y pedidos de ejemplo

### 8. (Opcional) Instalar dependencias frontend y compilar assets

```bash
npm install
npm run dev
```

### 9. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

La aplicación estará disponible en: **http://127.0.0.1:8000**

---

## 🔑 Credenciales de acceso por defecto

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | sebasadmin@example.com | password |
| Empleado | john.doe@example.com | password |
| Empleado | jane.doe@example.com | password |

---

## 📁 Estructura principal del proyecto

```
proyecto-laravel-dengue/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # Lógica de cada módulo
│   │   │   ├── Auth/            # Autenticación
│   │   │   ├── OrderController.php
│   │   │   ├── ProductController.php
│   │   │   ├── InvoiceController.php
│   │   │   ├── SupplyController.php
│   │   │   ├── ProviderController.php
│   │   │   ├── UserController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── Role.php         # Control de acceso por rol
│   └── Models/                  # Modelos Eloquent
├── database/
│   ├── migrations/              # Estructura de la BD
│   └── seeders/                 # Datos de prueba
├── resources/views/             # Vistas Blade
├── routes/
│   └── web.php                  # Definición de rutas
└── .env                         # Configuración del entorno
```

---

## 🧩 Módulos implementados (Incremento 1)

| Módulo | Historias de usuario cubiertas | Estado |
|---|---|---|
| Autenticación y roles | REQ-FUNC-01, REQ-FUNC-02 | ✅ Completado |
| Gestión de productos | REQ-FUNC-05, REQ-FUNC-15 | ✅ Completado |
| Registro de pedidos | REQ-FUNC-06, REQ-FUNC-07 | ✅ Completado |
| Registro de pagos | REQ-FUNC-08 | ✅ Completado |
| Generación de facturas | REQ-FUNC-09, REQ-FUNC-10 | ✅ Completado |
| Gestión de insumos | REQ-FUNC-04, REQ-FUNC-11, REQ-FUNC-19 | ✅ Completado |
| Gestión de proveedores | REQ-FUNC-12, REQ-FUNC-21 | ✅ Completado |
| Reportes y dashboard | REQ-FUNC-13, REQ-FUNC-24 | ✅ Completado |

---

## 🎯 Próximos pasos (Incremento 2)

- [ ] REQ-FUNC-03/14: Módulo dedicado de clientes con nombre, teléfono y dirección
- [ ] REQ-FUNC-20: Descuento automático de inventario al confirmar pedido
- [ ] REQ-FUNC-22: Filtro de pedidos por estado
- [ ] REQ-FUNC-23: Campo de observaciones en pedidos
- [ ] REQ-FUNC-25: Búsqueda de productos por nombre
- [ ] REQ-FUNC-26: Alertas de inventario bajo
- [ ] REQ-FUNC-27: Marca automática de productos no disponibles

---

## 👥 Equipo de desarrollo

Proyecto desarrollado por estudiantes de Ingeniería de Software — Universidad Nacional de Colombia, Sede Manizales.

---

## 📄 Licencia

Este proyecto es de uso académico.
