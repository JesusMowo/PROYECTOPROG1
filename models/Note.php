<?php
class Note
{
    public static function all($conn)
    {
        $res = $conn->query('SELECT * FROM notas ORDER BY id DESC');
        if (!$res) return [];
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public static function find($conn, $id)
    {
        $stmt = $conn->prepare('SELECT * FROM notas WHERE id = ?');
        if (!$stmt) return null;
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result ? $result->fetch_assoc() : null;
    }

    public static function create($conn, array $data)
    {
        $stmt = $conn->prepare('INSERT INTO notas (nombreyapellido, usuario, email, nota, fechanota) VALUES (?, ?, ?, ?, ?)');
        if (!$stmt) return false;
        $nombre = $data['nombreyapellido'];
        $usuario = $data['usuario'] ?? null;
        $email = $data['email'];
        $nota = $data['nota'];
        $fechanota = $data['fechanota'];
        $stmt->bind_param('sssss', $nombre, $usuario, $email, $nota, $fechanota);
        return $stmt->execute();
    }

    public static function update($conn, $id, array $data)
    {
        $stmt = $conn->prepare('UPDATE notas SET nombreyapellido = ?, usuario = ?, email = ?, nota = ?, fechanota = ? WHERE id = ?');
        if (!$stmt) return false;
        $nombre = $data['nombreyapellido'];
        $usuario = $data['usuario'] ?? null;
        $email = $data['email'];
        $nota = $data['nota'];
        $fechanota = $data['fechanota'];
        $stmt->bind_param('sssssi', $nombre, $usuario, $email, $nota, $fechanota, $id);
        return $stmt->execute();
    }

    public static function delete($conn, $id)
    {
        $stmt = $conn->prepare('DELETE FROM notas WHERE id = ?');
        if (!$stmt) return false;
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}

?>
