<?php
    // Endpoint simplificado para recibir datos del ESP32 o clientes HTTP
    // Soporta tanto peticiones GET como POST (a través de $_REQUEST)
    
    $ubi = isset($_REQUEST["ubi"]) ? $_REQUEST["ubi"] : null;
    $tem = isset($_REQUEST["tem"]) ? $_REQUEST["tem"] : null;

    if ($ubi === null || $tem === null) {
        echo "Error: Faltan parametros 'ubi' (ubicacion) o 'tem' (temperatura)";
        exit;
    }

    date_default_timezone_set("America/Chihuahua");
    $fecha = date("Y-m-d H:i:s");

    // 1. Configura la conexion
    $host = "localhost";
    $db = 'temperaturasejem';
    $user = 'root';
    $pass = 'rootroot';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);

        // 2. Validar que la ubicación exista en la tabla ubicaciones
        $stm = $pdo->prepare("SELECT idubicaciones FROM ubicaciones WHERE idubicaciones = ?");
        $stm->execute([$ubi]);
        if (!$stm->fetch()) {
            echo "Error: La ubicacion con ID $ubi no existe en la base de datos";
            exit;
        }

        // 3. Insertar datos en la tabla temperaturas
        $sql = "INSERT INTO temperaturas (temperaturas, temperaturasfecha, ubicaciones_idubicaciones) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tem, $fecha, $ubi]);

        echo "Datos insertados correctamente";

    } catch (PDOException $e) {
        echo "Error de base de datos: " . $e->getMessage();
    }
?>
