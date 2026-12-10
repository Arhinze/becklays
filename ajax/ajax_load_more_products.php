<?php

include_once($_SERVER["DOCUMENT_ROOT"]."/php/connection.php");
include_once($_SERVER["DOCUMENT_ROOT"]."/php/account-manager.php");

if(isset($_GET["s"])) {
    $skip_these = htmlentities($_GET["s"]);
    $callout_these = htmlentities($_GET["c"]);
}

$category = "no-category";
if(isset($_GET["title"])) {
    $category = str_replace(" ", "", htmlentities($_GET["title"]));
    $category = str_replace("same-day", "Same Day", htmlentities($_GET["title"]));
} 

if($category == "no-category"){

$select_call2_stmt = $pdo->prepare("SELECT * FROM products ORDER BY product_id DESC LIMIT ?, ?");
$select_call2_stmt->execute([$skip_these,$callout_these]);
$select_call2_data = $select_call2_stmt->fetchAll(PDO::FETCH_OBJ);

if (count($select_call2_data)>0) { 
    $i=0;
    foreach ($select_call2_data as $sel_c2) {
        $i++;
        $short_description = substr($sel_c2->description,0,36);
        $sel_c2_price = number_format($sel_c2->price);
        $sel_c2_former_price = number_format($sel_c2->former_price);
        echo <<<HTML
            <div class="deal_div"><!-- .deal_div starts --> 
                <a href="/product/$sel_c2->product_url" style="color:inherit"><!-- link to product page starts -->
                <img src="/static/images/$sel_c2->image1" class="deal_img"/>   
                <div class="below_deal_img"><!-- .below_deal_img starts -->
                    <div class="topselling_choice_and_title">
                        <span class="topselling_choice"> Choice </span> &nbsp;
                        <span>
                            $short_description...
                        </span>
                    </div>
                    <span class="deal_price_black">
                        <b>N$sel_c2_price</b> <s class="deal_former_price">N$sel_c2_former_price</s>
                    </span>
                    <div class="star_and_rating">
                        <i class="fa fa-star"></i> <b>4.6</b> <span style="color:#888"> | </span> 1,000+ sold
                    </div>
            
                    <div class="topselling_text">
                        <i class="fa fa-fire"></i> Top selling on Mybilo
                    </div>
                </div><!-- .below_deal_img ends -->
                </a><!-- link to product page ends -->
            </div><!-- .deal_div ends -->
HTML;  
    }
}
} else {//if title is not 'no-category' -- that's for the category page
    $category_stmt = $pdo->prepare("SELECT * FROM categories WHERE category_title =  ? LIMIT ?, ?");
    $category_stmt->execute([$category, 0, 1]);
    $category_data = $category_stmt->fetch(PDO::FETCH_OBJ);

    if ($category_data) {
        $category = str_replace("women", "female", htmlentities($_GET["title"]));

        $all_category_stmt = $pdo->prepare("SELECT * FROM products WHERE category LIKE ? ORDER BY product_id DESC LIMIT ?, ?");
        $all_category_stmt->execute(["%$category%",$skip_these,$callout_these]);
        $all_category_data = $all_category_stmt->fetchAll(PDO::FETCH_OBJ);

        if (count($all_category_data)>0) { 
            $i=0;
            foreach ($all_category_data as $all_cat) {
                $i++;
                $short_description = substr($all_cat->description,0,36);
                $all_cat_price = number_format($all_cat->price);
                $all_cat_former_price = number_format($all_cat->former_price);
                echo <<<HTML
                    <div class="deal_div"><!-- .deal_div starts --> 
                        <a href="/product/$all_cat->product_url" style="color:inherit"><!-- link to product page starts -->
                        <img src="/static/images/$all_cat->image1" class="deal_img"/>   
                        <div class="below_deal_img"><!-- .below_deal_img starts -->
                            <div class="topselling_choice_and_title">
                                <span class="topselling_choice"> Choice </span> &nbsp;
                                <span>
                                    $short_description...
                                </span>
                            </div>
                            <span class="deal_price_black">
                                NG N$all_cat_price
                            </span>  &nbsp; 
                            <span class="deal_former_price">
                                <s>NG N$all_cat_former_price</s>
                            </span> 
                            <div class="star_and_rating">
                                <i class="fa fa-star"></i> <b>4.6</b> <span style="color:#888"> | </span> 1,000+ sold
                            </div>
        
                            <div class="topselling_text">
                                <i class="fa fa-fire"></i> Top selling on Mybilo
                            </div>
                            <!--<i class="fa fa-motorcycle"></i> Free shipping-->
                        </div><!-- .below_deal_img ends -->
                        </a><!-- link to product page ends -->
                    </div><!-- .deal_div ends -->
HTML;
                }
            }
    }
}