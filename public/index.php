<?php
// 1. Definimos BASE_PATH apuntando a la raíz real del proyecto (subiendo un nivel desde /public)
define('BASE_PATH', dirname(__DIR__));

// 2. Cargamos los layouts apuntando a la ruta exacta dentro de src/views/layouts/
include BASE_PATH . '/src/views/layouts/header.php';
include BASE_PATH . '/src/views/layouts/main.php';
include BASE_PATH . '/src/views/layouts/footer.php';
?>