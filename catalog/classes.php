<?php

include "base_class.php";
include "category_class.php";
include "product_class.php";
include "style_class.php";
include "substyle_class.php";

function getValueOfObject($obj, $value){
	if (isset($obj)){
		if (isset($obj->$value)){
			return $obj->$value;
		}
	}
	return '';
}
?>
