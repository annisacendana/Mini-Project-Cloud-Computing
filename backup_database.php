<?php

date_default_timezone_set('Asia/Jakarta');

$tanggal = date('Y-m-d');

$backupFolder = "backup/".$tanggal;

if(!file_exists($backupFolder)){
    mkdir($backupFolder,0777,true);
}

$databaseFile =
$backupFolder."/database_cloud_storage_".$tanggal.".sql";

$command =
"mysqldump -u root cloud_storage > ".$databaseFile;

system($command);

echo "Backup database berhasil";

?>