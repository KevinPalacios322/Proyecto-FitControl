# AGENTS.md - FitControl

## Reglas de trabajo (leer primero)

- NUNCA hagas commits ni push. Los commits los hace el usuario a mano, con su nombre. No uses `git commit`, `git push` ni agregues coautores.
- Al terminar cada funcionalidad, detente. Avisa que está lista, resume qué se hizo y sugiere el mensaje del commit en español, al estilo de la rúbrica: `Login`, `Crear clientes`, `Actualizar clientes`, `Filtros de clientes`, `API de clientes`, `Documentar API`.
- Antes de cada módulo, presenta un plan y espera aprobación.
- Explica el código que creas en lenguaje simple. El usuario debe poder explicarlo en una presentación oral.
- No dejes rastros de IA en el código, comentarios, README ni mensajes sugeridos. Comentarios breves y naturales, en español.
- Trabaja un módulo a la vez. No avances al siguiente sin que el usuario lo confirme.
- Responde siempre en español.

## Proyecto

Sistema web **FitControl**, gestión integral para un gimnasio pequeño o mediano (caso simulado, con reglas y datos propios de una operación real). Hoy el gimnasio lleva clientes, membresías, pagos y asistencias en hojas de cálculo, cuadernos y mensajes. El problema es la falta de trazabilidad y de control oportuno sobre la operación diaria. Es el proyecto final de Programación Web (ISC305, III Parcial, UNAH).

- Stack: Laravel (Blade, SSR), MySQL, Eloquent, Bootstrap, Laravel Sanctum para la API, Postman para documentar.
- PHP 8.3 o superior, Composer 2. Base de datos MySQL con cotejamiento `utf8mb4_unicode_ci`.
- Estructura: el proyecto Laravel está en la raíz del repositorio, sin carpeta `backend`. (Las guías de clase usan `backend`; aquí no.)
- Usuarios: personal de recepción, administración, caja, entrenadores y gerencia. No hay roles diferenciados en esta entrega: todo usuario autenticado accede a los cinco módulos.

## Alcance de la entrega

- Inicio y cierre de sesión (no cuenta como módulo). Todos los módulos y rutas quedan protegidos para usuarios no autenticados.
- Cinco módulos, cada uno con crear, mostrar, actualizar, eliminar (con confirmación), búsqueda, paginación del servidor y al menos un filtro distinto de la búsqueda.
- La búsqueda y los filtros se conservan al cambiar de página (`paginate()->withQueryString()`), hay botón para limpiar criterios y mensaje claro cuando no hay resultados.
- API REST con Sanctum para los cinco módulos (CRUD, búsqueda, paginación y filtros en los listados).
- Migraciones, modelos Eloquent con relaciones, validaciones del servidor, seeders con datos de demostración y colección de Postman.
- Interfaz Blade responsive (computadora y celular).

**Exclusiones (no hacer):** pagos en línea, facturación fiscal, integración con torniquetes, envío real de mensajes, aplicación móvil nativa, dispositivos biométricos, reportes avanzados, asignación detallada de rutinas, roles y permisos, tablas de historial, contratos, reembolsos, suspensiones, notificaciones, personal, rutinas y entrenamientos. Existe un esquema anterior más grande (fitcontrol_v2); solo se usa como referencia, no se copia.

## Base de datos (15 tablas)

Las tablas de negocio se crean con sus migraciones originales (ver decisiones de diseño). Las tablas propias de Laravel (`migrations`, `sessions`, `cache`, `jobs`, `failed_jobs`, `password_reset_tokens`) y la de Sanctum (`personal_access_tokens`) las genera el framework y no se diseñan aquí.

**Usuarios:** `users` (id, name, email único, username único, password).

**Los cinco módulos:** `clientes`, `membresias`, `pagos`, `asistencias`, `ejercicios`.

**Tabla intermedia:** `ejercicio_equipamiento` (ejercicio_id, equipamiento_id; llave primaria compuesta, sin auditoría ni borrado suave).

**Catálogos de apoyo (no son módulos):**

| Tabla | Columnas | Valores iniciales (propuestos, confirmar en el plan) |
|---|---|---|
| `estados_cliente` | codigo único, nombre | activo, inactivo |
| `tipos_membresia` | codigo único, nombre, duracion_dias, precio_base, activo | mensual (30), trimestral (90), anual (365) |
| `estados_membresia` | codigo único, nombre, permite_acceso | activa (permite acceso), vencida, cancelada |
| `metodos_pago` | codigo único, nombre, requiere_referencia, activo | efectivo, transferencia (exige referencia), tarjeta (registro manual, exige referencia) |
| `estados_pago` | codigo único, nombre | pendiente, confirmado, anulado |
| `grupos_musculares` | codigo único, nombre, activo | pecho, espalda, piernas, hombros, brazos, core |
| `equipamientos` | codigo único, nombre, activo | peso corporal, mancuernas, barra, máquina, banda elástica, banco |
| `estados_ejercicio` | codigo único, nombre | activo, inactivo |

