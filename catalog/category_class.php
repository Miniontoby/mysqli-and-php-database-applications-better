<?php

class Category extends Base {
	// Properties:

	// The products property will be set to an array.
	// It is intended to be used to contain the Product objects
	// corresponding to the products belonging to this category
	// in the database.
	var	$products;


	// Methods:

	// void Category ([object parent [, array attributes]])
	// This is the constructor method for the Category class.
	// The products property is set to an empty array,
	// and the arguments are passed in to the Base constructor
	// method (see base_class.php).
	function Category ($parent="",$atts="") {
		$this->products = array();
		$this->Base($parent,$atts);
	}

	// void FetchCategory ([int category_id])
	// This method retrieves data from the MySQL category table
	// for the record identified by either the category_id
	// value passed in as an argument, or the category_id property
	// of the object. The data is set to properties of the
	// object by the Construct() method of the Base class.
	function FetchCategory ($category_id=0) {
		if (!empty($category_id)) $this->category_id = $category_id;

		if (empty($this->category_id)) return;
		$result = safe_query("select * from categories where category_id = $this->category_id");
		$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
		$this->Construct($row);
	}

	// void LoadCategory ([int category_id])
	// This method retrieves the data from the MySQL category
	// table for the object, using the FetchCategory() method,
	// and then retrieves the products belonging to this category
	// and stores them as an array of Product objects in the products
	// property, by passing each row retrieved to the AddProduct
	// method.
	function LoadCategory ($category_id=0) {
		$this->FetchCategory($category_id);

		$pquery = "select * from products where category_id = {$this->category_id}";
		$presult = safe_query($pquery);
		while ($prow = mysqli_fetch_array($presult,MYSQLI_ASSOC))
			$this->AddProduct("",$prow);
	}

	// void AddProduct ([object parent [, array attributes]])
	// This method constructs a new Product object, based on
	// the arguments passed into it, and stores the Product object
	// as a new entry in the products array property.
	// This method primarily exists so that it can be overridden
	// by other classes defined as extensions of the Category
	// class (see the Shopping Cart application for an example).
	function AddProduct($parent, $atts) {
		$this->products[] = new Product($parent,$atts);
	}

	// void SaveCategory (void)
	// This method will write the object to the database,
	// either creating a new record if the category_id property
	// is empty, or updating an existing record if it is not.
	// If a new record is created, the ID value for the new
	// record (automatically assigned by MySQL) is retrieved
	// and stored in the category_id property. Before being
	// written to the database, the description property
	// is passed through the cleanup_text() function
	// (defined in /book/functions/basic.php).
	function SaveCategory () {
		$cleandsc = cleanup_text($this->description);
		if (empty($this->category_id)) {
			safe_query("insert into categories (category, description) values ('$this->category','$cleandsc')");
			$this->category_id = mysqli_insert_id($mylink);
		} else
			safe_query("update categories set category = '$this->category', description = '$cleandsc' where category_id = $this->category_id");
	}

	// int DeleteCategory ([string confirm_delete])
	// This method attempts to delete from the MySQL category table
	// the record identified by the category_id property of the object.
	// If category_id is empty, the error property is set to an error
	// message and the method returns FALSE. If it is not empty,
	// and the optional confirm argument is not set to "Confirm Delete",
	// the method checks to see if the category still contains
	// products. If it does, the error property is set to a string
	// containing a form with a submit button named "confirm",
	// whose value is "Confirm Delete", and the method returns FALSE.
	// The calling script can display the error property and allow
	// the user to ask that the property be deleted in any case.
	// If this is done, all styles, substyles, and products in this
	// category will be deleted. Finally, if we have not run into
	// any of the above errors, the method returns the
	// result of the query deleting the category itself.
	function DeleteCategory ($confirm="") {
		if (empty($this->category_id)) {
			$this->error = "No category to delete.";
			return FALSE;
		}
		$result = safe_query("select product_id from products where category_id = $this->category_id");
		if (mysqli_num_rows($result) > 0) {
			if ($confirm != "Confirm Delete") {
				$this->error = $this->confirm_delete_form(
"The category $this->category (#$this->category_id) still contains products."
.hidden_field("category_id",$this->category_id)
					, "Delete Category"
				);
				return FALSE;
			}
			while ($row = mysqli_fetch_object($result)) {
				safe_query("delete from styles where product_id = $row->product_id");
			}
			safe_query("delete from substyles where category_id = $this->category_id");
			safe_query("delete from products where category_id = $this->category_id");
		}
		return safe_query("delete from categories where category_id = $this->category_id");
	}

	// void PrintCategory (void)
	// This method displays any products belonging to this category
	// that have been stored as Product objects in the products array
	// property. The name of each product is printed out as a link to
	// the display.php script which will display more information
	// about that product, followed by the product description.
	function PrintCategory () {
		print start_table();
		while (list($i,) = each($this->products)) {
			$p = &$this->products[$i];
			print table_row(anchor_tag(
				"display.php?category_id=$this->category_id"
					."&product_id=$p->product_id"
				,$p->product
				)
				, $p->description
			);
		}
		print end_table();
	}

}
?>
