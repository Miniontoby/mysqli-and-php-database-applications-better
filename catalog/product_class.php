<?php

class Product extends Category {
	// Properties:

	//string imagefile
	//string imagefile_name
	// These properties will be used to hold values assigned by PHP
	// when the user uploads an image file for the product.
	var	$imagefile;
	var	$imagefile_name;

	//int 	style_count
	//int 	style_price_count
	//array styles
	// These properties will be used in connection with any styles
	// defined for the product. In particular, the styles property,
	// if used, will be an array of Style class objects.
	var	$style_count;
	var	$style_price_count;
	var	$styles;
	var 	$substyle_price_count;


	// Methods:

	// void Product ([object parent [, array attributes]])
	// This is the constructor method for the Product class.
	// It assigns an empty array to the styles property,
	// and passes its arguments to the Base class constructor
	// method (defined in base_class.php) to set other properties
	// for the object.
	function Product ($parent="",$atts="") {
		$this->styles = array();
		$this->Base($parent,$atts);
	}

	// int SaveProduct (void)
	// This method will attempt to write information about the object
	// to the MySQL products database table.  After specific processing
	// of several properties of the object, the method returns the
	// result of an update query against the products table.
	function SaveProduct() {
		if (empty($this->product_id)) {
			// if we have no product_id, create a record in
			// the products table, then get the ID value for
			// the new record (automatically assigned by
			// MySQL) and store it in the product_id property.
			safe_query("insert into products (category_id, product) values ($this->category_id, '$this->product')");
			$this->product_id = mysqli_insert_id($mylink);
		}

		// use cleanup_text() to prepare the product description
		// for writing to the database
		$cleandsc = cleanup_text($this->description);

		// use the set_image_src() method of the Base class
		// to handle any file uploads and set the values of
		// the image_src and thumb_src properties. if a file
		// has been uploaded, it will be named "product_image_ID.EXT"
		// and stored in the images subdirectory of this application's
		// directory (e.g. "/images/product_image_3.EXT"), where
		// EXT is the appropriate file extension for the image type.
		$this->set_image_src("images/product_image_$this->product_id");

		// get versions of the price and image_src properties
		// suitable for use in an SQL update statement, using
		// the sql_format() method of the Base class.
		$nullprice = $this->sql_format("price");
		$nullimage_src = $this->sql_format("image_src");

		// update the products table and return the result
		return safe_query("update products set product = '$this->product', description = '$cleandsc', price = $nullprice, image_src = $nullimage_src where product_id = $this->product_id");
	}

	// int DeleteProduct ([string confirm])
	// This method will attempt to delete the product described
	// by the object from the database.  If the product_id property
	// is empty, the error property is set to an error message
	// and the method returns FALSE.  If there are still styles
	// belonging to the product in the database, and the confirm
	// argument to the method is not equal to "Confirm Delete",
	// the error property will be set to a string containing
	// a form asking the user to confirm the delete, and the method
	// will return FALSE. If confirm is equal to "Confirm Delete",
	// any styles for this product, and any substyle mappings to
	// those styles, will be deleted.  If the function has not
	// already returned FALSE, it will then return the results
	// of the delete query against the products table.
	function DeleteProduct ($confirm="") {
		if (empty($this->product_id)) {
			$this->error = "no product_id to delete";
			return FALSE;
		}
		$result = safe_query("select style_id from styles where product_id = $this->product_id");
		if (mysqli_num_rows($result) > 0) {
			if (empty($confirm)) {
				$this->error = $this->confirm_delete_form(
"The product $this->product ($this->product_id) still contains styles."
.hidden_field("category_id",$this->category_id)
.hidden_field("product_id",$this->product_id)
					, "Delete Product"
				);
				return FALSE;
			}
			while ($row = mysqli_fetch_object($result)) {
				safe_query("delete from style_substyle_map where style_id = $row->style_id");
			}
			safe_query("delete from styles where product_id = $this->product_id");
		}
		return safe_query("delete from products where product_id = $this->product_id");
	}


