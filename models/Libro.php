<?php
class Libro {
    public static function getAll() {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT l.*, c.nombre as categoria FROM libros l LEFT JOIN categorias c ON l.categoria_id = c.id");
        return $stmt->fetchAll();
    }

    public static function create($titulo, $isbn, $anio, $categoria_id, $copias) {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO libros (titulo, isbn, anio_publicacion, categoria_id, copias_totales) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$titulo, $isbn, $anio, $categoria_id, $copias]);
    }
}
