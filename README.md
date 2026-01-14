
# Demo de paginación en PHP 8 con conexion PDO, MySQL y Font-awesome

Sitio web de Galería de Imágenes está desarrollado en *PHP 8* navito con tipo de conexión *PDO* hacia la base de datos *MySQL*, se integra *Font Awesome* para los inconos del Sitio Web.

## Documentación
- [Stack tecnológico](#stack-tecnológico)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Crear los objetos de base de datos](#crear-los-objetos-de-base-de-datos)
- [Configurar la conexión a la base de datos](#configurar-la-conexión-a-la-base-de-datos)
- [Ejecución Local](#ejecución-local)
- [Captura de resultados](#captura-de-resultados)
- [Preguntas Frecuentes](#preguntas-frecuentes)

## Stack tecnológico
1. **Lenguaje de Programación:** PHP 8
2. **Base de datos:** MySQL
3. [**Font Awesome**](https://fontawesome.com/v6/download)
4. **Validación en navegador:** Google Chrome

## Estructura del Proyecto

![App Screenshot](/doc/project-structure.png "project structure")

> **El directorio *doc* es para la documentación de GitHuh y fontawesome-free-6.7.2-web es en relación a los icons- podría usar el CDN para no crear dicho directorio**

## Crear los objetos de base de datos

#### ⚡️ Crea la base de datos ralacional de nombre *demo*
#### 📖 La base de datos nos pemritirá crear las tablas para el almacenamiento y recuperación de datos regisrados.
#### 🛠️ Script para crear la base de datos
```sql
CREATE SCHEMA IF NOT EXISTS `demo` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
```

##

#### ⚡️ Crea la tabla *imagenes*
#### 📖 La tabla almerá los registros necesarios de las imagenes.
#### 🛠️ Script para crear la tabla
```sql
--
-- Estructura de tabla para la tabla `imagenes`
--

CREATE TABLE `imagenes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ruta_imagen` varchar(500) NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `activa` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
```

#### ⚡️ Insertar registro en la tabla *imagenes*
#### 🛠️ Script para registra los valores de las imagenes
```sql
--
-- Insertando datos en la tabla `imagenes`
--

INSERT INTO `imagenes` (`id`, `titulo`, `descripcion`, `ruta_imagen`, `fecha_subida`, `activa`) VALUES
(1, 'Paisaje montañoso', 'Hermoso paisaje de montañas con cielo azul', 'images/photo-1506905925346-21bda4d32df4.jpg', '2026-01-14 01:33:16', 1),
(2, 'Ciudad nocturna', 'Rascacielos iluminados en la noche', '', '2026-01-14 01:33:16', 1),
(3, 'Playas tropicales', 'Arena blanca y aguas cristalinas', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(4, 'Bosque otoñal', 'Árboles con hojas de colores en otoño', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(5, 'Desierto', 'Dunas de arena al atardecer', 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(6, 'Aurora boreal', 'Luces del norte en el cielo ártico', 'https://images.unsplash.com/photo-1502134249126-9f3755a50d78?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(7, 'Cascada', 'Agua cayendo entre rocas', 'https://images.unsplash.com/photo-1512273222628-4daea6e55abb?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(8, 'Atardecer', 'Puesta de sol sobre el océano', 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(9, 'Arquitectura moderna', 'Edificio con diseño innovador', 'https://images.unsplash.com/photo-1487958449943-2429e8be8625?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(10, 'Flores silvestres', 'Campo lleno de flores coloridas', 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(11, 'Animales salvajes', 'León descansando en la sabana', 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(12, 'Comida gourmet', 'Plato exquisitamente presentado', 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(13, 'Arte callejero', 'Mural colorido en la ciudad', 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(14, 'Deportes extremos', 'Surfista en una ola gigante', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1),
(15, 'Retrato', 'Retrato artístico en blanco y negro', 'images/photo-1507003211169-0a1dd7228f2d.jpg', '2026-01-14 01:33:16', 1),
(16, 'Espacio', 'Galaxia y estrellas distantes', 'https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?w=400&h=300&fit=crop', '2026-01-14 01:33:16', 1);
```


> **La tabla también se podria crea desde el código PHP, ejecutando desde la página index.php, inclusive se podría insertar los primero registros - NO APLICA ESTE EJEMPLO**

## Configurar la conexión a la base de datos

- Crear el directorio **config** y el archivo **database.php**, ruta final *../config/includes*

#### 🛠️ Script PHP para definir la conexión de tipo PDO hacia la base de datos *demo*

```php
// config/database.php

class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            // Configuración de la base de datos (ajusta según tu entorno)
            $host = 'localhost';
            $dbname = 'demo';
            $username = 'root';
            $password = '';
            
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}
?>
```
## Ejecución Local

1. Stack tecnológico
- XAMPP Control Panel v3.3.0
- Servidor Apache
- Servidor MySQL

2. Clonar el proyecto api-restaurante

```bash
  git clone https://github.com/devhadson/dsgaleria-imagenes.git
```
3. Crea la base de datos ralacional de nombre *demo*
4. Crea las tablas *imagenes*
5. Crea el directorio *dsgaleria-imagenes* en la unidad *(../htdocs/dsgaleria-imagenes/)* del servidor XAMPP (Apache).
6. Copia los achivos al directorio creado *dsgaleria-imagenes*
7. Carga el sitio web desde el navedagor *http://localhost/dsgaleria-imagenes/*

## Captura de resultados

### Registro página 1
![App Screenshot](/doc/01.2026-01-13.png "Optional title")

### Registro página 2
![App Screenshot](/doc/02.2026-01-13.png "Optional title")


## Preguntas Frecuentes

> **¿Puedo descargar o clonar el código fuente para hacer modificaciones?**

Respuesta: Por supuesto que puedes descargar o clonar y hacer tus propias modificaciones según tu necesidad.

## 🚀 Acerca de
😀 Hola, Soy Hadson Paredes 👋

Mis inicios fueron de *programador full stack* seguidamente como *analista programador, analista de sistemas, líder técnico* y actualmente soy *Arquitecto de Soluciones*, encargado de diseñar e implementar soluciones tecnológicas basado en *Cloud Computing*, *IA*, *IAGen* y *Data Science*. Actualmente en mis tiempos libres aún sigo programado aplicaciones relacionados a soluciones *Cloud*, *Web*, *IA* y *Data Science*.

[**![App Screenshot](/doc/linkedin-16.png "linkedin")**](https://www.linkedin.com/in/hadson-paredes/) 
[**![App Screenshot](/doc/facebook-16.png "Facebook")**](https://www.facebook.com/hadsonpar/)

> **Lifelong learner**