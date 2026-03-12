<?php
require_once __DIR__ . '/Clientes.php'; // Cambiado de Producto a Cliente

class ClientesController
{
    public function index(): void
    {
        // Pedimos los datos al modelo Cliente
        $clientes = Clientes::all();

        // IMPORTANTE: Cargamos la vista de clientes, no la de productos
        require __DIR__ . '/views/index.php';
    }

    public function create(): void
    {
        $error = '';
        require __DIR__ . '/views/create.php';
    }

    public function store(): void
    {
        try {
            // Recogemos todos los campos que definimos para HuertaTech
            // Usamos $_POST directamente ya que nuestro modelo Cliente::create espera un array
            Cliente::create($_POST);

            header("Location: index.php?action=index");
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
            require __DIR__ . '/views/create.php';
        }
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        $cliente = Cliente::find($id);
        if ($cliente === null) {
            die("Cliente no encontrado en la Región de Murcia");
        }

        $error = '';
        require __DIR__ . '/views/edit.php';
    }

    public function update(): void
    {
        try {
            $id = isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0;
            
            // Actualizamos pasando el ID y el array de datos nuevos
            Cliente::update($id, $_POST);

            header("Location: index.php?action=index");
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
            $id = isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0;
            $cliente = Cliente::find($id);
            require __DIR__ . '/views/edit.php';
        }
    }

    public function delete(): void
    {
        try {
            // En el formulario de la vista pusimos name="id", así que lo capturamos igual
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            Cliente::delete($id);

            header("Location: index.php?action=index");
            exit;
        } catch (Exception $e) {
            echo "No se pudo eliminar el cliente: " . $e->getMessage();
        }
    }
}