Reglas de los catálogos:
- Los estados se comparan siempre por `codigo` (por ejemplo `confirmado`), nunca por id ni por nombre. Definir los códigos como constantes en el modelo.
- Los catálogos extienden `ModelBase` como el resto. Se llenan con seeders y no requieren CRUD ni pantalla propia. Los selects de formularios y filtros se alimentan de ellos con Eloquent. Si la API necesita exponerlos, se hace con un GET de solo lectura por catálogo (se decide en el plan del módulo 1).
- No se puede eliminar un registro de catálogo que esté en uso.

## Los cinco módulos

Los campos que la propuesta no define se marcan como "propuesto" y se confirman en el plan del módulo antes de crear la migración.

### 1. Clientes
- Campos: `estado_cliente_id`, número de socio (único), nombre, apellido, documento de identidad (único), teléfono, correo, fecha de nacimiento (no futura).
- Búsqueda: número de socio, nombre, apellido o correo. Filtro: estado.
- No se puede eliminar un cliente con membresías o asistencias activas: mensaje explicativo (web) o 409 (API).

### 2. Membresías
- Campos: código (único, propuesto), `cliente_id`, `tipo_membresia_id`, `estado_membresia_id`, fecha de inicio, fecha de fin, `precio_contratado`.
- Al crear, el precio contratado se copia del `precio_base` del tipo y puede ajustarse; la fecha de fin se calcula con `duracion_dias`.
- Búsqueda: cliente o código. Filtros: estado, tipo de membresía, rango de fechas.
- La fecha de fin no puede ser anterior a la de inicio. El precio debe ser mayor que cero.
- No se puede eliminar una membresía con pagos o asistencias activos (mensaje en web, 409 en API).
- Membresía **vigente** = su estado tiene `permite_acceso` y la fecha de hoy está dentro de su rango de vigencia.

### 3. Pagos
- Campos: `membresia_id`, `metodo_pago_id`, `estado_pago_id`, número de recibo (único, propuesto), monto, fecha de pago, referencia.
- Búsqueda: cliente, recibo o referencia. Filtros: método de pago, estado, período.
- El monto debe ser mayor que cero. La referencia es obligatoria cuando el método tiene `requiere_referencia`.
- Cada pago pertenece a una membresía; una membresía puede tener varios pagos.

### 4. Asistencias
- Campos: `cliente_id`, `membresia_id`, fecha y hora de entrada, fecha y hora de salida (nula mientras está abierta), método de registro (propuesto: texto fijo manual/número de socio), observaciones.
- Búsqueda: cliente o número de socio. Filtros: fecha, membresía, asistencias abiertas (sin salida).
- **Solo se registra una asistencia si el cliente tiene una membresía vigente y con pago confirmado** (al menos un pago con estado `confirmado`). Si no, el servicio rechaza la operación con mensaje claro (web) o 422 (API).
- La salida no puede ser anterior a la entrada. La membresía debe pertenecer al cliente.

### 5. Ejercicios
- Campos: código (único), nombre, descripción, instrucciones, `grupo_muscular_id`, `estado_ejercicio_id`, y uno o varios equipamientos (tabla intermedia `ejercicio_equipamiento`).
- Búsqueda: código o nombre. Filtros: grupo muscular, equipamiento (con `whereHas`), estado.
- Cada ejercicio conserva el usuario (entrenador) que lo registró: se obtiene de `created_by` con la relación `creador()`.
- Los equipamientos se asocian con `belongsToMany` declarando tabla y claves, y se guardan con `sync` dentro del servicio. En la API llegan como arreglo de ids (`equipamientos`). Validar que los ids existan y estén activos y sin borrado suave (`Rule::exists(...)->whereNull('deleted_at')`).

### Relaciones
- Estado de cliente → Clientes (1 a N).
- Cliente → Membresías, Tipo de membresía → Membresías, Estado de membresía → Membresías (1 a N).
- Membresía → Pagos, Método de pago → Pagos, Estado de pago → Pagos (1 a N).
- Cliente → Asistencias, Membresía → Asistencias (1 a N).
- Usuario → Ejercicios, Grupo muscular → Ejercicios, Estado de ejercicio → Ejercicios (1 a N).
- Ejercicios ↔ Equipamientos (N a M, con `ejercicio_equipamiento`).

