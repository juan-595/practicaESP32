<?php  //editado en clases 21.04
    $lug=$_POST["lug"];
    
    //1. configura la conexion
    $host="localhost";
    $db = 'temperaturas23060053'; // anterior: temperaturasejem
    $user = 'user23060053'; // anterior: root.
    $pass = 'J.san0053';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO:: ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO:: ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);

       
        $stm = $pdo->prepare("SELECT idlugares FROM lugares WHERE idlugares=?");
        $stm->execute([$cor, $pas]);
        while ($row = $stm->fetch( )) { 
            echo "El lugar ya existe en la bd";
            exit;
        }
         $sql = "INSERT INTO lugares (lugaresdescripcion) VALUES (?)";
            $stmt = $pdo->prepare($sql);


            $stmt->execute([$lug]);
        
            echo "Datos insertados correctamente";
            exit;
       // if ($si==0) {
        //    echo "El lugar no existe en la bd";

       // }

    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
?>

