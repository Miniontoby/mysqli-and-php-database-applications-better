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
Name: index.php
Purpose: This is the main page of the application.

It is accessed by links displayed at the top of the display page
(display.php), and by a form displayed in the checkout form
(checkout.php) by the keep_shopping() function (defined in functions.php)

- bla
*/

include "header.php";

include "start_page.php";

print paragraph("Here at Bag'O'Stuff, we've got so much stuff, we don't know what to do with it. So buy some and help us clear out some space.");

print subtitle("What've We Got?");

// get a list of categories and display them as links to the display page
$result = safe_query("select * from categories order by category_id");
while ($row = mysqli_fetch_array($result)) {
	$values[] = anchor_tag("display.php?category_id=".$row["category_id"], $row["category"]);
}
print ul_list($values);

include "end_page.php";

?>
