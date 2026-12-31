# Sonrisa Dental

MVP en Laravel 12 para organizar la operación diaria de una clínica odontológica. Interfaz en español, diseño adaptable y modo oscuro persistente.

## Funcionalidades

- Registro e inicio de sesión para la clínica.
- Confirmación de correo con enlace seguro y opción para reenviar el mensaje.
- Panel con resumen de pacientes, citas del día, tratamientos e ingresos clínicos registrados.
- Directorio de pacientes con búsqueda y expediente editable.
- Antecedentes, alergias y contacto de emergencia por paciente.
- Historial de tratamientos con diagnóstico, notas, importe y número de pieza FDI.
- Agenda de citas con estados, servicios y validación de horarios cruzados.
- Catálogo de servicios con duración, precio y activación/pausa.
- Separación de expedientes por cuenta de clínica.

## Ejecutar en Laragon

Desde PowerShell, en la carpeta del proyecto:

```powershell
cd C:\laragon\www\sonrisa-dental
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Si usas el PHP de Laragon directamente, ejecuta `php artisan` desde la terminal de Laragon o agrega su carpeta `bin\php\php-8.x` al `PATH`. La configuración inicial utiliza SQLite; para MySQL, cambia las variables `DB_*` en `.env` y crea una base vacía antes de migrar.

Abre el dominio virtual de Laragon si está habilitado para la carpeta, o inicia el servidor local con `php artisan serve`.

## Correo de confirmación

La aplicación envía un enlace de verificación al registrar una clínica y no habilita el panel hasta que se confirme. En desarrollo, `MAIL_MAILER=log` escribe el mensaje en `storage/logs/laravel.log`. Para entregarlo por SMTP, configura `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME`, `MAIL_FROM_ADDRESS` y `APP_URL` en `.env` con los datos de tu proveedor y el dominio correcto de la aplicación. El enlace de verificación vence después de 60 minutos.

## Cuenta de demostración

`php artisan migrate --seed` crea datos ficticios para explorar el panel:

- Correo: `demo@sonrisa.local`
- Contraseña: `sonrisa123`

La cuenta de demostración es solo para desarrollo local. Cámbiala o elimina el seeder antes de desplegar.

## Validación

```powershell
php artisan test
npm run build
```

## Uso con información clínica real

Este MVP es una base funcional para evaluación y desarrollo, no una certificación de cumplimiento sanitario o legal. Antes de registrar información real, configura controles de acceso del equipo, política de privacidad y consentimiento, cifrado y copias de seguridad verificadas según las normas aplicables en tu región.
