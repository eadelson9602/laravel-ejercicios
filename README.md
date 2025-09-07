# Laravel Ejercicios - Panel de Algoritmos con Filament

Este proyecto contiene 10 ejercicios de programación implementados con Laravel y Filament, diseñados para practicar algoritmos y lógica de programación.

## 🚀 Características

-   **10 Ejercicios de Algoritmos** implementados con interfaces web interactivas
-   **Panel de Administración** con Filament v4
-   **Interfaz Moderna** con formularios reactivos usando Livewire
-   **Servicios Dedicados** para la lógica de cada ejercicio
-   **Base de Datos SQLite** para simplicidad

## 📋 Lista de Ejercicios

1. **Cuadrados hasta negativo** - Ingresa números y ve sus cuadrados hasta ingresar uno negativo
2. **Juego de Adivinanza** - Establece un número objetivo y adivina con pistas "mayor/menor"
3. **Producto de Impares** - Calcula el producto de los primeros números impares
4. **Factorial** - Calcula el factorial de un número
5. **Estadísticas de Números** - Media de positivos/negativos y conteo de ceros
6. **Tabla de Multiplicar (1)** - Genera tabla de multiplicar para números 0-10
7. **Tabla de Multiplicar (2)** - Genera tabla de multiplicar para números 0-10
8. **Gestión de Facturas** - Maneja 5 facturas de desinfectantes con cálculos
9. **Sueldo Máximo** - Ingresa N sueldos y encuentra el máximo
10. **Contador 5 Dígitos** - Muestra contador del 00000 al 99999

## 🛠️ Requisitos

-   PHP 8.2 o superior
-   Composer
-   SQLite (incluido por defecto)

## 📦 Instalación

1. **Clona el repositorio:**

```bash
git clone <url-del-repositorio>
cd laravel-ejercicios
```

2. **Instala las dependencias:**

```bash
composer install
```

3. **Configura el entorno:**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Ejecuta las migraciones y crea el usuario admin:**

```bash
php artisan migrate --force
php artisan db:seed --force
```

5. **Inicia el servidor:**

```bash
php artisan serve
```

## 🌐 Acceso a la Plataforma

### Opción 1: Panel de Filament (Recomendado)

1. Abre tu navegador y ve a: **http://127.0.0.1:8000/admin**
2. Inicia sesión con:
    - **Email:** `admin@example.com`
    - **Contraseña:** `password`
3. Navega por los ejercicios usando el menú lateral

### Opción 2: Acceso Directo

También puedes acceder directamente a cada ejercicio:

-   Ejercicio 1: http://127.0.0.1:8000/admin/ejercicio1
-   Ejercicio 2: http://127.0.0.1:8000/admin/ejercicio2
-   Ejercicio 3: http://127.0.0.1:8000/admin/ejercicio3
-   Y así sucesivamente...

## 🏗️ Estructura del Proyecto

```
app/
├── Filament/Pages/          # Páginas de Filament para cada ejercicio
├── Services/Algoritmos/     # Servicios con la lógica de cada ejercicio
└── ...

resources/views/filament/pages/  # Vistas Blade para cada ejercicio
```

## 🎯 Cómo Usar los Ejercicios

1. **Accede al panel** usando las credenciales proporcionadas
2. **Selecciona un ejercicio** del menú lateral
3. **Interactúa** con los formularios y botones
4. **Observa los resultados** en tiempo real
5. **Experimenta** con diferentes valores de entrada

## 🔧 Desarrollo

### Agregar un Nuevo Ejercicio

1. Crea el servicio en `app/Services/Algoritmos/`
2. Genera la página de Filament: `php artisan make:filament-page EjercicioX --panel=admin`
3. Implementa la lógica en la clase de página
4. Crea la vista correspondiente en `resources/views/filament/pages/`

### Personalizar la Interfaz

Las vistas usan componentes de Filament y Tailwind CSS. Puedes personalizar:

-   Colores y estilos en `resources/css/`
-   Componentes de Filament en las vistas
-   Configuración del panel en `app/Providers/Filament/AdminPanelProvider.php`

## 📝 Notas Técnicas

-   **Filament v4** para el panel de administración
-   **Livewire** para interactividad en tiempo real
-   **SQLite** como base de datos por simplicidad
-   **Tailwind CSS** para estilos (incluido con Filament)

## 🤝 Contribuciones

¡Las contribuciones son bienvenidas! Si quieres agregar más ejercicios o mejorar los existentes:

1. Fork el proyecto
2. Crea una rama para tu feature
3. Implementa los cambios
4. Envía un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.
