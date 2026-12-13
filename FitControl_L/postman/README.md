# Postman: FitControl API

1. Inicia Laravel con `php artisan serve`.
2. En Postman importa `FitControl.postman_collection.json` y `FitControl.postman_environment.json`.
3. Selecciona el entorno **FitControl Local**.
4. Ejecuta **Autenticacion / Inicio de sesion**. La prueba guarda el token automaticamente.
5. Cambia las variables de ID cuando uses datos diferentes a los demostrativos.

Credenciales de demostracion (contrasena: `12345678`):

- Administrador: `admin`
- Recepcion: `recepcion`
- Entrenador: `entrenador`
- Cliente (Ana Martinez): `cliente001`

Cada carpeta indica implicitamente el rol requerido. Si recibes `403`, inicia sesion con el rol indicado. Las respuestas de validacion utilizan `422` y requieren ajustar el cuerpo de la solicitud.
