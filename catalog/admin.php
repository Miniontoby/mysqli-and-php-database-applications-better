<?php

include ("header.php");
include ("authenticate.php");

$page_title = "Catalog Admin";
include ("start_page.php");

print subtitle("Categories");

// get list of current categories from database and build an array
// of links to the category editing page (admin_category.php).
$result = safe_query("select category_id,category from categories");
while (list($category_id, $category) = mysqli_fetch_array($result)) {
	$values[] = anchor_tag("admin_category.php?category_id=$category_id"
		, $category
	);
}

// calling admin_category.php with no category_id will present the user
// with a blank form for creating a new category
$values[] = anchor_tag("admin_category.php","Add New Category");

print paragraph(ul_list($values));

print paragraph(anchor_tag("index.php","Catalog Main Page"));

include("end_page.php");

?>
