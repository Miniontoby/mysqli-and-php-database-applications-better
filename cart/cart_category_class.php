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
Name: cart_category.php
Purpose: This script defines the CartCategory class, an extension
of the Category class (defined in /book/catalog/category_class.php).

This script is accessed by an include statement in classes.php.

*/

class CartCategory extends Category {
	// Methods:

	// void CartCategory ([object parent [, array attributes]])
	// This is the constructor method for the CartCategory class.
	// Its arguments are passed on to the Category constructor
	// method.
	function CartCategory ($parent="",$atts="") {
		$this->Category($parent,$atts);
	}

	// void AddProduct ([object parent [, array attributes]])
	// This method overrides the AddProduct() method of the
	// Category class. It constructs a new CartProduct object
	// (defined in cart_product.php), based on the arguments
	// to the method, and stores it as a new entry in the
	// products array property.
	function AddProduct($parent, $atts) {
		$this->products[] = new CartProduct($parent,$atts);
	}

}
?>
