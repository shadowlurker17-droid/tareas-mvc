<?php
declare(strict_types=1);
final class ControladorTareas {
    public function __construct(private ModeloTareas $modelo) {}
    private function id($valor): int {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if ($id === false) throw new InvalidArgumentException('Identificador inválido.');
        return $id;
    }
    public function ejecutar(): void {
        $_SESSION['mvc_csrf'] ??= bin2hex(random_bytes(32));
        $csrf = $_SESSION['mvc_csrf'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!is_string($_POST['csrf'] ?? null) || !hash_equals($csrf, $_POST['csrf'])) throw new InvalidArgumentException('Solicitud no válida.');
                $accion = $_POST['accion'] ?? '';
                $titulo = is_string($_POST['titulo'] ?? null) ? $_POST['titulo'] : '';
                switch ($accion) {
                    case 'crear': $this->modelo->crear($titulo); $texto = 'Tarea registrada correctamente.'; break;
                    case 'editar': $this->modelo->editar($this->id($_POST['id'] ?? null),$titulo); $texto = 'Tarea actualizada.'; break;
                    case 'estado': $this->modelo->cambiarEstado($this->id($_POST['id'] ?? null)); $texto = 'Estado actualizado.'; break;
                    case 'eliminar': $this->modelo->eliminar($this->id($_POST['id'] ?? null)); $texto = 'Tarea eliminada.'; break;
                    default: throw new InvalidArgumentException('Acción desconocida.');
                }
                $_SESSION['mvc_mensaje'] = ['texto'=>$texto,'error'=>false];
            } catch (InvalidArgumentException $ex) { $_SESSION['mvc_mensaje'] = ['texto'=>$ex->getMessage(),'error'=>true]; }
            header('Location: index.php',true,303); return;
        }
        $mensaje = $_SESSION['mvc_mensaje'] ?? null; unset($_SESSION['mvc_mensaje']);
        $editando = null;
        if (isset($_GET['editar'])) {
            try { $editando = $this->modelo->buscar($this->id($_GET['editar']))->datos(); }
            catch (InvalidArgumentException $ex) { $mensaje = ['texto'=>$ex->getMessage(),'error'=>true]; }
        }
        $tareas = $this->modelo->listar();
        $arquitectura = 'MVC';
        require __DIR__ . '/../Vista/tareas.php';
    }
}