## Decisiones de diseño ya tomadas

- **Sin migraciones incrementales.** Se editan los archivos `create` originales de cada tabla. Si hay cambios, se reconstruye con `php artisan migrate:fresh --seed`. El campo `username` va directo en la migración de `users`. Nunca usar `migrate:fresh` fuera de la base local de práctica. Las guías de clase muestran una migración incremental solo como ejemplo: no se usa.
- **Orden de migraciones:** Laravel las ejecuta por el prefijo de fecha y hora del archivo. Primero `users` y catálogos, luego `clientes`, `membresias`, `pagos`, `asistencias`, `ejercicios` y al final `ejercicio_equipamiento`. Si dos archivos nuevos quedan con el mismo segundo, ajustar los prefijos.
- **ModelBase.** Clase abstracta `App\Models\ModelBase` que usa `SoftDeletes` una sola vez. Todos los modelos de negocio y los catálogos la extienden, excepto `User`, que sigue siendo `Authenticatable`, y la tabla intermedia, que no tiene modelo ni auditoría.
- **Auditoría automática** con eventos en `booted()`:
  - `creating` asigna `created_by` y limpia los demás.
  - `updating` asigna `updated_by` sin llamar a `save()`.
  - `deleting` bloquea el borrado físico, asigna `deleted_by` y usa `saveQuietly()`.
  - `restoring` limpia `deleted_by`.
  - Se usa `Auth::id()`. Si un hijo sobrescribe `booted()`, debe llamar a `parent::booted()`.
- Columnas `created_by`, `updated_by`, `deleted_by` son `integer` (los dos últimos nullable), sin claves foráneas, más `timestamps` y `softDeletes`. No van en `$fillable`; el cliente nunca las envía.
- **Borrado suave y campos únicos:** el número de socio, documento, código o recibo de una fila borrada sigue reservado. Si se intenta reutilizar, responde 422. Se ofrece papelera y restaurar.
- El borrado va dentro de `DB::transaction` con `lockForUpdate()`. No usar eliminaciones masivas, para que se disparen los eventos.
- **Llaves foráneas** con `foreignId()->constrained()->restrictOnDelete()`. Relaciones Eloquent explícitas (`hasMany`, `belongsTo`, `belongsToMany`) con la clave declarada, y `$table` declarado en cada modelo.
- **Regla de dependientes con borrado suave:** `restrictOnDelete` no detiene un borrado suave, así que el servicio debe comprobar explícitamente si el cliente, la membresía o el registro de catálogo tienen dependientes activos antes de borrar, y negarse con mensaje (web) o 409 (API).
- Validación en el servidor siempre. No usar `request()->all()` para guardar; asignar solo campos validados. Los ids de catálogos se validan con `exists` excluyendo filas con borrado suave.
- Cuando `$fillable` se use con `create()`, solo campos de negocio.
- Eager loading (`with`) de estados, tipos y relaciones en los listados.

## Arquitectura de controladores (capas)

Por cada entidad, separar responsabilidades así (adaptar nombres):

- `app/Http/Controllers/Web/XController.php`: solo vistas Blade y redirecciones.
- `app/Http/Controllers/Api/XController.php`: solo respuestas JSON con `response()->json`.
- `app/Http/Requests/X/StoreXRequest.php`, `UpdateXRequest.php` e `IndexXRequest.php`: validación (`q` máximo 100 caracteres, `page`, `per_page` con 10/15/25/50, filtros).
- `app/Queries/XQuery.php`: búsqueda, filtros y paginación compartidos por web y API. Agrupar los `orWhere` de la búsqueda dentro de `where(fn...)`. Devuelve el paginador con `withQueryString()`.
- `app/Services/XService.php`: escrituras y reglas de negocio con `DB::transaction` y `lockForUpdate` (dependientes, asistencia con membresía vigente y pago confirmado, `sync` de equipamientos). No recibe `Request` ni devuelve vistas ni JSON; recibe datos ya validados.

Reglas:
- Los controladores son delgados: validan, llaman al servicio o a la query y devuelven la respuesta en su formato (vista o JSON).
- La lógica de negocio vive en un solo lugar y no se duplica entre web y API.
- Los módulos simples y los catálogos pueden no tener servicio.
- Datos del listado: el controlador `index` devuelve la tabla parcial cuando la petición es AJAX y la vista completa en las demás.
- No crear repositorios, interfaces ni DTO. Eloquent es el ORM.
- Mantener dentro de los métodos la sintaxis de las guías de clase: `$request->validate` / reglas de validación, `new Model()` y `save()`, `response()->json`, `whereNumber('id')`, `paginate()->withQueryString()`.

