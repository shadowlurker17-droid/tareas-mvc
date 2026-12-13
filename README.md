# Gestión de tareas para ópticas — MVC

Proyecto académico: registrar, consultar, editar, eliminar y cambiar el estado de tareas. Diseño inspirado en un sistema de ópticas, sin datos ni credenciales reales.

## Requisitos y ejecución

PHP 8.1 o superior en el PATH (por ejemplo, PHP de XAMPP). No requiere Composer, MySQL ni conexión a Internet.

Desde la carpeta del proyecto, ejecutar:

```bash
php -S localhost:8000 -t public
```

Abrir http://localhost:8000 en el navegador. Si PHP no está en el PATH en Windows y se usa XAMPP: `C:\xampp\php\php.exe -S localhost:8000 -t public` (ajustar la ruta si corresponde). Detener con Ctrl+C.

## Estructura

- `public/index.php`: punto de entrada y composición de dependencias.
- `public/estilos.css`: estilos de la interfaz.
- `src/Modelo/`: entidad Tarea y modelo que almacena y gestiona los registros.
- `src/Vista/`: HTML/PHP que presenta los datos.
- `src/Controlador/`: recibe GET/POST, llama al modelo y carga la vista.

## Datos y validaciones

El almacenamiento es un arreglo en memoria respaldado por la sesión PHP para conservar las tareas entre peticiones. Los datos son independientes por navegador/sesión y por aplicación; no hay base de datos permanente ni sincronización entre usuarios. El nombre no puede estar vacío ni exceder 120 caracteres; se validan ID y acciones, se escapa HTML y se exige token CSRF en cambios.

## Demostración

1. Registrar «Contactar al cliente para su chequeo visual».
2. Registrar «Entregar lentes al cliente».
3. Completar y reabrir una tarea.
4. Editar una tarea y comprobar que el listado se actualiza.
5. Eliminar una tarea y confirmar el diálogo.
6. Intentar registrar un título vacío o con solo espacios: debe rechazarse.

## Git

El proyecto incluye historial local. Para publicar en un repositorio vacío de GitHub, ejecutar `git remote add origin URL_DEL_REPOSITORIO` y `git push -u origin main`. Reemplazar la URL por la real. No publicar datos de sesiones ni credenciales.
