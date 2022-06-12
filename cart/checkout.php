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
Name: checkout.php
Purpose: This script allows the user to complete an order for
the items in their shopping cart.

It is accessed in four circumstances:

- The user has pressed the 'Check Out' button displayed by end_page.php
  at the bottom of the pages of the catalog and the shopping cart form.
  In this case, the $sessid variable is set to the current session ID
  for the user on the regular (non-secure) server. The script uses this
  session ID to gain access to the session variables established previously
  (like the shopping cart), since, as a new thread in a new server, it would
  otherwise get a new session ID and not be able to see those variables.
  The script will display the current contents of the shopping cart,
  followed by an order form for the user's shipping and payment
  information.

- The user has pressed the 'Recalculate' button in the shopping cart
  form. This recalculates item quantities and prices for the contents
  of the cart (see cart_form.php).

- The user has pressed the $info_button button in the form displayed
  by this page. In this case, the $getdata variable is set to the value
  of $info_button (used as the actual value of the button). The script
  will attempt to retrieve previously-stored name and address information
  for the user from the users database table, based on the value of the
  $email variable (either from the form or session data). If found,
  this information is displayed for the user to use in ordering.

- The user has pressed the $order_button button in the form displayed by this
  page.  In this case, the $ordernow variable is set to the value of
  $order_button. The script validates the user's address and payment
  information. If there are any problems, error messages are displayed
  and the form is re-displayed. Otherwise, the user's credit card
  is charged for the order, the order is written to the database,
  and the user is redirected to the receipt page (receipt.php).

