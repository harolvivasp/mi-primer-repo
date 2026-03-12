<?php
require_once __DIR__ . '/Database.php';

class Clientes
{
    /**
     * Obtener todos los clientes de HuertaTech
     */
    public static function all(): array
    {
        $sql = "SELECT id_cliente, nombre_empresa, contacto_persona, telefono, email, direccion, tipo_cliente, fecha_registro 
                FROM clientes 
                ORDER BY id_cliente DESC";
        $stmt = Database::pdo()->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Buscar un cliente específico por su ID
     */
    public static function find(int $id): ?array
    {
        $sql = "SELECT * FROM clientes WHERE id_cliente = :id";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Crear un nuevo cliente (Clínica o Comercio)
     */
    public static function create(array $datos): void
    {
        // Validaciones básicas de negocio
        if (empty(trim($datos['nombre_empresa']))) {
            throw new Exception("El nombre de la empresa es obligatorio.");
        }
        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El formato del email no es válido.");
        }
        if (strlen($datos['telefono']) !== 9) {
            throw new Exception("El teléfono debe tener 9 dígitos.");
        }

        $sql = "INSERT INTO clientes (nombre_empresa, contacto_persona, telefono, email, direccion, tipo_cliente) 
                VALUES (:nombre_empresa, :contacto_persona, :telefono, :email, :direccion, :tipo_cliente)";
        
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([
            ':nombre_empresa'   => trim($datos['nombre_empresa']),
            ':contacto_persona' => trim($datos['contacto_persona']),
            ':telefono'         => $datos['telefono'],
            ':email'            => $datos['email'],
            ':direccion'        => trim($datos['direccion']),
            ':tipo_cliente'     => $datos['tipo_cliente']
        ]);
    }

    /**
     * Actualizar datos de un cliente existente
     */
    public static function update(int $id, array $datos): void
    {
        if ($id <= 0) throw new Exception("ID de cliente inválido.");

        $sql = "UPDATE clientes SET 
                    nombre_empresa = :nombre_empresa, 
                    contacto_persona = :contacto_persona, 
                    telefono = :telefono, 
                    email = :email, 
                    direccion = :direccion, 
                    tipo_cliente = :tipo_cliente 
                WHERE id_cliente = :id";
        
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([
            ':id'               => $id,
            ':nombre_empresa'   => trim($datos['nombre_empresa']),
            ':contacto_persona' => trim($datos['contacto_persona']),
            ':telefono'         => $datos['telefono'],
            ':email'            => $datos['email'],
            ':direccion'        => trim($datos['direccion']),
            ':tipo_cliente'     => $datos['tipo_cliente']
        ]);
    }

    /**
     * Eliminar un cliente del sistema
     */
    public static function delete(int $id): void
    {
        if ($id <= 0) throw new Exception("ID de cliente inválido.");

        $sql = "DELETE FROM clientes WHERE id_cliente = :id";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}