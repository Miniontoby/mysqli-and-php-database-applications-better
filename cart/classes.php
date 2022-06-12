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
Name: classes.php
Purpose: This script includes the class definitions used in this application.
Several of these come from the Catalog application.

It is accessed by an include statement in header.php. This script
must not be included more than once by any script - multiple
includes will attempt to redefine the classes and result in an error.

Note that the order in which the class definitions are included is 
important. The Base class definition in cart_base_class.php must
come first, as all the other classes are extensions of it. The class 
definitions from the Catalog must precede the local class definitions, 
as the local classes are (mostly) extensions of the Catalog classes.
Within each group, generally, each class is an extension of the previous
one, so its definition must come afterwards.

*/

include "cart_base_class.php";
include "../catalog/category_class.php";
include "../catalog/product_class.php";
include "../catalog/style_class.php";
include "../catalog/substyle_class.php";
include "cart_category_class.php";
include "cart_product_class.php";
include "cart_style_class.php";
include "cart_substyle_class.php";
include "user_class.php";
include "address_class.php";
include "order_class.php";
include "item_class.php";
?>
