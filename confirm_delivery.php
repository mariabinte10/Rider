<?php
// Old URL support: send the request through the MVC front controller.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
header('Location: index.php?page=confirm&id=' . $id);
exit;
?>
