<?php

class TipoArregloModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function getAll(): array
    {
        try {
            $sql = "SELECT * FROM tipo_arreglos ORDER BY estado DESC, id_tipo DESC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getById(int $id): ?array
    {
        try {
            $sql = "SELECT * FROM tipo_arreglos WHERE id_tipo = ? LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function crear(array $datos): bool
    {
        try {
            $sql = "INSERT INTO tipo_arreglos
                    (nombre, descripcion, precio_base, estado, id_usuario_creador)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([
                $datos['nombre'],
                $datos['descripcion'] ?? '',
                floatval($datos['precio_base'] ?? 0),
                1,
                $_SESSION['user']['id'] ?? null
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function actualizar(array $datos, int $id): bool
    {
        try {
            $sql = "UPDATE tipo_arreglos
                    SET nombre = ?,
                        descripcion = ?,
                        precio_base = ?,
                        estado = ?
                    WHERE id_tipo = ?";

            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([
                $datos['nombre'],
                $datos['descripcion'] ?? '',
                floatval($datos['precio_base'] ?? 0),
                $datos['estado'] ?? 'A',
                $id
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function toggleEstado(int $id, string $estado): bool
    {
        try {
            $sql = "UPDATE tipo_arreglos SET estado = ? WHERE id_tipo = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$estado, $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminar(int $id): bool
    {
        try {
            $sql = "DELETE FROM tipo_arreglos WHERE id_tipo = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}