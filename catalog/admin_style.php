<?php

include("header.php");
include("authenticate.php");
set_method_variable_value($_GET, ['category_id', 'product_id', 'style_id']);
set_method_variable_value($_POST, ['category_id', 'product_id', 'style_id', 'style', 'description', 'price', 'image_src', 'imagefile', 's_use', 'substyle_id', 'substyle', 's_price', 's_description', 's_image_src', 's_imagefile', 'submit', 'imagefile_name', 's_imagefile_name']);

// construct a new Style object, initializing it with the variables which
// describe the style. if the user has edited a style and submitted the
// form, this will load those edited values into the object. the first
// argument to the Style declaration is blank because there is no parent
// object for the style.

// the $imagefile_name variable is created by PHP when a file has been
// uploaded via the 'imagefile' field. see the comments in the
// admin_product.php file for more information about file uploads.
$s = new Style(""
	, array("style_id"=>$style_id
		, "product_id"=>$product_id
		, "category_id"=>$category_id
		, "style"=>$style
		, "description"=>$description
		, "price"=>$price
		, "image_src"=>$image_src
		, "imagefile"=>$imagefile
		, "imagefile_name"=>$imagefile_name
	)
);

// load information about any substyles that had the 'Use?' checkbox checked
// into the Style object
if (is_array($s_use)) {
	while (list(,$rno) = each($s_use)) {
		$s->substyles[] = new SubStyle(""
			, array("category_id"=>$category_id
				, "product_id"=>$product_id
				, "style_id"=>$style_id
				, "substyle_id" => $substyle_id[$rno]
				, "substyle" => $substyle[$rno]
				, "price" => $s_price[$rno]
				, "description" => $s_description[$rno]
				, "image_src" => $s_image_src[$rno]
				, "imagefile" => $s_imagefile[$rno]
				, "imagefile_name" => $s_imagefile_name[$rno]
			)
		);
	}
}

if ($submit == "Save Changes") {
	if (!$s->SaveStyle()) print subtitle(getValueOfObject($s, 'error'));
} elseif ($submit == "Delete Style") {
	if (!$s->DeleteStyle()) print subtitle(getValueOfObject($s, 'error'));
	else {
		header("Location: admin_product.php?product_id=$s->product_id");
		exit;
	}
}

// set the $mode variable to display the action the user may perform,
// editing an existing style or creating a new one, depending on whether
// or not a style_id was submitted to the script. if one was, retrieve
// information about the style from the database. (note that we do *not*
// retrieve information about the style's substyles here - this is because
// the form retrieves that later, along with information about all the
// other substyles defined for any style of any product in this category.)
$mode = "Add";
if (!empty($s->style_id)) {
	$mode = "Edit";
	$s->FetchStyle();
}

// create a new Product object, initializing the product_id to that
// of the current style. we then load the product information from
// the database. this will set the category_id property of the object,
// enabling us to load the corresponding category data from the database.
// we use a new object here, rather than running the FetchProduct()
// and FetchCategory methods on the Style object, to avoid overwriting
// the style's properties with those of the product and category.
$p = new Product("",array("product_id"=>$s->product_id));
$p->FetchProduct();
$p->FetchCategory();

$page_title = "Catalog Admin: $mode Style";

include("start_page.php");

print start_form("admin_style.php", array("enctype"=>"multipart/form-data"));
print hidden_field("category_id", $p->category_id);
print hidden_field("product_id", $p->product_id);
print hidden_field("style_id", $style_id);

// MAX_FILE_SIZE is a special field name recognized by PHP, that it uses to set a size limit on uploaded files. for more information about
// this field and file uploads, see the admin_product.php file.
print hidden_field("MAX_FILE_SIZE", 1000000);
print start_table();
print table_row("<b>Category</b>", "<b>{$p->category}</b>");

// begin preparing the contents of the product cell, starting with the name of the product.
$product_cell = $p->product;
if (!empty(getValueOfObject($p, 'price')))
	$product_cell .= "- Price: \${$p->price}\n";
	// prices might all be defined at the style or substyle levels. only add the price to the product cell if it is defined.
if (!empty(getValueOfObject($p, 'description')))
	$product_cell .= "<br>{$p->description}\n";

print table_row("<b>Product</b>", "<b>$product_cell</b>");
print table_row("<b>Style</b>", text_field("style", $s->style, 60));
print table_row("<b>Description</b>", textarea_field("description",$s->description,60,4));
print table_row("<b>Price</b>" , "$".text_field("price", $s->price));

$image_cell = "";
if (!empty($s->image_src))
	$image_cell .= image_tag($s->thumb_src, array("align"=>"left", "width"=>$s->thumb_width));
	// if an image has been previously uploaded for this style, display the thumbnail version of it, and make it a link to the full-size version.

