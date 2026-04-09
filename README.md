# Trabajo final de Programación Web - Jared Ramirez

## Descripción

Este proyecto consiste en el desarrollo de un portal web para la gestión y consulta de libros y autores, utilizando tecnologías web modernas como HTML, CSS, JavaScript, PHP y MySQL.

El sistema permite visualizar el catálogo de libros disponibles, consultar autores, ver detalles específicos y enviar mensajes a través de un formulario de contacto.

---

## Objetivo del Proyecto

Aplicar los conocimientos adquiridos en el curso de Programación Web, integrando:

* HTML
* CSS
* JavaScript
* PHP
* MySQL
* PDO

---

## Tecnologías Utilizadas

### Frontend:

* HTML5
* CSS3
* Bootstrap 5
* JavaScript

### Backend:

* PHP (con PDO)

### Base de datos:

* MySQL

### Herramientas:

* XAMPP / phpMyAdmin
* GitHub

---

## Estructura del Proyecto

```
libreria-online/
│
├── index.php
├── libros.php
├── autores.php
├── detalle_libro.php
├── detalle_autor.php
├── contacto.php
├── guardar_contacto.php
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
│
├── assets/
│   ├── css/
│   │   └── estilos.css
│   ├── js/
│   │   └── script.js
│   └── img/
│       └── logo.png
│
└── sql/
    └── contacto.sql
```

---

## Funcionalidades

### Libros

* Listado de libros
* Búsqueda por título o tipo (GET)
* Vista detallada de cada libro
* Relación con autores y publicadores

### Autores

* Listado de autores
* Búsqueda por nombre, apellido, ciudad o país
* Vista detallada de cada autor
* Libros asociados

### Contacto

* Formulario con método POST
* Almacenamiento en base de datos
* Mensajes de confirmación con Bootstrap

### Interfaz

* Diseño responsive con Bootstrap
* Tarjetas modernas
* Navbar con página activa
* Footer fijo
* Logo y favicon

---

## Conceptos Aplicados

* Uso de GET (búsquedas y navegación)
* Uso de POST (formulario de contacto)
* PDO para conexión segura a la base de datos
* PDO::query()
* PDO::prepare()
* foreach
* count()
* Manejo de rutas y modularización (includes)

---

## Base de Datos

Nombre de la base de datos:

```
dblibreria
```

### Tablas principales:

* autores
* titulos
* titulo_autor
* publicadores
* contacto

---

## Instalación y Ejecución

1. Clonar o descargar el proyecto

2. Copiar la carpeta en:

   ```
   C:\xampp\htdocs\
   ```

3. Iniciar:

   * Apache
   * MySQL

4. Importar la base de datos:

   * Abrir phpMyAdmin
   * Crear base: dblibreria
   * Importar el archivo SQL

5. Crear tabla contacto ejecutando:

   ```
   sql/contacto.sql
   ```

6. Acceder al proyecto:

   ```
   http://localhost/libreria-online
   ```

---

## Publicación

El proyecto debe estar publicado en un servidor remoto gratuito (ejemplo: 000webhost, InfinityFree, etc.)

Repositorio del código fuente:

* GitHub o CodeSandbox

---

## Mejoras Implementadas

* Traducción de contenido al español
* Sistema de búsqueda avanzada
* Vista detallada de libros y autores
* Interfaz moderna con tarjetas
* Validaciones básicas de formulario
* Uso de buenas prácticas con PDO

---

## Autor

Proyecto desarrollado por:
Jared Ramírez Sosa