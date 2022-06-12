<?php


include("header.php");
include("authenticate.php");
set_method_variable_value($_GET, ['category_id', 'product_id']);
set_method_variable_value($_POST, ['submit','product_id', 'category_id', 'product', 'description', 'price', 'image_src', 'imagefile_name', 'imagefile']);

// construct a new Product object, initializing it with the variables which describe the product. if the user has edited a product and
// submitted the form, this will load those edited values into the object. the first argument to the Product declaration is blank because there
// is no parent object for the product.

// the $imagefile_name variable is created by PHP when a file has been uploaded via the 'imagefile' field. imagefile_name is set to the name of
// the original file on the user's machine, minus path information. for more information about file uploads, see the PHP manual -
// http://www.zend.com/manual/features.file-upload.php
$p = new Product(""
	, array("product_id"=>$product_id
		, "category_id"=>$category_id
		, "product"=>$product
		, "description"=>$description
		, "price"=>$price
		, "image_src"=>$image_src
		, "imagefile"=>$imagefile
		, "imagefile_name"=>$imagefile_name
	)
);

if ($submit == "Save Changes") {
	$p->SaveProduct();
	echo "Saved!";
} elseif ($submit == "Delete Product") {
	if (!$p->DeleteProduct($confirm)) {
		print subtitle($p->error);
	} else {
		header("Location: admin_category.php?category_id=$category_id");
		exit;
	}
}

// set the $mode variable to display the action the user may perform,
// editing an existing product or creating a new one, depending on whether
// or not a product_id was submitted to the script. if one was, retrieve
// information about the product from the database, along with any existing
// styles belonging to it.
$mode = "Add";
if (!empty($p->product_id))
{
	$mode = "Edit";
	$p->LoadProduct();
}

$page_title = "Catalog Admin: $mode Product";

// load information about the category to which this product belongs
// from the database. we create a new Category object to do this to
// avoid overwriting the product's properties with those of the category.
$c = new Category("", array("category_id" => $p->category_id));
$c->FetchCategory();

include("start_page.php");

print start_form("admin_product.php", array("enctype"=>"multipart/form-data"));
print hidden_field("category_id",$p->category_id);
print hidden_field("product_id", $p->product_id); 

// MAX_FILE_SIZE is a special variable name recognized by PHP. if the file
// submitted is bigger than this value, the file upload will be aborted.
// the MAX_FILE_SIZE hidden field must be declared in the form before
// any file fields.

// you should note that the only way PHP knows the size of the file is
// to try to upload it. thus, if you set a limit of 2 MB, and the user
// tries to upload a 2.1 MB file, the script will run almost as long as
// if they had submitted a 1.9 MB file - it will just fail in the end.

// the PHP configuration variable 'upload_max_filesize'
// in your php.ini file also sets a limit on the size of a file that can
// be uploaded. it will override the value of MAX_FILE_SIZE if it is smaller.

print hidden_field("MAX_FILE_SIZE", 1000000);

print start_table();

print table_row("<b>Category</b>", "<b>$c->category</b>");

print table_row("<b>Product</b>", text_field("product", $p->product, 60));

print table_row("<b>Description</b>"
	, textarea_field("description", $p->description, 60, 4)
);

print table_row("<b>Price</b>", "$".text_field("price", $p->price, 10));

$image_cell = "";

if (!empty($p->image_src)) 
{ 
	// if there is already an image associated with this product,
	// display the thumbnail version of the image, and make it
	// a link to the full-size version.
	$image_cell .= anchor_tag(
		$p->image_src
		, image_tag($p->thumb_src
			, array("align"=>"left","width"=>$p->thumb_width)
		)
	);
} 

// add a field allowing the user to upload a new file. we store the
// current value of the image_src field, to retain it if the user
// updates other information about the product without uploading a new
// image file.
$image_cell .= hidden_field("image_src", $p->image_src)
	."<br>\n"
	."Upload new file:\n"
	.file_field("imagefile")
	."\n"
;

print table_row("<b>Image</b>", $image_cell);

print end_table();

print submit_field("submit", "Save Changes");
if (!empty($p->product_id))
{
	// if we are editing an existing product, display a button to allow
	// the user to delete the product.
	print submit_field("submit", "Delete Product");
}
print reset_field();

print end_form();

if (!empty($p->product_id))
{
	// if we are editing an existing product, display a list
	// of any existing styles for the product as links to
	// the style editing page, along with a link allowing
	// the user to create a new style.

	print subtitle("Styles");

	if (count($p->styles) == 0)
	{
		print "No styles exist for this product.\n";
	}
	else
	{
		// by only getting the index of each entry in the styles array,
		// we avoid unnecessarily creating new copies of the Style 
		// objects it contains.
		while (list($i,) = each($p->styles))
		{
			$values[] = anchor_tag("admin_style.php?style_id="
					.$p->styles[$i]->style_id
				, $p->styles[$i]->style
			);
		}
	}
	$values[] = anchor_tag("admin_style.php?product_id=$p->product_id"
		, "Add New Style"
	);
	print paragraph(ul_list($values));
}

// display links back to the category editing page for the category
// to which this product belongs, along with a link to the main admin page
print paragraph(
	anchor_tag("admin_category.php?category_id=$p->category_id"
		,"Back to Category"
	)
	, "&nbsp;|&nbsp;"
	, anchor_tag("admin.php","Admin Page")
);

include("end_page.php"); 

?>
