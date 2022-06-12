<?php
$category_id = $_GET['category_id'];

// if no category_id value is supplied, redirect the user to the main page
// of the catalog
if (empty($category_id)) {
	header("Location: index.php");
	exit;
}
include("header.php");
set_method_variable_value($_GET, ['product_id', 'category_id']);

// begin constructing the page title with a link to the main page of the catalog
$page_title = anchor_tag("index.php", "Bag'O'Stuff");

$c = new Category;
if (empty($product_id)) {
	// if no product_id has been supplied, load information about this category and any products it contains
	$c->LoadCategory($category_id);

	// add the name of this category to the page title and print out the top part of the page
	$page_title .= ": {$c->category}";
	include("start_page.php");

	// print out a description of this category and a list of its products
	$c->PrintCategory();
} else {
	// a product_id has been supplied - create a Product object and load it with information about the product and any styles and substyles it contains
	$p = new Product;
	$p->LoadProduct($product_id);
	$p->LoadStyles();

	// fetch information about the category to which this product belongs
	$c->FetchCategory($p->category_id);

	// add a link back to the category level to the page title, followed by the name of this product, and print out the top of the page
	$page_title .= ": " . anchor_tag("display.php?category_id={$c->category_id}", $c->category) . ": {$p->product}";
	include("start_page.php");

	// print out information about this product, and any styles and substyles it contains
	$p->PrintProduct();
}

// print out the bottom of the page
include("end_page.php");

?>