	// boolean FetchProduct ([int product_id])
	// This method retrieves information about a product, identified
	// either by the argument to the method or the existing product_id
	// property, from the MySQL products table. If no product_id
	// is defined, the error property is set to an error message
	// and the method returns FALSE. Otherwise, the information for
	// the product is retrieved from the products table and passed
	// to the Construct() method of the Base class to be stored
	// as properties of the object.
	function FetchProduct ($product_id=0) {
		if (!empty($product_id)) $this->product_id = $product_id;
		if (empty($this->product_id)) {
			$this->error = "no product_id specified for fetch";
			return FALSE;
		}

		$result = safe_query("select * from products where product_id = $this->product_id");
		if (!$result) return FALSE;

		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		return TRUE;
	}

	// void LoadProduct ([int product_id])
	// This method calls FetchProduct() to get information from the
	// database about the product described by this object. It then
	// gets a count of the styles and substyles which belong to the
	// product. If any styles exist, information about them is
	// retrieved from the database and stored as Style class objects
	// in the styles array property, by means of the AddStyle()
	// method.
	function LoadProduct ($product_id=0) {
		$this->FetchProduct($product_id);
		$result = safe_query("select count(s.style) as style_count, count(s.price) as style_price_count, count(m.substyle_id) as substyle_count, count(m.price) as substyle_price_count from products p left join styles s on s.product_id=p.product_id left join style_substyle_map m on m.style_id=s.style_id where p.product_id = $this->product_id group by p.product_id");
		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
		if ($this->style_count > 0) {
			$squery = "select * from styles where product_id = {$this->product_id}";
			$sresult = safe_query($squery);
			while ($srow = mysqli_fetch_array($sresult,MYSQLI_ASSOC)){
				$this->AddStyle($this,$srow);
			}
		}
	}

	// void AddStyle ([object parent [, array attributes]])
	// This method creates a Style class object based on the
	// arguments to the method, and stores it as a new entry
	// in the styles array property of this Product object.
	// This method primarily exists so that it can be overwritten
	// by extensions to the Product class (see the Shopping Cart
	// example).
	function AddStyle(object $parent, array $atts = []) {
		$this->styles[] = new Style($parent,$atts);
	}

	// void LoadStyles (void)
	// This method calls the LoadStyle() method on each entry
	// in the styles array property.
	function LoadStyles() {
		reset($this->styles);
		while (list($i,) = each($this->styles)) {
			// we must use a reference to the actual object
			// contained in the styles array, or that object
			// will not be updated by the LoadStyle() method.
			$s = &$this->styles[$i];
			$s->LoadStyle($s->style_id);
		}
	}

	// void PrintProduct (void)
	// This method prints out a description of the object.
	function PrintProduct() {
		$image_tag = "";
		if (!empty($this->image_src)) {
			// if an image has been uploaded for the product,
			// include the thumbnail version of the image,
			// displayed as a link to the full-size version.
			$image_tag = anchor_tag(
				$this->image_src
				, image_tag(
					$this->thumb_src
					, array("align"=>"left"
						, "width"=>$this->thumb_width
					)
				)
			);
		}
		print paragraph($image_tag,$this->description);
		$price = 0;
		$price_label = "Price";
		if (!$this->style_price_count && !$this->substyle_price_count) {
			// if no style or substyle of this product has its own separate price, print out the product's
			// price now, and set the title of the price column
			// of the styles table to blank. (this will make that column essentially invisible.)
			print paragraph("<b>Price:</b> $this->price");
			$price = $this->price;
			$price_label = "";
		}
		if ($this->style_count > 0) {
			// print out styles belonging to this product
			print start_table();
			print table_row("<b>Style</b>"
				, "<b>$price_label</b>"
				, "<b>Details</b>"
			);
			reset($this->styles);
			while (list($i,) = each($this->styles)) {
				// use a reference to avoid making a copy
				// of the Style object in the array
				$m = &$this->styles[$i];

				// pass in the product description, so
				// the PrintStyleRow() method can avoid
				// printing the style's description if
				// it's the same.
				$m->PrintStyleRow($price,$this->description);
			}
			print end_table();
		}
	}
}
?>