// add a field allowing the user to upload an image file for the style. we store the current value of the image_src field in a hidden field,
// to retain it if the user updates other information about the style without uploading a new image.
$image_cell .= hidden_field("image_src",$s->image_src,60) . "<br>\nUpload new image:\n" . file_field("imagefile") . "\n";
print table_row("<b>Image</b>", $image_cell);
print end_table();
print subtitle("Substyles");
print start_table();

// store the font tag used in the cells of the substyles table in a variable,
// to make it simpler to change for all the cells.
$ft = "<font size=2>";
print table_row(
	"$ft<b>Use?</b></font>"
	, "$ft<b>Substyle</b></font>"
	, "$ft<b>Price</b></font>"
	, "$ft<b>Description</b></font>"
	, "$ft<b>Upload New Image</b></font>"
);

// get all existing substyles for any style of any product in this category. the query requires a value for style_id. if we are creating
// a new style, the sql_format() method (defined in base.php) will return the value "null" for use in the query. if the substyle is currently in
// use by this style m.style_id will contain this style's style_id; otherwise, the field will be null, which is returned to PHP as an empty string. for
// each substyle, if a price or description has been previously stored for that substyle for use with this style, those values will be returned.
// otherwise, the corresponding values for the style itself will be used.
$qstyle_id = $s->sql_format("style_id");
$substyle_query = "select b.substyle_id, b.substyle, m.style_id, ifnull(m.price,b.price) as price, ifnull(m.description,b.description) as description, m.image_src from substyles b left join style_substyle_map m on b.substyle_id=m.substyle_id and m.style_id = $qstyle_id where b.category_id = $p->category_id order by m.style_id desc";
$result = safe_query($substyle_query);

// create a SubStyle object for each substyle retrieved from the database and store it in an array
$substyles = array();
$subcount = 0;
while ($row = mysqli_fetch_array($result)) {
	$subcount++;
	$substyles[] = new SubStyle("",$row);
}

// add two blank entries to allow for the creation of new substyles
$substyles[] = new SubStyle("");
$substyles[] = new SubStyle("");

$subcount = count($substyles);

reset($substyles);

// we start the index values for the array fields containing substyle information at 1 because we use the empty() function to determine
// if the substyle has been checked for use, and empty() returns TRUE
// for a value of 0.
$i = 1;
while (list($ti,) = each($substyles)) {
	// using the key value to make a reference to the entry in the substyles array prevents making a copy of the SubStyle object
	// already defined there.
	$t = &$substyles[$ti];

	// if the style_id property of the SubStyle object is empty, it means the substyle is not currently used with this
	// style. setting the match argument for the checkbox_field() function to "not" assures that the field will not be checked,
	// since it will match neither the label (an empty string) nor the value ($i).
	$checked = empty($t->style_id) ? "not" : $i;
	$s_row_cell = checkbox_field("s_use[$i]", $i, "", $checked) . hidden_field("substyle_id[$i]",getValueOfObject($t, 'substyle_id'));
	$substyle_cell = text_field("substyle[$i]",getValueOfObject($t, 'substyle'));
	$s_price_cell = text_field("s_price[$i]",getValueOfObject($t, 'price'),10);
	$s_dsc_cell = textarea_field("s_description[$i]",getValueOfObject($t, 'description'),30,2);
	$s_image_cell = "";
	if (!empty(getValueOfObject($t, 'image_src')))
		$s_image_cell .= image_tag($t->thumb_src, array("align"=>"left", "width"=>$t->thumb_width));
		// if an image has been uploaded for the substyle, display the thumbnail version of it, and make it a link to the full-size version.

	// store the current value of the image_src field for the substyle and display a field to allow the user to upload a new image.
	$s_image_cell .= hidden_field("s_image_src[$i]",getValueOfObject($t, 'image_src')) . file_field("s_imagefile[$i]") . "\n";
	print table_row($ft . $s_row_cell, $ft . $substyle_cell, $ft . $s_price_cell, $ft . $s_dsc_cell, $ft . $s_image_cell);
	$i++;
}
print end_table();
print submit_field("submit", "Save Changes");
if (!empty($s->style_id))
	print submit_field("submit", "Delete Style");
	// if we are editing an existing style, display a button to allow the user to delete it.

print reset_field();
print end_form();

// display links back to the editing pages for the product and category to which this style belongs, as well as a link to the main admin page.
print paragraph(
	anchor_tag("admin_product.php?product_id=$s->product_id"
		, "Back to Product"
	)
	, "&nbsp; | &nbsp;"
	, anchor_tag("admin_category.php?category_id=$s->category_id"
		, "Back to Category"
	)
	, "&nbsp; | &nbsp;"
	, anchor_tag("admin.php", "Admin Page")
);

include("end_page.php");
?>
