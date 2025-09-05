<?php 
class CargaExcelModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllCargas() {
        $stmt = $this->pdo->query("SELECT ce.*, u.nombre_completo as coordinador_nombre FROM cargas_excel ce JOIN usuarios u ON ce.usuario_coordinador_id = u.id ORDER BY ce.fecha_cargue DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene solo las cargas del coordinador específico
     */
    public function getCargasByCoordinador($coordinadorId) {
        $stmt = $this->pdo->prepare("SELECT ce.*, u.nombre_completo as coordinador_nombre 
                                    FROM cargas_excel ce 
                                    JOIN usuarios u ON ce.usuario_coordinador_id = u.id 
                                    WHERE ce.usuario_coordinador_id = ? 
                                    ORDER BY ce.fecha_cargue DESC");
        $stmt->execute([$coordinadorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene una carga específica verificando que pertenezca al coordinador
     */
    public function getCargaByIdAndCoordinador($cargaId, $coordinadorId) {
        $stmt = $this->pdo->prepare("SELECT ce.*, u.nombre_completo as coordinador_nombre 
                                    FROM cargas_excel ce 
                                    JOIN usuarios u ON ce.usuario_coordinador_id = u.id 
                                    WHERE ce.id = ? AND ce.usuario_coordinador_id = ?");
        $stmt->execute([$cargaId, $coordinadorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene una carga por nombre y coordinador
     */
    public function getCargaByNombre($nombreCargue, $coordinadorId) {
        $sql = "SELECT * FROM cargas_excel WHERE nombre_cargue = ? AND usuario_coordinador_id = ? LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nombreCargue, $coordinadorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene la carga consolidada del coordinador (solo una)
     */
    public function getCargaConsolidada($coordinadorId) {
        $sql = "SELECT * FROM cargas_excel WHERE usuario_coordinador_id = ? AND nombre_cargue = 'BASE_DATOS_CONSOLIDADA' LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$coordinadorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crea la carga consolidada del coordinador
     */
    public function crearCargaConsolidada($coordinadorId) {
        $sql = "INSERT INTO cargas_excel (nombre_cargue, usuario_coordinador_id, fecha_cargue, estado) 
                VALUES ('BASE_DATOS_CONSOLIDADA', ?, NOW(), 'Activa')";
        $stmt = $this->pdo->prepare($sql);
        
        if ($stmt->execute([$coordinadorId])) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    /**
     * Crea una nueva carga
     */
    public function crearCarga($nombreCargue, $coordinadorId) {
        $sql = "INSERT INTO cargas_excel (nombre_cargue, usuario_coordinador_id, fecha_cargue, estado) 
                VALUES (?, ?, NOW(), 'Activa')";
        $stmt = $this->pdo->prepare($sql);
        
        if ($stmt->execute([$nombreCargue, $coordinadorId])) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }
}
?>
