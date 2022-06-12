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
Name: item_class.php
Purpose: This script defines the Item class, an extension of the Order
class (defined in order_class.php).

It is accessed by an include statement in classes.php.

*/

class Item extends Order {
	var $killme;
	// Methods:


	// void Item ([object parent [, array attributes]])
	// This is the constructor method for the Product class.
	// It passes its arguments to the Base class constructor
	// (defined in cart_base_class.php) to set properties
	// for the object.
	function Item ($parent="",$atts="") {
		$this->Base($parent,$atts);
	}

	// int SaveItem (void)
	// This method attempts to write the information from the object
	// to the items database table. If no order or item ID is set for
	// the object, the error property is set to an error message and the
	// method returns FALSE. Otherwise, it returns the result of
	// a 'replace into' query that writes the item to the database.
	// ('replace into' will update any record with a matching
	// order_id and item_id value, and create one if no matching
	// record exists.)
	function SaveItem(): int {
		if (empty($this->order_id)) {
			$this->error = "order_id required";
			return FALSE;
		}

		// get versions of the style_id and substyle_id properties of the object that are suitable for use
		// in an SQL statement, using the sql_format() method of the Base class. (they may be empty strings
		// if this item is just a product.)
		$nullstyle_id = $this->sql_format("style_id");
		$nullsubstyle_id = $this->sql_format("substyle_id");

		// update the items table and return the result
		return safe_query("replace into items set order_id = {$this->order_id}, item_id = {$this->item_id}, product_id = {$this->product_id}, style_id = $nullstyle_id, substyle_id = $nullsubstyle_id, quantity = {$this->quantity}, price = {$this->price}, total_price = {$this->total_price}");
	}
}
?>
