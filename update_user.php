<?php

include 'backup.php';
include 'backup_database.php';

/* proses update */

mysqli_query(
$conn,
"UPDATE users SET username='baru' WHERE id=1"
);

?>