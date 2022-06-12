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
Name: cart_style_class.php
Purpose: This script defines the CartStyle class, an extension of the
Style class (defined in /book/catalog/style_class.php).

It is accessed by an include statement in classes.php.

*/

class CartStyle extends Style {
	// Methods:

	// void CartStyle ([object parent [, array attributes]])
	// This is the constructor method for the CartStyle class.
	// It passes its arguments on to the Style class constructor
	// to set properties for the object.
	function CartStyle ($parent="",$atts="") {
		$this->Style($parent,$atts);
	}

	// void AddSubStyle ([object parent [, array attributes]])
	// This method overrides the AddSubStyle() method of the
	// Style class. It creates a new CartSubStyle class object
	// based on the arguments to the method, and stores it
	// as a new entry in the substyles array property of
	// this Style object.
	function AddSubStyle(object $parent, array $atts=[]): void {
		$this->substyles[] = new CartSubStyle($parent,$atts);
	}

	// void PrintStyleRow ([int product_price [, string product_description]])
	// This method overrides the PrintStyleRow() method of the
	// Product class. It prints out information about this object
	// as an HTML table row.
	function PrintStyleRow(int $product_price=0, string $product_dsc=""): void {
		// initialize $price to the product price
		$price = $product_price;

		// if this style has a price and it is different from the product price, use it instead
		if ($this->price > 0 && $this->price != $product_price) $price = $this->price;

		// build the image cell
		$image_cell = "";
		if (!empty($this->image_src)) {
			// if an image has been uploaded for this style, print out the thumbnail version as a link to the full-size image.
			$image_cell = anchor_tag($this->image_src,
				image_tag($this->thumb_src
					, array("align"=>"left")
				)
			);
		}

		// build the description cell
		$dsc_cell = "";
		// if this style's description is different from that of the product, display it.
		if ($this->description != $product_dsc) $dsc_cell = $this->description;

		// build the order cells for the style and its substyles (if any)
		$style_order_cell = "";
		$substyle_order_cell = "";
		if (!$this->substyle_count) {
			// there are no substyles - display an order form for this style.
			$this->item = $this->description;
			$this->price = $price;
			$style_order_cell = $this->order_form();
		} else {
			// there are substyles for this style - the order forms will be displayed at that level. display the substyles.
			$style_order_cell = "<b>Available in:</b> ";

			reset($this->substyles);
			while (list($i,) = each($this->substyles)) {
				// use a reference to avoid copying the object
				$m = &$this->substyles[$i];

				$substyle_order_cell .= 
					$m->PrintSubStyle($price
						, $this->description
						, $product_dsc
				);
			}
		}

		// print out the constructed cells
		print table_row(
			table_cell($this->style)
			, table_cell($image_cell)
			, table_cell($style_order_cell)
			, table_cell($substyle_order_cell)
		);
	}
}
?>
