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
Name: address_class.php
Purpose: This script defines the Address class, an extension of the
User class (defined in user_class.php).

This script is accessed by an include statement in classes.php.

*/

class Address extends User {
	var $address_id;
	var $address_count;
	var $address;
	var $address2;
	var $city;
	var $state;
	var $zip;
	var $phone;
	// Methods:

	// void Address ([object parent [, array attributes]])
	// This is the constructor method for the Address class.
	// It passes its arguments to the Base class constructor
	// (defined in cart_base.php) to set properties for the object.
	function Address ($parent="",$atts="") {
		$this->Base($parent,$atts);
	}

	// boolean FetchAddress ([int address_id])
	// This method retrieves information about an address, indentified
	// either by the argument to the method or the address_id property,
	// from the addresses table. If no address_id is defined, the
	// error property is set to an error message and the method returns
	// FALSE. Otherwise, the information for the address is retrieved
	// and passed to the Construct() method of the Base class to be
	// stored as properties of the object.
	function FetchAddress(int $address_id=0): boolean {
		if (!empty($address_id)) $this->address_id = $address_id;
		if (empty($this->address_id)) {
			$this->error = "no address_id to fetch";
			return FALSE;
		}
		$result = safe_query("select * from addresses where address_id = $this->address_id");
		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// void LoadAddress ([int address_id])
	// This function calls FetchAddress() to get information from
	// the database about an address, identified either by the
	// argument to the method or the address_id property of the
	// object.  It then retrieves information about any orders
	// associated with this address and stores them as Order class
	// objects in the orders array property, by means of the
	// AddOrder() method.  The number of orders found is stored
	// in the order_count property of this object.
	function LoadAddress(int $address_id=0): void {
		$this->FetchAddress($address_id);
		$result = safe_query("select * from orders where address_id = $this->address_id");
		while ($row = mysqli_fetch_array($result,MYSQLI_ASSOC)) {
			$this->AddOrder($this,$row);
		}
		$this->order_count = count($this->orders);
	}

	// void AddOrder ([object parent [, array attributes]])
	// This method creates an Order class object based on the
	// arguments to the method, and stores it as a new entry
	// in the orders array property of this Address object.
	function AddOrder(array $parent, array $atts): void {
		$this->orders[] = new Order($parent,$atts);
	}

	// int SaveAddress (void)
	// This method will attempt to write information about the object
	// to the addresses database table. If the user_id property is
	// empty and cannot be set successfully, the error property is
	// set to an error message and the method returns FALSE. Otherwise,
	// it returns the result of an update to the addresses table.
	function SaveAddress(): int {
		if (empty($this->user_id)) {
			// an address must belong to a user. if the user_id
			// property is empty, call the SaveUser() function
			// of the User class, on the assumption that the
			// object contains information to create a new
			// user record.
			$this->SaveUser();

			if (empty($this->user_id)) {
				$this->error = "user_id required to save address";
				return FALSE;
			}
		}
		if (empty($this->address_id) || !empty($this->save_as_new)) {
			// if the address_id property is empty,
			// or if the save_as_new property is NOT empty,
			// then create a new address record, get the
			// ID of the new record (automatically assigned
			// by MySQL), and store in address_id
			safe_query("insert into addresses (user_id) values ($this->user_id)");
			$this->address_id = mysqli_insert_id($mylink);
		}

		// update the addresses table
		return safe_query("update addresses set address = '{$this->address}', address2 = '{$this->address2}', city = '{$this->city}', state = '{$this->state}', zip = '{$this->zip}', phone = '{$this->phone}' where address_id = {$this->address_id}");
	}

	// int DeleteAddress ([int address_id])
	// This method attempts to delete a record from the addresses
	// database table, identified either by the argument to the
	// method or the address_id property of the object. If no
	// address_id is supplied, the error property is set to an
	// error message and the method returns FALSE. Otherwise,
	// it returns the result of a delete query on addresses.
	function DeleteAddress(int $address_id=0): int {
		if (!empty($address_id)) $this->address_id = $address_id;
		if (empty($this->address_id)) {
			$this->error = "no address_id to delete";
			return FALSE;
		}
		return safe_query("delete from addresses where address_id = $this->address_id");
	}

	// string PrintAddress (void)
	// This method formats a string with the address described
	// by the properties of this object and returns it.
	function PrintAddress(): string {
		$output = "";

		// set a variable to use as a separator
		// between values in the address. start
		// out with "" - we won't separate lines
		// with <br> tags or commas until we
		// find something to be separate from.
		$space = "";

		if (!empty($this->address)) {
			$output .= $this->address;

			// set $space so that the next line added will be separated from this one by <br>
			$space = "<br>";
		}
		if (!empty($this->address2)) {
			$output .= $space.$this->address2;
			$space = "<br>";
		}
		if (!empty($this->city)) {
			$output .= $space.$this->city;

			// set $space so that the next value added will be separated from this one by a comma and a space
			$space = ", ";
		}
		if (!empty($this->state)) {
			$output .= $space.$this->state;

			// set $space so that the next value added will be separated from this one by a space
			$space = "  ";
		}

		if (!empty($this->zip)) $output .= $space.$this->zip;
		if (!empty($output)) $space = "<br>"; // set $space so that the next value added will be separated from the current value of $output by a <br>

		if (!empty($this->phone)) $output .= $space . $this->phone;
		return $output;
	}
}
?>
