<?php  //editado en clases 15.04
    $ubi=$_POST["ubi"];
    $tem=$_POST["tem"];
    $cor=$_POST["cor"];
    $pas=$_POST["pas"];

    date_default_timezone_set("America/Chihuahua");
    $fecha=date("Y-m-d H:i:s");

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
        
        // 2. Validar que la ubicación exista en la tabla real de la base de datos (ubicaciones)
        $si=0;
        $stm = $pdo->prepare("SELECT idubicaciones FROM ubicaciones WHERE idubicaciones=?");
        $stm->execute([$ubi]);
        if ($row = $stm->fetch( )) { 
            $si=1;
        }

        if ($si==0) {
            echo "El lugar no existe en la bd";
            exit;
        }

        // 3. Validar correo y contraseña en la tabla usuarios
        $stm = $pdo->prepare("SELECT Nombre FROM usuarios WHERE Email=? AND Password=?");
        $stm->execute([$cor, $pas]);
        if ($row = $stm->fetch( )) {

            // 4. Insertar datos en la tabla temperaturas usando los nombres de columnas reales
            $sql = "INSERT INTO temperaturas (temperaturas, temperaturasfecha, ubicaciones_idubicaciones) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);

            // Se elimina la doble coma que rompía la sintaxis
            $stmt->execute([$tem, $fecha, $ubi]);
        
            echo "Datos insertados correctamente";
            exit;
        }

        echo "ERROR DE EMAIL O PASSWORD";

    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
?>

