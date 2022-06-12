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
Name: user_class.php
Purpose: This script defines the User class, an extension of the
Base class (defined in cart_base_class.php).

It is accessed by an include statement in classes.php.

*/

class User extends Base {
	// Properties:

	// array addresses
	// The addresses property will be set to an array of Address class
	// objects.
	var $addresses;
	var $user_id;
	var $email;
	var $firstname;
	var $lastname;
	var $cc_number;
	var $cc_type_code;

	// Methods:

	// void User ([object parent [, array attributes]])
	// This is the constructor method for the User class.
	// It assigns an empty array to the addresses property,
	// and passes its arguments to the Base class constructor
	// to set other properties for the object.
	function User ($parent="",$atts="") {
		$this->addresses = array();
		$this->Base($parent,$atts);
	}

	// boolean FetchUser ([mixed key])
	// This function attempts to fetch a record from the users
	// table, as identified by the value in the argument.
	// Users may be looked up by the ID value of the record,
	// or by the user's email address. If the argument is
	// empty and no user_id is defined, the method sets
	// the error property to an error message and returns FALSE.
	// Otherwise, it queries the users table for a matching
	// user record. If none is found, the method returns FALSE.
	// If a record is found, its values are passed to the Construct()
	// method of the Base class to be set as properties of the
	// object.
	function FetchUser($key=""): boolean {
		$where = "";
		if (is_numeric($key)) $where = "user_id = $key";
		elseif ($key > "") $where = "email = '$key'";

		if (empty($where) && !empty($this->user_id)) $where = "user_id = {$this->user_id}";
		if (empty($where)) {
			$this->error = "no user_id or email to fetch";
			return FALSE;
		}
		$result = safe_query("select * from users where $where");
		if (!$result || mysqli_num_rows($result) == 0) return FALSE;

		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// void LoadUser ([mixed key])
	// This method calls FetchUser() to retrieve information
	// about a user from the database. It then retrieves any
	// addresses associated with the user and calls AddAddress
	// to store them in the addresses array property.
	// The address_count property is set to the number
	// of addresses found.
	function LoadUser($key=""): void {
		$this->FetchUser($key);
		$result = safe_query("select * from addresses where user_id = {$this->user_id}");
		while ($row = mysqli_fetch_array($result,MYSQLI_ASSOC)) {
			$this->AddAddress("",$row);
		}
		$this->address_count = count($this->addresses);
	}

	// void AddAddress ([object parent [, array attributes]])
	// This method creates an Address class object based
	// on the arguments and stores it in the addresses array property.
	function AddAddress(object $parent, array $atts): void {
		$this->addresses[] = new Address($parent,$atts);
	}

	// int SaveUser (void)
	// This function attempts to write the information from this object
	// to the database. If there is no email address for
	// the user, the error property is set to an error message
	// and the method returns FALSE.  Otherwise, it returns
	// the result of an update to the users table.
	function SaveUser(): int {
		if (empty($this->email)) {
			$this->error = "Email address required";
			return FALSE;
		}
		if (empty($this->user_id))
			$this->FetchUser($this->email); // if we don't have a user ID value, try getting one based on the email address.

		if (empty($this->user_id)) {
			// if we still don't have a user ID, create a new record in the users table
			// and get its ID (automatically assigned by MySQLI).
			$result = @safe_query("insert into users (email) values ('{$this->email}') ");
			$this->user_id = mysqli_insert_id($mylink);
		}
		return safe_query("update users set email = '{$this->email}', firstname = '{$this->firstname}', lastname = '{$this->lastname}' where user_id = {$this->user_id}");
	}
}
?>
