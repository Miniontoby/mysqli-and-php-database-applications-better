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
Name: order_class.php
Purpose: This script defines the Order class, an extension of the
Address class (defined in address_class.php).

It is accessed by an include statement in classes.php.

*/

class Order extends Address {
	// Properties:

	// array items
	// The items property will be set to an array of Item class objects.
	var	$items;
	var 	$error;

	// Methods:

	// void Order ([object parent [, array attributes]])
	// This is the constructor method for the Order class.
	// It assigns an empty array to the items property,
	// and passes its arguments to the Base class constructor
	// (defined in cart_base_class.php) to set other properties
	// for the object.
	function Order ($parent="",$atts="") {
		$this->items = array();
		$this->Base($parent,$atts);
	}

	// boolean FetchOrder ([int order_id])
	// This method retrieves information about an order, identified
	// by either the argument or the order_id property, from the
	// orders database table. If no order_id is defined, the error
	// property is set to an error message and the method returns
	// FALSE. Otherwise, the information from the database is
	// passed to the Construct() method of the Base class to be
	// stored as properties of the object.
	function FetchOrder(int $order_id = 0): boolean {
		if (!empty($order_id)) $this->order_id = $order_id;

		if (empty($this->order_id)) {
			$this->error = "no order_id to fetch";
			return FALSE;
		}

		// in addition to the record from the orders table, get any shipping data associated with this order
		$result = safe_query("select o.*, s.shipping, s.per_item, s.per_order from orders o left join shipping s on o.shipping_id = s.shipping_id where o.order_id = {$this->order_id} group by o.order_id");
		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// void LoadOrder ([int order_id])
	// This method calls FetchOrder() to retrieve information
	// about an order from the database. It then gets the
	// Address and User information for the address and user
	// records linked to this order.  The method then checks if there
	// are any items associated with the order. If there are,
	// they are retrieved and stored in the items array property
	// by the AddItem() method.
	function LoadOrder(int $order_id=0): void {
		$this->FetchOrder($order_id);
		$this->FetchAddress($this->address_id);
		$this->FetchUser($this->user_id);

		$result = safe_query("select count(*) from items where order_id = {$this->order_id}");
		$this->item_count = mysqli_result($result,0);
		if ($this->item_count > 0) {
			$result = safe_query("select i.*, p.product, s.style, m.substyle, c.category from items i left join products p on i.product_id=p.product_id left join categories c on p.category_id=c.category_id left join styles s on i.style_id=s.style_id left join substyles m on i.substyle_id=m.substyle_id where i.order_id = {$this->order_id}");
			while ($row = mysqli_fetch_array($result,MYSQLI_ASSOC)) {
				$this->AddItem($this,$row);
			}
		}
	}

	// void AddItem ([object parent [, array attributes]])
	// This method creates an Item class object based on
	// the arguments and stores it in the items array property.
	function AddItem(object $parent, array $atts): void {
		array_push($this->items, new Item($parent, $atts));
		//$this->items[] = new Item($parent,$atts);
	}

	// boolean SaveOrder(void)
	// This method writes the object to the database. If the
	// address_id property is empty and cannot be set, the
	// method sets the error property to an error messsage
	// and returns FALSE. Otherwise, it updates the orders
	// and items tables and returns TRUE.
	function SaveOrder(): boolean {
		global $mylink;
		if (empty($this->address_id) || $this->save_as_new == "yes") {
			// this is either a new address or the user has asked to treat it as one. in either case,
			// use the SaveAddress() method of the Address class to create a new record in the addresses
			// table with the information from the object. if successful, SaveAddress() will set the
			// address_id property to the ID of the new record.
			$this->SaveAddress();
		}
		if (empty($this->address_id)) {
			$this->error = "address_id required";
			return FALSE;
		}
		if (empty($this->order_id)) {
			// this is a new order - create a new record in the orders table.
			if (!safe_query("insert into orders (address_id) values ('{$this->address_id}')")){
				echo "Error whilst inserting order!<br>";
				exit;
			}

			// get the ID of the new record (automatically assigned by MySQL) and store it in the order_id property.
			$this->order_id = mysqli_insert_id($mylink);
		}

		// set the total price for each item in the order and the order as a whole.
		$this->CalculateTotals();

		// set default values for the order status and shipping methods.
		if (empty($this->status_id)) $this->status_id = 0;
		if (empty($this->shipping_id)) $this->shipping_id = 1;

		// update the orders table. 'replace into' will update an existing record for this order_id or create a new one if necessary.
		if (!safe_query("replace into orders set order_id = {$this->order_id}, user_id = {$this->user_id}, address_id = {$this->address_id}, status_id = {$this->status_id}, total_price = {$this->total_price}, shipping_id = {$this->shipping_id}, ship_cost = {$this->ship_cost}, cc_number = '{$this->cc_number}', cc_type_code = '{$this->cc_type_code}', cc_exp_yr = {$this->cc_exp_yr}, cc_exp_mon = {$this->cc_exp_mon}")){
			echo "Not able to update!<br>";
			exit;
		}

		if (count($this->items) > 0) {
			// this object contains item information -
			// remove the current set of items and
			// replace them with the contents of
			// the items property.
			safe_query("delete from items where order_id = {$this->order_id}");
			while (list($i,) = each($this->items)) {
				// use a reference to set the properties of the objects stored in the array
				$item = &$this->items[$i];
				$item->order_id = $this->order_id;
				// we want the lowest item ID to be 1, not 0
				$item->item_id = $i + 1;
				$item->SaveItem();
			}
		}
		return TRUE;
	}

	// void CalculateTotals (void)
	// This method calculates total prices for each item of the
	// order and for the order as a whole. Items that are flagged
	// for deletion are removed from the items array property.
	function CalculateTotals(): void {
		// initialize the totals for the object
		$this->total_quantity = 0;
		$this->total_price = 0;

		reset($this->items);

		// build a new copy of the items property
		$new_items = array();

		// get a copy of each object in the items array
		while (list(,$i) = each($this->items)) {
			if ($i->killme != "yes") {
				// set the totals for this item
				// and store it in the new items array
				$i->total_price = $i->quantity * $i->price;
				$this->total_price += $i->total_price;
				$this->total_quantity += $i->quantity;
				$new_items[] = $i;
			}
		}
		$this->items = $new_items;
		reset($this->items);

		// set a default for the shipping method
		if (empty($this->shipping_id)) $this->shipping_id = 1;

		// get data about the shipping method used by this order
		$result = safe_query("select * from shipping where shipping_id = $this->shipping_id");
		$this->Construct(mysqli_fetch_array($result,MYSQLI_ASSOC));

		// set the shipping costs for this order
		$this->ship_cost = $this->per_order + ($this->total_quantity * $this->per_item);
	}

	// boolean ValidateCard (void)
	// This method uses the CCVal() function (defined in ccval.php)
	// to validate the format of the credit card number
	function ValidateCard(): bool {
		if (!CCVal($this->cc_number,$this->cc_type_code)) {
			$this->error = "Invalid card number";
			return FALSE;
		}
		return TRUE;
	}

	// boolean ChargeCard (void)
	// This method uses the PHP cURL functions (see
	// http://www.zend.com/manual/ref.curl.php) to
	// send the credit card information stored in the object
	// to AuthorizeNet and attempt to charge the card.
	function ChargeCard(): bool {
		// calculate the totals for the order here, just
		// to make sure it's been done.
		$this->CalculateTotals();

		$total_charged = $this->total_price + $this->ship_cost;

		// format an expiration date for the user's credit card
		// in the style expected by AuthorizeNet.
		$exp = sprintf("%02d/%04d", $this->cc_exp_mon, $this->cc_exp_yr);

		// set the URL used to charge the card. (note: we aren't
		// *really* charging any cards here. the "x_login=testdriver"
		// argument should give that away. you need to get an
		// account with AuthorizeNet to actually charge cards.)
		$authorize_net_url = "https://secure.authorize.net/gateway/transact.dll?x_ADC_URL=FALSE&x_ADC_Delim_Data=TRUE&x_login=testdriver&x_version=3.0&x_amount=$total_charged&x_Card_Num=$this->cc_number&x_Exp_Date=$exp";

		// prepare an error message.
		$this->error = "connection to authorize.net failed";

		// even though the CURL handle is returned
		// by the curl_init() function, it still has to
		// be declared as a global variable, for some reason.
		global $ch;

		// curl_exec() sends its output to STDOUT (!).
		// use the PHP output buffering functions to capture
		// that output.
		ob_start();

		// send the request
		$ch = curl_init($authorize_net_url);
		curl_exec($ch);
		curl_close($ch);

		// get the results from the buffered output and
		// then erase it.
		$buffer = ob_get_contents();
		ob_end_clean();

		if ($buffer == "") return FALSE;

		// AuthorizeNet returns a comma-separated list
		// of field values. see the authorizenet.response
		// file in this directory for a description
		// of what's returned. for now, all we care
		// about is the first field: 1 == Approved,
		// 2 == Declined, 3 == Error. the fourth field
		// contains a description of the result,
		// which we use as an error message.
		$this->rvars = explode(",",$buffer);
		$this->auth_result = $this->rvars[0];
		$this->error = $this->rvars[3];

		if ($this->auth_result != 1) return FALSE;

		return TRUE;
	}

	// string PrintOrder (void)
	// This format constructs a string containing an HTML table
	// that displays information about this order and returns it.
	function PrintOrder() {
		$output = "";
		$output .= start_table();
		$output .= table_row("<b>Order#:</b>", $this->order_id);
		$output .= table_row("<b>Name:</b>", "$this->firstname $this->lastname");
		$output .= table_row("<b>Email:</b>", $this->email);
		$output .= table_row("<b>Address:</b>", $this->PrintAddress());
		$item_cell = start_table();
		$item_cell .= table_row("<b>Item</b>", "<b>Qty</b>", "<b>Price</b>");

		// set up an array of property names
		$a = array("category","product","style","substyle");

		// walk through the list of items for this order
		while (list($i,) = each($this->items)) {
			$item = &$this->items[$i];
			reset($a);
			$sep = "";
			$name = "";

			// for each property name...
			while (list(,$n) = each($a)) {
				if (!empty($item->$n)) {
					// the property is not empty -
					// add it to the description
					// of the item
					$name .= $sep.$item->$n;
					$sep = "-";
				}
			}

			$item_cell .= table_row($name, $item->quantity, $item->total_price);
		}
		$item_cell .= end_table();
		$output .= table_row("<b>Order Details:</b>", table_cell($item_cell));
		$total = $this->total_price + $this->ship_cost;
		$output .= table_row("<b>Shipped Via:</b>", $this->shipping);
		$output .= table_row("<b>Shiping Costs:</b>", money($this->ship_cost));
		$output .= table_row("<b>Total for Order:</b>", money($total));
		$output .= end_table();
		return $output;
	}
}
?>
