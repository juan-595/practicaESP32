<?php //editado en clases 15.04
    $cor=$_POST["cor"];
    $nom=$_POST["nom"];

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

        // Validar si el correo ya existe
        $stm = $pdo->prepare("SELECT Nombre FROM usuarios WHERE Email=?");
        $stm->execute([$cor]);
        if ($row = $stm->fetch( )) {
            echo "El correo ya existe a nombre de: ".$row["Nombre"];
            exit;
        }

        // Insertar nuevo usuario
        $sql = "INSERT INTO usuarios (Email, Password, Nombre) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        // Generar contraseña aleatoria segura de 32 caracteres (hexadecimal de 16 bytes)
        $user_pass = bin2hex(random_bytes(16));

        // Ejecutar inserción con los datos
        $stmt->execute([$cor, $user_pass, $nom]);

        // Consultar la contraseña insertada de forma segura
        $stm = $pdo->prepare("SELECT Password FROM usuarios WHERE Email=?");
        $stm->execute([$cor]);
        if ($row = $stm->fetch( )) {
            echo "Correo registrado, tu password es: ".$row["Password"];
        }

        echo "<br>Datos insertados correctamente <BR>";

    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
?>
