# Operación local y migración de servidor

## Estado documentado

- Repositorio: `sttildeveloper/damelodamelo-codeigniter`.
- Rama principal: `master`.
- Cambio de garajes: commit `bcde37a`.
- El despliegue de producción es manual por SSH; un `git push` no publica cambios por sí solo.
- El código del cambio de garajes está en la rama desplegada; comprobar el estado de la migración de base de datos por separado.

## Despliegue de la web existente

La web `www.damelodamelo.com` se sirve desde `/home/damelodamelo/public_html` en `srv01.digitalbitsolutions.com` (IP `162.245.189.226`), puerto SSH `9505`, usuario `damelodamelo`. Desde este equipo se usa la llave privada `C:/Users/User/.ssh/damelodamelo_deploy_ed25519`; no incluir su contenido ni otras credenciales en el repositorio.

1. Revisar los cambios, crear el commit y subir la rama `master` a `origin`. Anotar el SHA publicado.
2. Conectarse desde PowerShell, verificando la identidad SSH del servidor:

   ```powershell
   ssh -p 9505 -i C:/Users/User/.ssh/damelodamelo_deploy_ed25519 -o IdentitiesOnly=yes damelodamelo@srv01.digitalbitsolutions.com
   ```

3. En el servidor, revisar el estado y los cambios entrantes antes de aplicarlos:

   ```bash
   cd /home/damelodamelo/public_html
   git status --short --branch
   git fetch origin master
   git log --oneline HEAD..origin/master
   git diff --name-only HEAD origin/master
   git merge-base --is-ancestor HEAD origin/master
   ```

4. Si el último comando termina correctamente y los cambios entrantes no pisan archivos locales, actualizar sin crear un merge commit:

   ```bash
   git merge --ff-only origin/master
   git rev-parse HEAD
   git status --short --branch
   ```

   Confirmar que el SHA coincide con el publicado. Si hay divergencia o conflictos con archivos locales, detenerse e investigarlos. No usar `reset --hard`, `git clean` ni sobrescribir datos de producción.
5. Verificar la web pública, los recursos modificados y los flujos afectados. Si cambia un CSS o JavaScript servido a través de caché, actualizar la versión de su URL en la vista correspondiente y comprobar el recurso público. Para cambios que requieran migraciones, revisar y ejecutar el procedimiento de base de datos específico antes de darlos por completados; el `git merge` no ejecuta migraciones.

El servidor tiene modificaciones locales deliberadas en `.htaccess` y archivos locales como `.user.ini`, `php.ini` y `error_log`. Preservarlos, junto con `.env`, los archivos subidos y los datos de `writable`. No asumir que una migración de base de datos se ha aplicado solo porque su archivo esté desplegado.

## Cambio funcional: formulario de garaje

Los campos **M de largo** y **M de ancho** ya son opcionales y aceptan valores con hasta dos decimales.

El cambio incluye:

- Formularios de alta y edición: campos numéricos con `step="0.01"`.
- Eliminación del formateador de miles que eliminaba el separador decimal.
- Conversión en el servidor de coma a punto antes de guardar.
- Migración `2026-12-16-190000_AllowDecimalGarageMeasurements`.
- Columnas `property.m_long` y `property.m_wide` como `DECIMAL(10,2)`.

## Entorno local con Docker

La configuración local se encuentra en `docker-compose.yml` y usa servicios aislados:

| Servicio | Dirección local | Finalidad |
| --- | --- | --- |
| Aplicación | `http://localhost:8082/` | Apache + PHP 8.2 |
| MySQL | `localhost:3307` | Base de datos local |

Iniciar los servicios:

```bash
docker compose up -d --wait
```

Ejecutar manualmente las migraciones:

```bash
docker compose exec -T app php spark migrate --no-interaction
```

Detener los servicios sin borrar los datos locales:

```bash
docker compose down
```

La configuración local presupone que la imagen Docker `web-app` ya existe en el equipo. No debe interpretarse como una definición de despliegue de producción.

## Base de datos local

Se localizó una copia de la base de datos de producción fuera del directorio `web`, en el directorio `assets` del proyecto. Se cargó exclusivamente en el contenedor local aislado y se ejecutó la migración de garajes después de la importación.

No se modificaron las bases de datos Docker de otros proyectos que ya estaban presentes en el equipo.

## Plan de migración de servidor

Antes de cambiar DNS o publicar la nueva instancia:

1. Preparar el nuevo servidor con PHP 8.1 o superior, MySQL/MariaDB y las extensiones `intl`, `mbstring`, `mysqli`, `json` y `curl`.
2. Crear una base de datos y un usuario exclusivos para la aplicación.
3. Generar un backup consistente de la base de datos de producción justo antes de la ventana de migración.
4. Copiar el repositorio en el nuevo servidor y crear su archivo `.env` con las credenciales del nuevo entorno. No versionar ese archivo.
5. Importar el backup en la nueva base de datos.
6. Ejecutar `php spark migrate --no-interaction` una vez importada la base.
7. Copiar los directorios de archivos subidos que use la aplicación, verificando especialmente `img/uploads`, `video/uploads` y `writable` cuando contengan datos de runtime necesarios.
8. Configurar el virtual host para servir la raíz del proyecto: este repositorio usa `index.php` en la raíz y su `.htaccess` contiene las reglas de reescritura. La carpeta `public` no contiene un front controller en esta versión.
9. Configurar HTTPS, `app.baseURL` y permisos de escritura para `writable` y los directorios de subida.
10. Validar inicio de sesión, alta y edición de un garaje con una medida decimal, búsqueda, subida de imágenes y envío de correo.
11. Cambiar DNS o el proxy inverso al nuevo servidor y conservar el servidor anterior disponible para rollback durante la ventana acordada.

## Datos que faltan para una migración a otro servidor

Para migrar a una instancia distinta aún hace falta definir el servidor destino y su acceso autorizado. Las credenciales y secretos deben residir solo en el gestor de secretos o en el `.env` del servidor.
