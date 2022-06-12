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
Name: cart_form.php
Purpose: This script displays an HTML form containing information from
the user's shopping cart. It calculates the total price for the items
in the cart, and allows the user to change the quantities of the items
and recalculate the total price.

It is accessed by include statements in cart.php and checkout.php.

*/

// if $cart is not an Order object, make it one

global $cart;
set_method_variable_value($_SESSION, ['cart', 'last_item']);
set_method_variable_value($_POST, ['quantity', 'order_item', 'category_id', 'product_id', 'style_id', 'substyle_id', 'price', 'again', 'remove', 'recalc']);
if (!is_object($cart)) $cart = new Order();

// initialize the URL for displaying items from the cart with the name of the display script, formatted as an absolute URL to the regular
// (non-secure) server by the regular_url() function (defined in /book/functions/basic.php).
$href = regular_url("display.php");

if ($order_item == "Order!") {
	// create a new CartSubStyle object. as the lowest class in our class hierarchy (low == furthest from Base), it is an extension
	// of all the other classes, and so can access all of their methods. we will use this to hold any new item to be added to the cart.
	$t = new CartSubStyle;

	// the $last_item variable holds the description of the last item ordered by the user. we use it to prevent multiple
	// orders of the same item, typically caused by an itchy finger on the 'Order!' button. if the user wants two of
	// an item instead of one, they can change the quantity for the item.

	// if the cart is empty, of course, there is no previously ordered item - set $last_item to an empty string.
	if (count($cart->items) == 0) $last_item = "";

	// the $item variable will be set to a description of the ordered item. initialize it to an empty string.
	$item = "";

	if (!empty($product_id)) {
		// we at least have a product ID.  get information about the product category and its category from the database,
		// and add links to the category and product to the item description.
		$t->FetchCategory($category_id);
		$href .= "?category_id={$t->category_id}";
		$item .= anchor_tag($href,$t->category);

		$t->FetchProduct($product_id);
		$href .= "&product_id={$t->product_id}";
		$item .= "- ".anchor_tag($href,$t->product);
	}
	if (!empty($style_id)){
		// we have a style ID. get information about the style from the database and add the style name to the item
		// description. (styles are not individually displayed.)
		$t->FetchStyle($style_id);
		$item .= "- {$t->style}";
	}
	if (!empty($substyle_id)) {
		// we have a substyle ID. get information about the substyle from the database and add the substyle name to the item
		// description. (substyles are not individually displayed.)
		$t->FetchSubStyle($substyle_id);
		$item .= "- {$t->substyle}";
	}

	if (!empty($item) && $last_item != $item) {
		echo "Adding to card!";
		// if we have an item description and it is not the same as the last item ordered, add the new item to the user's shopping cart.
		$cart->AddItem($cart, array(
			"item" => $item, "product_id" => $product_id, "style_id" => $style_id, "substyle_id" => $substyle_id, "price" => $price, "quantity" => $quantity
		));
	}

	// set $last_item to the item just ordered (if any)
	$last_item = $item;
} elseif ($again == "please") {
	// which just means, we're coming from a submitted cart form, where $again is set to "please" in a hidden field. we test
	// this, rather than the value of $submit as in other examples, so the user can hit the ENTER key after typing in a new
	// quantity or checking remove boxes and get a recalculation, without actually pressing the 'Recalculate' button.

	// for each item in the cart, set its quantity property to the corresponding value from the $quantity[] array
	// built by PHP from the 'quantity[$row]' fields submitted from the form.
	$quantity = (array)$quantity;

	reset($cart->items);
	while (list($row,) = each($cart->items)) {
		// by adding 0 explicitly, PHP will set the value of the quantity property to at least 0, even if,
		// for some reason, the user has set the field to a blank value.
		$cart->items[$row]->quantity = $quantity[$row] + 0;
	}

	$remove = (array)$remove;
	while (list($row,$value) = each($remove)) {
		// tag the item for removal by CalculateTotals()
		$cart->items[$row]->killme = $value;
	}
}

// recalculate the total price for each item in the cart
$cart->CalculateTotals();

// display the contents of the shopping cart
print start_form();
print hidden_field("again","please");
print start_table(array("border"=>1));
print table_row("<b>Item</b>", "<b>Quantity</b>", "<b>Price</b>", "<b>Total</b>", "<b>Remove?</b>");

reset($cart->items);
$total_price = 0; $total_quantity = 0;
while (list($row,$item) = each($cart->items)){
	// display each item in the cart. the item description will include links to the display page for the
	// various elements of the item (category, product, style, as applicable). (see above where $item is constructed.)

	// display the total price for each item as a US dollar value (2 decimal places with a dollar sign in front).

	// display a checkbox allowing the user to remove an item from the cart.
	print table_row($item->item
		, text_field("quantity[$row]",$item->quantity,3)
		, table_cell($item->price, array("align"=>"right"))
		, table_cell(money($item->total_price)
			, array("align"=>"right")
		)
		, checkbox_field("remove[$row]", "yes", "remove")
	);

	// keep a running total of the quantity and price of items in the cart.
	$total_price += $item->quantity * $item->price;
	$total_quantity += $item->quantity;
}

// print out totals
print table_row("<b>Grand Total:</b>"
	, "<b>$cart->total_quantity</b>"
	, ""
	, table_cell("<b>".money($cart->total_price)."</b>"
		, array("align"=>"right")
	)
);

print end_table();

// the 'Continue Shopping' button displayed by the keep_shopping() function (defined in functions.php) runs in its own form.
// so we display it in an HTML table with the 'Recalculate' button of the shopping cart form to keep them side-by-side.
print start_table();
print table_row(submit_field("recalc","Recalculate") . end_form(), keep_shopping($category_id,$product_id));
print end_table();

?>
