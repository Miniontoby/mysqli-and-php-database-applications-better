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
Name: cart_product.php
Purpose: This script defines the CartProduct class, an extension of the
Product class (defined in /book/catalog/product.php).

It is accessed by an include statement in classes.php.

*/

class CartProduct extends Product {
	// Methods:

	// void CartProduct ([object parent [, array attributes]])
	// This is the constructor method for the CartProduct class.
	// It passes its arguments on to the Product class constructor
	// method to set properties for the object.
	function CartProduct ($parent="",$atts="") {
		$this->Product($parent,$atts);
	}

	// void AddStyle ([object parent [, array attributes]])
	// This method overrides the AddStyle() method of the
	// Product class. It constructs a new CartStyle class
	// object and stores it as a new entry in the styles
	// array property of this CartProduct object.
	function AddStyle(object $parent, array $atts = []): void {
		$this->styles[] = new CartStyle($parent,$atts);
	}

	// void PrintProduct (void)
	// This method overrides the PrintProduct() method of
	// the Product class. It prints out a description of
	// this object. If this object contains no Style objects,
	// it then uses the order_form() method of the Base
	// class (defined in cart_base.php) to print out
	// an order form for the product.
	function PrintProduct(): void {
		$image_tag = "";
		if (!empty($this->image_src)) {
			// if an image has been uploaded for the product,
			// include the thumbnail version of the image,
			// displayed as a link to the full-size version.
			$image_tag = anchor_tag("../catalog" . $this->image_src,
				image_tag("../catalog" . $this->thumb_src
					, array("align"=>"left")
				)
			);
		}
		print paragraph($image_tag,$this->description);
		$price = 0;
		if (!$this->style_count) {
			// no styles - let the user order the product here.
			print paragraph("<b>Price:</b> {$this->price}");
			$price = $this->price;
			$this->item = $this->description;
			print $this->order_form();
		} else {
			// styles exist - order forms will be displayed
			// later. print out the style information.
			print start_table(array("border"=>1));
			print table_row("<b>Style</b>"
				, "<b>Image</b>"
				, "<b>Style Order</b>"
				, "<b>SubStyle Order</b>"
			);
			reset($this->styles);
			while (list($i,) = each($this->styles)) {
				// use a reference to avoid copying the object
				$m = &$this->styles[$i];

				$m->PrintStyleRow($this->price
					, $this->description
				);
			}
			print end_table();
		}
	}
}
?>
