##editado en clases (y corregido)
<h2>Enviar datos a recibe.php</h2>
<form method="post" action="recibe.php">
    <p>
        <label>Correo del Usuario:</label><br>
        <input type="email" name="cor" required placeholder="correo@ejemplo.com">
    </p>
    <p>
        <label>Contraseña del Usuario:</label><br>
        <input type="password" name="pas" required placeholder="Contraseña">
    </p>
    <p>
        <label>ID de Ubicación (ej: 1):</label><br>
        <input type="number" name="ubi" required placeholder="ID Ubicación">
    </p>
    <p>
        <label>Temperatura (°C):</label><br>
        <input type="text" name="tem" required placeholder="25.5">
    </p>
    <p>
        <input type="submit" value="Enviar Datos">
    </p>
</form>

