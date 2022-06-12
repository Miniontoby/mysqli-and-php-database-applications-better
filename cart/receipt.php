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
Name: receipt.php
Purpose: This script displays information about a completed order
that the user can save or print as a receipt.

It is accessed by an HTTP Location header redirect from the
checkout page (checkout.php) when the user's credit card has
been successfully charged for the order and the order written
to the database. The $sessid variable should be set to the
PHP session ID from the user's original session on the regular,
non-secure server.  This script will be run on the same secure
server as the checkout page.

*/

include "header.php";

// we load the order information from the database as a confirmation that the udpate was successful
$o = new Order;
$o->LoadOrder($order_id);
$page_title = "Thank You!";
include "start_page.php";
print subtitle("Here is your receipt:");
print $o->PrintOrder();

// print out the actual total amount charged as returned by AuthorizeNet
print subtitle("Total Charged:".money($cart->rvars[9]));

// this is just a check that an order was retrieved successfully. if so, clear out the cart.
if (count($o->items) > 0) $cart = new Order;

// display the keep_shopping() form - it will send the user to the main page (index.php) on the regular server.
print keep_shopping();

?>
