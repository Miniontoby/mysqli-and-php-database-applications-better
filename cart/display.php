<?php
/*
********************************************************
*** This script from MySQL/PHP Database Applications ***
***         by Jay Greenspan and Brad Bulger         ***
***                                                  ***
***   You are free to resuse the material in this    ***
***   script in any manner you see fit. There is     ***
***   no need to ask for permission or provide       ***
***   credit.                                        ***
********************************************************
*/

/*
Application: Shopping Cart
Described in: Chapter 14
Name: display.php
Purpose: This script displays information about a product or category.

It is accessed in three circumstances:

- The user has clicked on a link for a category, as displayed by the
  main page of the catalog (index.php) and the shopping cart form.
  In this case, the $category_id variable is set to the ID of the
  category, and the $product_id variable has no value.  The script
  retrieves information about the category and any products it contains
  and displays it to the user. Products are listed as links back to
  this script including the category_id and the appropriate product_id.

- The user has clicked on a link for a product, as displayed by this page
  and . In this case, both the $category_id and $product_id variables
  have values, and information about the product and any styles and substyles
  it contains is retrieved from the database and displayed to the user.

- The user has clicked on the 'Continue Shopping' button of the
  form created by the keep_shopping() function (defined in functions.php),
  which is displayed as part of the shopping cart form (cart_form.php).
  In this case, the form passes in the values for $category_id and
  $product_id known to it at the time. If these variables are not empty,
  the script proceeds as described above.  Otherwise, the script
  redirects the user to the main page of the catalog and exits.

The script also prints out navigational links allowing the user to
return to the main page, or to display of a category if the script
is currently displaying information about a product.

*/

include 'header.php';
set_method_variable_value($_GET, ['category_id', 'product_id']);

if (empty($category_id)) {
	// go to the main page to display a list of categories
	header("Location: index.php");
	exit;
}

// begin constructing the page title with a link to the main page
$page_title = anchor_tag("index.php", "Bag'O'Stuff");

// create a new object of the CartCategory class (defined in cart_category_class.php)
$c = new CartCategory;

if (empty($product_id)) {
	// we only have a category ID - load information about the category
	// and any products it contains from the database. use the
	// LoadCategory() method inherited by the CartCategory class
	// from the Category class (defined in /book/catalog/category_class.php)
	$c->LoadCategory($category_id);

	// add the name of the category to the page title and begin the page
	$page_title .= ": $c->category";
	include "start_page.php";

	// display information about the category
	$c->PrintCategory();
} else {
	// we have a product ID - create a new CartProduct class object
	// (defined in cart_product_class.php) and load information from
	// the database about the product and any styles it contains. use the
	// LoadProduct() and LoadStyles() methods inherited by CartProduct
	// from the Product class (defined in /book/catalog/product_class.php).
	$p = new CartProduct;
	$p->LoadProduct($product_id);

	// LoadStyles() gets substyle information for each style of the product
	$p->LoadStyles();

	// get information about the category to which this product belongs.
	// (note: we use the FetchCategory() method rather than LoadCategory()
	// because we only need information about the category, not about
	// all of its products, since we're looking at one of them.)
	$c->FetchCategory($p->category_id);

	// add a link to the category and the name of the product to the page title and begin the page
	$page_title .= ": "
		.anchor_tag("display.php?category_id=$c->category_id"
			, $c->category
		)
		.": $p->product"
	;
	include "start_page.php";

	// display information about the product
	$p->PrintProduct();
}

include "end_page.php";

?>