## Seguridad

Hay dos caminos de autenticación distintos:

- **Web (Blade):** sesión con `Auth::attempt`, middleware `auth`, protección CSRF (`@csrf`), cierre de sesión con regeneración de sesión. Contraseñas con `Hash::make`.
- **API:** Sanctum con token Bearer. `POST /api/login` recibe `username` y `password`, devuelve token con vigencia de 2 horas. `POST /api/logout` revoca el token actual. `GET /api/me` devuelve el usuario. Rutas en grupo `auth:sanctum` con `throttle:60,1`; login con `throttle:6,1`. Error genérico "Credenciales incorrectas." con 401.
- `Auth::id()` funciona en ambos caminos, por eso `ModelBase` sirve igual.
- Credenciales de demostración: usuario `admin`, contraseña `12345678`, creadas con un seeder (`UsuarioApiSeeder`). Este seeder busca por correo y actualiza o crea.
- Sin roles en esta fase: todo usuario autenticado puede hacer todo.

## API

- Archivo `routes/api.php`. CRUD completo de los cinco módulos con JSON, validación y códigos HTTP correctos: 200, 201, 204 (al eliminar), 401, 404, 409 (dependientes), 422, 429.
- Endpoints (prefijo `/api`): `/login`, `/logout`, `/me`, y por módulo `/clientes`, `/membresias`, `/pagos`, `/asistencias`, `/ejercicios` con GET, POST, GET `{id}`, PUT `{id}`, DELETE `{id}`.
- Los listados aceptan los mismos parámetros que la web: búsqueda, filtros (por id de catálogo) y paginación.
- Usar `whereNumber('id')` en rutas con id. Ruta `papelera` antes de `{id}`.
- Enviar siempre `Accept: application/json`.

## Postman

Colección JSON importable, organizada con una carpeta de autenticación y cinco carpetas, una por módulo. Debe incluir variables `base_url` y `token`, descripciones, headers, parámetros, cuerpos JSON, ejemplos de respuestas exitosas y de error, e instrucciones de ejecución. Sin tokens reales ni secretos. Guardar en carpeta `postman/` en la raíz.

## Base de datos y código

- Migraciones y seeders reproducibles. `DatabaseSeeder` llama en orden: `UsuarioApiSeeder`, catálogos y datos de demostración de los cinco módulos. Los seeders de negocio y de catálogos hacen `Auth::login` con `admin` antes de crear, para que `created_by` funcione.
- Separar rutas, controladores, modelos y vistas Blade. Nombres comprensibles en español.
- Eloquent con relaciones coherentes y restricciones en la base de datos (únicos y llaves foráneas).

## Interfaz Blade (pendiente)

Se usa Bootstrap. El diseño visual se definirá más adelante; por ahora crear vistas funcionales y limpias. Requisitos: navegación consistente, formularios y tablas legibles, mensajes de éxito y error, confirmación antes de eliminar, uso cómodo en computadora y celular.

## Orden de trabajo

1. Configuración base: `.env`, MySQL, `ModelBase`, usuarios, login web y login API.
2. Catálogos: migraciones, modelos y seeders de los siete catálogos.
3. Módulo 1 Clientes completo (web y API): plantilla para los demás.
4. Membresías.
5. Pagos.
6. Asistencias (depende de membresías y pagos).
7. Ejercicios, con la tabla intermedia de equipamientos.
8. Seeders de demostración de los cinco módulos.
9. Colección Postman.
10. README, `.env.example`, revisión final de la rúbrica.

README final debe incluir: problema, cinco módulos, requisitos, instalación (`composer install`, copiar `.env.example` a `.env`, `php artisan key:generate`, migraciones, seeders), configuración sin secretos, credenciales de demostración y uso de la API.

## Rúbrica (100 puntos)

Login y seguridad 10 · CRUD de cinco módulos 30 · Búsqueda, paginación y filtros 15 · API funcional 15 · Postman 5 · Base de datos y código 5 · Interfaz SSR y facilidad de uso 5 · Repositorio y entrega 5 · Presentación y dominio 10.

Se evalúa la aplicación funcionando con operaciones reales. Los commits deben describir avances por funcionalidad. Repositorio accesible para el docente, con `.env.example` y sin secretos.