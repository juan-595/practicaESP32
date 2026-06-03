<?php //editado en clases 15.04
    $cor=$_POST["cor"];
    $nom=$_POST["nom"];

    //1. configura la conexion
    $host="localhost";
    $db = 'temperaturas23060053';// anterior: temperaturasejem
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

        $stm = $pdo->prepare("SELECT nombre FROM usuarios WHERE email=?");
        $stm->execute([$cor]);
        while ($row = $stm->fetch( )) {
            echo "El correo ya existe a nombre de: ".$row["nombre"];
            exit;
        }

        //$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "INSERT INTO usuarios (email, password ,nombre) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        $pass= bin2hex(random_bytes(16));

        //4. ejecutar con los datos
        $stmt->execute([$cor, $pass, $nom]);

        $stm = $pdo->query("SELECT password FROM usuarios WHERE email='$cor'");
        while ($row = $stm->fetch( )) {
            echo "Correo registrado, tu password es: ".$row["password"];
          
        }

        echo "Datos insertados correctamente <BR>";

    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
?>