Because the form displayed by this script has a field for the user
to enter a credit card number, it runs on a secure server. (Note:
even though there is no need to encrypt the blank form itself, users
often don't understand this, and become nervous when the form is
not accessed through a secure URL. Since we have no heavy HTML content
in our form, it's easier to just give in.)

*/

include "header.php";

set_method_variable_value($_GET, ['sessid', 'zapthis']);
set_method_variable_value($_POST, ['ordernow', 'getdata','user_id','email','firstname','lastname','address','address2','city','state','zip','phone','shipping_id','cc_type_code','cc_number','cc_exp_mon','cc_exp_yr','address_id']);
set_method_variable_value($_SESSION, ['cart', 'email']);

// if a session ID has been passed in, use it
//if (isset($sessid)) session_id($sessid);

// if a value for 'email' was posted to the script from a form, use that in preference to the session variable
if (!empty($_POST["email"])) $email = $_POST["email"];

// set up variables defining the values of the buttons of the form (defining the values once helps avoid errors caused by spleling problems.)
$order_button = "ORDER NOW!";
$info_button = "Get My Info";

global $cart;
if (!is_object($cart))
	$cart = new Order; // if $cart isn't an Order class object (defined in order_class.php), we're not going to do much - the shopping cart will have no items in it.  initialize it as one anyway, to keep the script from breaking.

// load any posted variables into the cart using the Construct() method of the Base class (defined in cart_base_class.php).
$cart->Construct($_POST);

if (!empty($zapthis) && is_array($zapthis)) {
	// if multiple addresses were found for the user from past orders, the user can ask to have one or more of the addresses removed
	// from the database. this is done by checking HTML checkbox fields named "zapthis[]", set to the ID values of the addresses.
	// if at least one of the checkboxes was set, PHP will return the values in array variable $zapthis. (if no checkboxes
	// are checked, $zapthis is not necessarily empty, but it will not be an array.)
	while (list(,$aid) = each($zapthis)) {
		$cart->DeleteAddress($aid);
		// delete the address records using the DeleteAddress() method of the Address class (defined in address_class.php)
	}
}
if (!empty($usethis)) {
	// if multiple addresses were found for the user from past orders, the user can ask to use one of them for this order by clicking
	// on a radio button field named "usethis", set to the ID value of the address. if $usethis is set, get the address record
	// for the ID value, using the FetchAddress() method of the Address class.
	if ($cart->FetchAddress($usethis))
		$cart->address_count = 1; // there is now one and only one address for this order
}

if ($ordernow == $order_button) {
	// the user hit the big ORDER button. validate their credit card and charge it, using the ValidateCard() and ChargeCard()
	// methods of the Order class.
	if ($cart->ValidateCard() && $cart->ChargeCard()) {
		// the charge went through - write the order to the database using the SaveOrder() method of the Order class.
		$cart->SaveOrder();

		// redirect the user to the receipt page for a receipt they can print or save to a file, and exit the script.
		//  pass on the ID value of the new order record an the session ID that was passed in to this script.
		header("Location: receipt.php?order_id={$cart->order_id}&sessid={$sessid}");
		exit;
	}
} elseif ($getdata == $info_button || (empty($cart->user_id) && !empty($email))) {
	// either the user has asked to look up their information in the database, or we don't yet have an ID value for the user but
	// do have an email address. use the LoadUser() method of the User class (defined in user_class.php) to try looking up
	// address information stored for the user from past orders.
	$cart->LoadUser($email);
}

$page_title = "Check Out";
include "start_page.php";

// include the shopping cart form
include "cart_form.php";

// begin the order form. we pass on the session ID value that was passed into this script as a GET-style argument because it makes it easier
// to see if we're in the right session or not.
print start_form("checkout.php?sessid=$sessid");

// store the user ID of the user (if any)
print hidden_field("user_id",$cart->user_id);
print subtitle("User Info");
print start_table();

// display the user's email address, along with the button they can use to ask to check the database for address information.
print table_row("<b>Email:</b>",text_field("email",$cart->email,20) . submit_field("getdata",$info_button));
print table_row("<b>First Name:</b>",text_field("firstname",$cart->firstname,40,40));
print table_row("<b>Last Name:</b>",text_field("lastname",$cart->lastname,40,40));

print table_row("");

if ($cart->address_count == 1)
	$cart->Construct(get_object_vars($cart->addresses[0]));
	// if we've only got one address, load its properties as properties of the shopping cart. the easy case.
elseif ($cart->address_count > 1) {
	// we have more than one possible address from the database
	// for the user. the hard case.
	// begin building an HTML table to display them.
	$useme_cell = start_table(array("border"=>1));

	// begin building a list of address cells
	$useme_row = "";

	// walk through the array of addresses
	while (list($i,) = each($cart->addresses)) {
		// use a reference to avoid copying the object
		$a = &$cart->addresses[$i];

		// build an HTML table cell containing the address
		// and fields for the user to indicate how they
		// would like to use it (if at all), and add the
		// cell to the row string.
		$useme_row .= table_cell(
			$a->PrintAddress()
			."<br>"
			.radio_field("usethis"
				, $a->address_id
				, "Use this address"
			)
			."<br>"
			.checkbox_field("zapthis[]"
				, $a->address_id
				, "Delete this address"
			)
		);
	}

	// add the address cells and close the table.
	// (note: this somewhat presumes there
	// won't be more than two or three addresses - the table
	// will get unwieldy otherwise.)
	$useme_cell .= table_row($useme_row);
	$useme_cell .= end_table();

	// display the addresses
	print table_row("",table_cell($useme_cell));
	print table_row("");
}

// these fields contain any address information that might have been
// directly entered by the user before the database was searched, or
// the information from an address from the database that has been
// selected by the user. in any case, *these* fields are what will
// be used in the order.
print table_row("<b>Address:</b>",text_field("address",$cart->address,40,40));
print table_row("",text_field("address2",$cart->address2,40,40));
print table_row("<b>City:</b>",text_field("city",$cart->city,40,40));
print table_row("<b>State:</b>",select_field("state",states(),$cart->state));
print table_row("<b>Zip:</b>",text_field("zip",$cart->zip,10,10));
print table_row("<b>Phone:</b>",text_field("phone",$cart->phone,20,20));

if (!empty($cart->address_id)) {
	// allow the user to create a new address
	print table_row(""
		, checkbox_field("save_as_new"
			, "yes"
			, "Save this as a new address"
		)
	);
}

print end_table();

// display the available shipping methods
print subtitle("Shipping Info");

print start_table();

print table_row(
	"<b>Shipping Method</b>"
	, table_cell("<b>Per Order</b>",array("align"=>"right"))
	, table_cell("<b>Per Item</b>",array("align"=>"right"))
	, table_cell("<b>Total for This Order</b>",array("align"=>"right"))
);

// if no shipping method has been chosen, use the first one as a default
if (empty($cart->shipping_id)) $cart->shipping_id = 1;

// get the list of shipping methods from the database
$result = safe_query("select shipping_id,shipping,per_item,per_order from shipping");
while ($ship = mysqli_fetch_object($result)) {
	// calculate the cost of using this method. we use a simplistic
	// system: a fixed cost per order, and a per item charge.
	$shiptotal = $ship->per_order + ($cart->total_quantity * $ship->per_item);

	// display the shipping method with a radio field allowing the
	// user to choose it
	print table_row(
		radio_field("shipping_id",$ship->shipping_id,$ship->shipping,$cart->shipping_id)
		, table_cell(money($ship->per_order),array("align"=>"right"))
		, table_cell(money($ship->per_item),array("align"=>"right"))
		, table_cell(money($shiptotal),array("align"=>"right"))
	);
}
print end_table();

// display payment information
print subtitle("Credit Card Info");
print start_table();
if ($cart->error) {
	// if the user tried to place an order and there was an error when validating or charging the card, display it here.
	print table_row(table_cell("<font color=red>$cart->error</font>", array("colspan"=>2)));
	$cart->error = "";
}

// display a test card number in the form for this example by default. it has a valid format, and since we're not really trying
// to charge any cards here, AuthorizeNet will accept it.
if (empty($cart->cc_number)) $cart->cc_number = "4912-7398-07156";

// pick Visa as the default type, to match the default test card number
if (empty($cart->cc_type_code)) $cart->cc_type_code = "vis";

// use the db_radio_field() function (defined in /book/functions/forms.php) to display the accepted credit card types as radio button fields
print table_row("<b>Credit Card:</b>"
	, db_radio_field("cc_type_code","cc_types","cc_type_code","cc_type"
		, "cc_type_code",$cart->cc_type_code
	)
);
print table_row("<b>Number:</b>",text_field("cc_number",$cart->cc_number,20));

// set the variables used to enter the credit card expiration date

for ($i = 1; $i <= 12; $i++) $months[$i] = $i;
for ($i = 2000; $i <= 2022; $i++) $years[$i] = $i;

// use January 2001 as a default expiration date
if (empty($cart->cc_exp_mon)) $cart->cc_exp_mon = 1;
if (empty($cart->cc_exp_yr)) $cart->cc_exp_yr = 2001;
print table_row("<b>Expires:</b>", select_field("cc_exp_mon",$months,$cart->cc_exp_mon) . select_field("cc_exp_yr",$years,$cart->cc_exp_yr));
print end_table();

// save the ID of the address used in this order (if any)
print hidden_field("address_id",$cart->address_id);

// display the order button
print paragraph(submit_field("ordernow",$order_button));
print end_form();
include "end_page.php";

?>
