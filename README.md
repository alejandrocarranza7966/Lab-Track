# LAB-TRACK

Sistema web para la gestión, administración y seguimiento de órdenes de prótesis dentales.

## Descripción

LAB-TRACK permite conectar clínicas odontológicas, odontólogos, pacientes y laboratorios dentales mediante una plataforma centralizada para gestionar órdenes de prótesis y consultar su evolución.

## Roles del sistema

- **Administrador general:** administra las clínicas y supervisa la plataforma.
- **Administrador de clínica:** administra los odontólogos, pacientes y órdenes de su clínica.
- **Odontólogo:** solicita vinculación con clínicas y gestiona el seguimiento de sus órdenes.
- **Paciente:** consulta sus órdenes habilitadas y su progreso.

## Funcionalidades principales

- Registro e inicio de sesión.
- Gestión de usuarios y roles.
- Vinculación de odontólogos con clínicas.
- Administración de órdenes de prótesis dentales.
- Seguimiento de estados e historial de órdenes.
- Consulta de información por parte de los pacientes.
- Gestión independiente de clínicas.

## Tecnologías utilizadas

- PHP 8.2
- Laravel 12
- PostgreSQL 18
- HTML5
- CSS3
- JavaScript
- Vite

## Base de datos

El proyecto utiliza PostgreSQL.

Configuración inicial:

- Base de datos: `LAB_TRACK`
- Conexión: `pgsql`
- Host: `127.0.0.1`
- Puerto: `5432`

Cada colaborador debe configurar sus propias credenciales en el archivo `.env`, tomando como referencia `.env.example`.

## Instalación

1. Clonar el repositorio.
2. Instalar dependencias de PHP con `composer install`.
3. Instalar dependencias de frontend con `npm install`.
4. Crear el archivo `.env` a partir de `.env.example`.
5. Configurar la conexión a PostgreSQL.
6. Generar la clave de la aplicación con `php artisan key:generate`.
7. Ejecutar `npm run dev` para trabajar con los recursos frontend.
8. Iniciar el servidor con `php artisan serve`.

**Importante:** la estructura de la base de datos de LAB-TRACK se creó manualmente en PostgreSQL. No ejecutar `php artisan migrate` sin disponer de las migraciones correspondientes al esquema del proyecto.

## Proyecto

LAB-TRACK — Sistema de gestión y seguimiento de órdenes de prótesis dentales.