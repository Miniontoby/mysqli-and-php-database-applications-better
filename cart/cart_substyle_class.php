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
Name: cart_substyle_class.php
Purpose: This class defines the CartSubStyle class, an extension of the
SubStyle class (defined in /book/catalog/substyle_class.php).

It is accessed by an include statement in classes.php.

*/

class CartSubStyle extends SubStyle {
	// Methods:

	// void CartSubStyle ([object parent [, array attributes]])
	// This is the constructor method for the CartSubStyle class.
	// It passes its arguments on to the SubStyle constructor
	// to set properties for the object.
	function CartSubStyle ($parent="",$atts="") {
		$this->SubStyle($parent,$atts);
	}

	// string PrintSubStyle ([int style_price [, string style_description [, string product_description]]])
	// This method overrides the PrintSubStyle() method of the Style
	// class. It constructs a string containing an order form
	// for the object and returns it.
	function PrintSubStyle(int $style_price=0, string $style_dsc="", string $product_dsc=""): string {
		// initialize the item description for the order form with the name of the substyle
		$this->item = $this->substyle;

		// begin adding extra descriptive information (if any)
		$extra = "";
		if ($this->price > 0 && $this->price != $style_price) $extra .= $this->price;
		else {
			// if the price of the substyle is equal to the style price, or the substyle has no price,
			// don't display a price and use the style price in the order form.
			$this->price = $style_price;
		}
		if (!empty($this->description) && $this->description != $style_dsc && $this->description != $product_dsc) {
			// only display the substyle description if different from that of the style and the product.
			if (!empty($extra)) $extra .= " - ";
			$extra .= $this->description;
		}
		if (!empty($extra)) $extra = " ($extra)";
		$this->item .= $extra;

		// use the order_form() method of the Base class (defined in cart_base_class.php) to build
		// an HTML form for ordering the substyle and return it.
		$output = $this->order_form();
		return $output;
	}
}
?>
