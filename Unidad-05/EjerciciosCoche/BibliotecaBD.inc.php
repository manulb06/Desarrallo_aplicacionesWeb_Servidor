<?php
include_once("ConexionBD.ini.php")
function crearConexion()
{

    global $host, $username, $password, $dbname;

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_BOTH);

        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

function consultarUsuarios($p_id, $p_id2)
{
    $pdo = crearConexion();

   

        $sql = "SELECT *
                FROM usuarios
                WHERE borrado_v IS NULL
                LIMIT $p_id, $p_id2;"

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$p_id]);
    

    return $stmt->fetchAll();
}
?>


