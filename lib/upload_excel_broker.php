<?php
date_default_timezone_set('Chile/Continental');
// Define a destination
$targetFolder = '../importar_excel/'; // Relative to the root
$datos = array();
$datos['estado'] = 0;

if (!empty($_FILES)) {
    $tempFile = $_FILES['file']['tmp_name'];
    $targetPath = $targetFolder;
    $name=str_replace(' ','',$_FILES['file']['name']);
    $name_ori = $_FILES['file']['name'];
    $nombre_imagen = uniqid();
    $fileext = explode('.',$_FILES['file']['name']);
    $cantmaxext = count($fileext);
    $extensionarchivo = $fileext[$cantmaxext-1];
    $targetFile = rtrim($targetPath,'/') . '/' .$nombre_imagen.'.'.$extensionarchivo;

    // Validate the file type
    $fileTypes = array('xls','xlsx','XLS','XLSX'); // File extensions
    //$fileParts = pathinfo($numero_imagen.$name);
    $fileParts = pathinfo($name);

    if (in_array($fileParts['extension'],$fileTypes)) {
        move_uploaded_file($tempFile,$targetFile);

        $datos['file'] = $nombre_imagen.'.'.$extensionarchivo;
        $datos['name'] = $name_ori;
        $datos['url'] = $targetFolder.$nombre_imagen.'.'.$extensionarchivo;
        $datos['ext'] = $extensionarchivo;
        $datos['estado'] = 1;
    } else {
        $datos['estado'] = 0;
    }

}

echo json_encode($datos);


?>