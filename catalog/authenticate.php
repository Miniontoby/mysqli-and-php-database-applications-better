<?php

if(strstr(strtolower(PHP_OS),"win") && strtolower(PHP_OS) != "darwin"){
	include "win_authenticate.php";
	return;
}
db_authenticate("catalog_admin", "Catalog Administration", "You must enter a valid name & password to access this function"
);
?>
