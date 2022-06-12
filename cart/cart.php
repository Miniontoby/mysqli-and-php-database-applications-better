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
Name: cart.php
Purpose: This script displays the current contents of the user's
shopping cart. It allows the user to change the quantity of the
items in the cart, continue shopping on the site, or move to
checkout.

It is accessed by the HTML form displayed by the order_form()
method of the Base class (described in cart_base.php).

*/

include "header.php";

// set the page title with as a link back to the main page of the site (index.php)
$page_title = anchor_tag("index.php","Bag'O'Stuff").": Shopping Cart";
include "start_page.php";
// display the shopping cart form
include "cart_form.php";
include "end_page.php";

?>
