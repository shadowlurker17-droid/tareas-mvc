<?php
declare(strict_types=1);
final class ModeloTareas {
    private array $registros;
    public function __construct(array &$sesion) {
        $sesion['mvc_tareas'] ??= ['siguiente'=>1,'tareas'=>[]];
        $this->registros =& $sesion['mvc_tareas'];
    }
    public function listar(): array { return array_values($this->registros['tareas']); }
    public function buscar(int $id): Tarea {
        $t = $this->registros['tareas'][$id] ?? throw new InvalidArgumentException('La tarea no existe.');
        return new Tarea($t['id'],$t['titulo'],$t['completada']);
    }
    public function crear(string $titulo): void {
        $id = $this->registros['siguiente'];
        $t = new Tarea($id,$titulo);
        $this->registros['tareas'][$id] = $t->datos();
        $this->registros['siguiente']++;
    }
    public function editar(int $id, string $titulo): void {
        $t = $this->buscar($id); $t->renombrar($titulo);
        $this->registros['tareas'][$id] = $t->datos();
    }
    public function cambiarEstado(int $id): void {
        $t = $this->buscar($id); $t->cambiarEstado();
        $this->registros['tareas'][$id] = $t->datos();
    }
    public function eliminar(int $id): void { $this->buscar($id); unset($this->registros['tareas'][$id]); }
}
