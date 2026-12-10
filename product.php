<?php

include_once($_SERVER["DOCUMENT_ROOT"]."/views/Product_Segments.php");

Product_Segments::header($site_name = SITE_NAME_SHORT, $site_url = SITE_URL, $Hi_user = "", $title=$prod_url, $og_desc=PRODUCT_DESC, $og_image=SITE_URL."/static/images/".PRODUCT_IMAGE1, $og_url=SITE_URL."/product/".PRODUCT_URL); 
Product_Segments::body(); 
Product_Segments::product_footer(); 

?>