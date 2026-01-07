<?php
$targetFolder = '../documentos/'; // Relative to the root

$numero_imagen = md5(date("Y-m-d H:i:s").$_FILES['Filedata']['name']);

if (!empty($_FILES)) {

    $tempFile = $_FILES['Filedata']['tmp_name'];
    //$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
    $targetPath = $targetFolder;
    $sep=explode('.',utf8_decode($_FILES['Filedata']['name']));
    $ext = '.'.$sep[count($sep)-1];

    $nombre_doc = utf8_encode($sep[count($sep)-2]).'_'.$numero_imagen.$ext;
    $nombre_doc = str_replace(" ", "_", $nombre_doc);
    $nombre_doc = str_replace("á", "a", $nombre_doc);
    $nombre_doc = str_replace("é", "e", $nombre_doc);
    $nombre_doc = str_replace("í", "i", $nombre_doc);
    $nombre_doc = str_replace("ó", "o", $nombre_doc);
    $nombre_doc = str_replace("ú", "u", $nombre_doc);
    $nombre_doc = str_replace("ñ", "n", $nombre_doc);
    $nombre_doc = str_replace("Á", "A", $nombre_doc);
    $nombre_doc = str_replace("É", "E", $nombre_doc);
    $nombre_doc = str_replace("Í", "I", $nombre_doc);
    $nombre_doc = str_replace("Ó", "O", $nombre_doc);
    $nombre_doc = str_replace("Ú", "U", $nombre_doc);
    $nombre_doc = str_replace("Ñ", "N", $nombre_doc);

    $targetFile = rtrim($targetPath,'/').'/'.$nombre_doc;

    //$fileTypes = array('jpg','jpeg','gif','png'); // File extensions

    move_uploaded_file($tempFile, $targetFile);
    echo $nombre_doc;
}

?>