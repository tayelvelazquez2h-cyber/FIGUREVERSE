<?php
function cargarCatalogos(PDO $pdo): array {
    return [
        'lineas'=>$pdo->query("SELECT l.id_linea,l.nombre,m.nombre AS marca FROM linea l JOIN marca m ON m.id_marca=l.id_marca ORDER BY m.nombre,l.nombre")->fetchAll(),
        'franquicias'=>$pdo->query("SELECT * FROM franquicia ORDER BY nombre")->fetchAll(),
        'categorias'=>$pdo->query("SELECT * FROM categoria ORDER BY nombre")->fetchAll()
    ];
}
function guardarImagen(array $file, ?string $actual=null): ?string {
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) return $actual;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Error al subir la imagen.');
    $permitidos=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if(!isset($permitidos[$mime])) throw new RuntimeException('Formato no permitido. Usa JPG, PNG o WEBP.');
    if($file['size']>3*1024*1024) throw new RuntimeException('La imagen supera 3 MB.');
    $nombre='prod_'.bin2hex(random_bytes(8)).'.'.$permitidos[$mime];
    $destino=__DIR__.'/../assets/img/productos/'.$nombre;
    if(!move_uploaded_file($file['tmp_name'],$destino)) throw new RuntimeException('No se pudo guardar la imagen.');
    if($actual){
        $vieja=__DIR__.'/../'.$actual;
        if(is_file($vieja)) @unlink($vieja);
    }
    return 'assets/img/productos/'.$nombre;
}
