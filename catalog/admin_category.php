<?php

//ob_start();
include("header.php");
include("authenticate.php");
set_method_variable_value($_GET, ['category_id']);
set_method_variable_value($_POST, ['submit','category', 'category_id', 'description']);

// construct a new Category object, initializing it with the variables 
// describing the category. if the user has edited a category and submitted 
// the form, this will load those edited values into the object. the first 
// argument to the Category declaration is blank because there is no parent 
// object for the category.
$c = new Category(""
	, array("category_id"=>$category_id
		, "category"=>$category
		, "description"=>$description
	)
);

if ($submit == "Save Changes") {
	$c->SaveCategory();
	echo "Saved!";
} elseif ($submit == "Delete Category") {
	if (!$c->DeleteCategory($confirm)) {
		print subtitle($c->error);
	} else {
		header("Location: admin.php");
		exit;
	}
}

// set the $mode variable to display the action the user may perform,
// editing an existing category, or creating a new one, depending on
// whether or not a category_id value was submitted to the script.
// if one was, retrieve information about the category from the database,
// along with any existing products belonging to it.
$mode = "Add";
if (!empty($c->category_id)) {
	$mode = "Edit";
	$c->LoadCategory();
}

$page_title = "Catalog Admin: $mode Category";
include("start_page.php");

print start_form("admin_category.php");
print hidden_field("category_id", $c->category_id);

print start_table();

print table_row("<b>Category</b>", text_field("category", $c->category, 60));

print table_row("<b>Description</b>"
	, textarea_field("description",$c->description,60,4)
);

print end_table();

print submit_field("submit", "Save Changes");

if (!empty($c->category_id)) {
	// if we are editing an existing category, display a button 
	// allowing the user to delete the category.
	print submit_field("submit", "Delete Category");
}

print reset_field();

print end_form();

if (!empty($c->category_id))
{
	// if we are editing an existing category, display a list of links
	// to any existing products for that category, along with a link
	// allowing the user to create a new product.

	print subtitle("Products");

	if (count($c->products) == 0) 
	{
		print "No products exist for this category\n";

	}
	else
	{
		// by only getting the index of each entry in the products
		// array, we avoid unnecessarily creating new copies of the
		// Product objects it contains.
		while (list($i,) = each($c->products))
		{
			$values[] = anchor_tag("admin_product.php"
					."?product_id="
					.$c->products[$i]->product_id
				, $c->products[$i]->product
			);
		}
	}
	$values[] = anchor_tag("admin_product.php?category_id=$c->category_id"
	, "Add New Product"
	);
	print paragraph(ul_list($values));
}

print paragraph(anchor_tag("admin.php","Admin Page"));

include("end_page.php"); 
?>
