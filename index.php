<?php
// index.php

require_once 'config/database.php';
require_once 'includes/pagination.php';

// Obtener página actual desde la URL
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Crear instancia de paginación
$pagination = new Pagination($currentPage, 12);

// Conectar a la base de datos
try {
    $pdo = Database::getInstance();
    
    // Verificar si hay imágenes en la base de datos
    $countSQL = "SELECT COUNT(*) as total FROM imagenes WHERE activa = TRUE";
    $stmt = $pdo->query($countSQL);
    $totalItems = $stmt->fetch()['total'];
    
    // Configurar paginación
    $pagination->setTotalItems($totalItems);
    
    // Obtener imágenes para la página actual
    $offset = $pagination->getOffset();
    $limit = $pagination->getLimit();
    
    $sql = "SELECT * FROM imagenes WHERE activa = TRUE ORDER BY fecha_subida DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $imagenes = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hadsonpar | Galería de Imágenes Paginada</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">-->
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-images"></i> Galería de Imágenes</h1>
            <p class="subtitle">Colección de imágenes con paginación PHP 8 y PDO, MySQL e iconos Font-awesome</p>
        </header>
        
        <main>
            <?php if (empty($imagenes)): ?>
                <div class="no-images">
                    <i class="fas fa-image fa-3x"></i>
                    <p>No hay imágenes disponibles en este momento.</p>
                </div>
            <?php else: ?>
                <!-- Información de paginación superior 
                <div class="pagination-top">
                    <?php echo $pagination->generatePaginationLinks(); ?>
                </div>
                -->

                <!-- Galería de imágenes -->
                <div class="gallery">
                    <?php foreach ($imagenes as $imagen): ?>
                        <div class="image-card">
                            <div class="image-container">

                                <?php if (!empty($imagen['ruta_imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                                    alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" loading="lazy">
                                <?php else: ?>
                                    <img src="images/no-image.jpg" alt="no disponible" loading="lazy">
                                <?php endif; ?>
                            </div>
                            <div class="image-info">
                                <h3><?php echo htmlspecialchars($imagen['titulo']); ?></h3>
                                <p><?php echo htmlspecialchars($imagen['descripcion']); ?></p>
                                <div class="image-meta">
                                    <span><i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y', strtotime($imagen['fecha_subida'])); ?></span>
                                    <span><i class="far fa-image"></i> ID: <?php echo $imagen['id']; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Información de paginación inferior -->
                <div class="pagination-bottom">
                    <?php echo $pagination->generatePaginationLinks(); ?>
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>Galería de imágenes con PHP 8, PDO y paginación &copy; <?php echo date('Y'); ?></p>
            <div class="stats">
                <p><i class="fas fa-database"></i> Total de imágenes: <?php echo $totalItems; ?></p>
                <p><i class="fas fa-file-code"></i> PHP 8 y PDO, con BD MySQL</p>
                <a href="https://github.com/devhadson/dsgaleria-imagenes" target="_blank">
                    <i class="fa-brands fa-github"></i> Disponible en github
                </a>
                <a href="https://www.facebook.com/hadsonpar" target="_blank">
                    <i class="fa-brands fa-facebook"></i> Sígueme
                </a>
            </div>
        </footer>
    </div>
    
    <script>
        // Efecto de hover en las imágenes
        document.addEventListener('DOMContentLoaded', function() {
            const imageCards = document.querySelectorAll('.image-card');
            
            imageCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Confirmación al hacer clic en una imagen
            const images = document.querySelectorAll('.image-container img');
            images.forEach(img => {
                img.addEventListener('click', function() {
                    const title = this.closest('.image-card').querySelector('h3').textContent;
                    alert('Ver imagen: ' + title);
                });
            });
        });
    </script>
</body>
</html>