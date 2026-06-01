<?php  //editado en clases 21.04
    $lug=$_POST["lug"];
    
    //1. configura la conexion
    $host="localhost";
    $db = 'temperaturasejem';
    $user = 'root';
    $pass = 'rootroot';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO:: ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO:: ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);

        // Validar si la ubicación ya existe (columna ubucaciones en tabla ubicaciones)
        $stm = $pdo->prepare("SELECT idubicaciones FROM ubicaciones WHERE ubucaciones=?");
        $stm->execute([$lug]);
        if ($row = $stm->fetch( )) { 
            echo "El lugar ya existe en la bd con ID: " . $row["idubicaciones"];
            exit;
        }

        // Insertar en la tabla real de la base de datos (ubicaciones)
        $sql = "INSERT INTO ubicaciones (ubucaciones) VALUES (?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$lug]);
        
        echo "Datos insertados correctamente";
        exit;

    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
?>

