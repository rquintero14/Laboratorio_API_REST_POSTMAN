# Laboratorio API REST con PHP, JWT y MySQL

Este proyecto es una API REST básica desarrollada en PHP para practicar operaciones CRUD, autenticación con JWT y validación de datos. Está pensado para ejecutarse sobre un entorno local como WAMP/XAMPP.

## Características

- Autenticación mediante login y token JWT
- Protección de endpoints con middleware de autenticación
- CRUD de productos
- Validación de datos de entrada
- Sanitización básica de entradas
- Uso de PDO para conexión con MySQL

## Requisitos

- PHP 8+
- Apache (o servidor web compatible)
- MySQL
- Composer
- WAMP/XAMPP/Laragon (recomendado para Windows)

## Instalación

1. Clona o copia este proyecto en la carpeta de tu servidor web, por ejemplo:
   - `c:/wamp64/www/Laboratorio_API_REST_POSTMAN`

2. Instala las dependencias de Composer:
   ```bash
   composer install
   ```

3. Configura el archivo `.env` con tus credenciales de base de datos y la clave secreta JWT.

4. Asegúrate de tener una base de datos MySQL creada y accesible.

5. Inicia Apache y MySQL desde WAMP/XAMPP.

## Configuración del entorno

El archivo `.env` debe contener valores similares a estos:

```env
DB_HOST=localhost
DB_NAME=company_info
DB_USER=root
DB_PASS=
JWT_SECRET_KEY=
```

> Ajusta estos valores según tu configuración local.

## Base de datos

El proyecto espera trabajar con tablas como:

- `usuarios` para autenticación
- `productos` para el CRUD

Ejemplo mínimo de estructura:

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL,
    producto VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL
);
```

## Endpoints disponibles

### 1. Login

- Ruta: `login.php`
- Método: `POST`
- Body JSON:

```json
{
  "usuario": "admin",
  "password": "12345"
}
```

Respuesta esperada:

```json
{
  "message": "Login exitoso.",
  "token": "..."
}
```

### 2. Productos

- Ruta: `index.php`
- Método: `GET`, `POST`, `PUT`, `DELETE`
- Requiere cabecera de autorización:

```http
Authorization: Bearer <token>
```

#### Crear producto
- Método: `POST`
- Body JSON:

```json
{
  "codigo": "P001",
  "producto": "Laptop",
  "precio": 1500,
  "cantidad": 10
}
```

#### Listar productos
- Método: `GET`

#### Actualizar producto
- Método: `PUT`
- Parámetro en la URL: `?id=1`

#### Eliminar producto
- Método: `DELETE`
- Parámetro en la URL: `?id=1`

## Ejemplo con Postman

1. Envía una petición `POST` a `login.php` con usuario y contraseña.
2. Copia el token recibido.
3. Agrega la cabecera:
   - `Authorization: Bearer <token>`
4. Prueba los endpoints de `index.php`.

## Estructura del proyecto

```text
├── index.php
├── login.php
├── composer.json
├── .env
├── Modelo/
├── Router/
├── src/
└── vendor/
```

## Notas

- El proyecto usa JWT con una clave definida en `.env`.
- Los productos se validan para que `precio` y `cantidad` sean valores numéricos positivos.
- El proyecto está orientado a fines educativos y de práctica.

## Autor

Proyecto de laboratorio para práctica de API REST con PHP y JWT.
