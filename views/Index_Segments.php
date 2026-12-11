<?php
ini_set("display_errors", '1'); //for testing purposes..

include_once($_SERVER["DOCUMENT_ROOT"]."/php/connection.php");
include_once($_SERVER["DOCUMENT_ROOT"]."/php/account-manager.php");

//getting number of products in cart starts
$num_of_products_in_cart = 0;
$customer_id = $user_unique_id;
$num_of_products_in_cart_stmt = $pdo->prepare("SELECT * FROM orders_processor WHERE customer_id = ? AND qty > ? LIMIT ?, ?");
$num_of_products_in_cart_stmt->execute([$customer_id, 0, 0, 100]);
$num_of_products_in_cart_data = $num_of_products_in_cart_stmt->fetchAll(PDO::FETCH_OBJ);
$num_of_products_in_cart = count($num_of_products_in_cart_data);

define("INDEX_NUM_OF_PRODUCTS_IN_CART", $num_of_products_in_cart);
//getting number of products in cart ends

class Index_Segments{
    public static function inject($obj) {
        Index_Segments::$pdo = $obj;
    }
    protected static $pdo;

    public static function main_header($site_name = SITE_NAME_SHORT, $number_of_products_in_cart = INDEX_NUM_OF_PRODUCTS_IN_CART) {
        echo <<<HTML
            <div class="headers"> <!-- start of .headers --> 
                <div class="site_logo_div">
                    <a href="/"><img src="/static/images/becklays_tiny_site_logo.png" class="site_logo"/></a>
                </div>
                <h3 class="site_name">
                    <a href="/">$site_name</a>
                </h3>
                <div class="header_search_icon" style="margin-left:9px;margin-top:8px">
                    <i class="fa fa-search" style="font-size:21px" onclick="show_div('header_search')"></i>&nbsp;
                    <i class="fa fa-heart-o" style="font-size:21px"></i>&nbsp;
                    <a href="/cart"><img src="/static/images/icons/shopping_cart.png" style="width:21px;height:auto"/><!--<i class="fa fa-shopping-cart" style="color:#ff9100"></i>--></a><span id="index_num_of_products_in_cart" style="font-size:12px;padding:1px 5px;margin-left:-4px;margin-bottom:10px;border-radius:100%;color:#fff;background-color:#ff9100">$number_of_products_in_cart</span>&nbsp;
                </div>

                <!--<div class="header_search" id="header_search" style="display:none">
                    <input type="text" placeholder="search for .." class="header_input" id="index_search" onkeyup="ajax_index_search()"/>
                    <span class="x_remove" onclick="clear_and_close('header_search')"><i class="fa fa-times"></i></span>
                </div>--> 

                <!--<div class="header_shopping_cart">
                    <a href="/cart"><img src="/static/images/icons/shopping_cart.png" style="width:24px;height:auto"/></a><span id="index_num_of_products_in_cart" style="font-size:12px;padding:1px 5px;margin-left:-4px;margin-bottom:10px;border-radius:100%;color:#fff;background-color:#ff9100">$number_of_products_in_cart</span>
                </div>-->
            </div> <a name="#top"></a> 
            <!-- end of .headers --> 
HTML;
    }
    
    public static function header($site_name = SITE_NAME_SHORT, $site_url = SITE_URL, $Hi_user = "", $title=SITE_NAME, $og_desc=SITE_NAME_SHORT." - Shop, Pay, Get It Done. Your all-in-one Nigerian marketplace.", $og_image="", $og_url=""){

        $main_header = Index_Segments::main_header();
        $css_version = filemtime($_SERVER["DOCUMENT_ROOT"]."/static/style.css");

        if (isset($_GET["ref"])) {
            $ref = htmlentities($_GET["ref"]);

            if(isset($_COOKIE["ref"])){
                //delete existing referer cookie
                setcookie("ref", $ref, time()-(24*3600), "/");
            }

            //set new referer cookie:
            setcookie("ref", $ref, time()+(12*3600), "/");
        }

        echo <<<HTML
        <!doctype html>
        <html lang="en">
        <head>
          
            <link rel="stylesheet" href="/static/style.css?$css_version"/>
            <link rel="icon" type="image/x-icon" href="/favicon.ico"/>
            <link rel="stylesheet" href="/static/font-awesome-4.7.0/css/font-awesome.min.css">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=RocknRoll+One&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito|Hammersmith+One|Trirong|Arimo|Prompt"/>
            
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                
            <title>$title</title>
            <meta property="og:title" content="$title">
            <meta property="og:description" content="$og_desc">
            <meta property="og:image" content="$og_image">
            <meta property="og:image:secure_url" content="$og_image">
            <meta property="og:image:type" content="image/png">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:url" content="$og_url">
            <meta property="og:site_name" content="$site_name">

            <meta name="google-site-verification" content="z82ZcR8yoldvvRuDl_BBpTn-zsOlLkgtJHXwCfXkI28" /><!-- google site ownership verification -->  
        </head>
        <body>
            $main_header
            <div class="menu_div"><!-- .menu_div starts -->  
                <div class="menu">
                    <label for="menu-box"><div class="all_categories"><i class="fa fa-bars"></i>&nbsp; All &nbsp; </div></label>
                    
                    <div class="menu_item" style="margin-left:99px"><a href="">Marketplace</a></div>
                    <div class="menu_item"><a href="">Supermarket</a></div>
                    <div class="menu_item"><a href="">Services</a></div>
                    <div class="menu_item"><a href="">Finance</a></div>
                    <div class="menu_item"><a href="">Logistics</a></div> 
                    <!--<div class="menu_item"><a href=""><i class="fa fa-user"></i>&nbsp; Sign Up</a></div>-->
                </div> 
            </div> <!-- .menu_div ends -->  

            <div id="search_hint"></div>
            <!-- used by index_ajax_search() function-->
HTML;
       }

       public static function site_menu(){
        return <<<HTML
            <div class="site_menu"><!-- .site_menu starts -->
                <input type="checkbox" id="menu-box" class="menu-box" style="display:none"/>
                <ul class="menu_list"><!-- .menu_list starts -->
                    <label for="menu-box"><div class="grey_area"></div></label> 
                    <li><h3>All Categories</h3></li>
                    <li><a href="">Marketplace</a></li>
                    <li><a href="">Supermarket</a></li>
                    <li><a href="">Services</a></li>
                    <li><a href="">Finance</a></li>
                    <li><a href="">Logistics</a> </li>
                    <li style="margin-top:30px"></li>
                </ul><!-- .menu_list ends -->
            </div><!-- .site_menu ends -->
HTML;
    }
                
        public static function body($site_name = SITE_NAME_SHORT, $site_url = SITE_URL, $number_of_products_in_cart = INDEX_NUM_OF_PRODUCTS_IN_CART){
            $site_name_uc = strtoupper($site_name);
            $site_menu = Index_Segments::site_menu();

            echo <<<HTML
                <div class="main_body">
                <div class="site_content_and_menu"><!-- .site_content_and_menu starts -->

                    $site_menu
                    
                    <div class="site_content"><!-- .site_content starts -->

                    <!-- TOP CATEGORIES start -->
                    <section class="section categories-section">
                        <div class="section-heading">
                            <h2>Our Top Categories</h2>
                            <a href="">View all <i class="fa fa-arrow-right"></i></a>
                        </div>
                        <div class="categories-grid">
                            <a href="" class="category-card">
                                <div class="category-icon green">
                                    <i class="fa fa-shopping-cart"></i>
                                </div>
                                <h3>Marketplace</h3>
                                <p>(Products)</p>
                            </a>
                            <a href="" class="category-card">
                                <div class="category-icon orange">
                                    <i class="fa fa-shopping-basket"></i>
                                </div>
                                <h3>Supermarket</h3>
                                <p>(Groceries)</p>
                            </a>
                            <a href="" class="category-card">
                                <div class="category-icon blue">
                                    <i class="fa fa-wrench"></i>
                                </div>
                                <h3>Artisan Services</h3>
                                <p>(Repairs &amp; More)</p>
                            </a>
                            <a href="" class="category-card">
                                <div class="category-icon blue">
                                    <i class="fa fa-money"></i>
                                </div>
                                <h3>Financial Services</h3>
                                <p>(Airtime, Bills)</p>
                            </a>
                            <a href="" class="category-card">
                                <div class="category-icon green">
                                    <i class="fa fa-motorcycle"></i>
                                </div>
                                <h3>Logistics</h3>
                                <p>(Delivery)</p>
                            </a>
                            <a href="" class="category-card">
                                <div class="category-icon blue">
                                    <i class="fa fa-cube"></i>
                                </div>
                                <h3>More Services</h3>
                                <p>(And Beyond)</p>
                            </a>
                        </div>
                    </section>
                    <!-- TOP CATEGORIES end -->
HTML;


               echo <<<HTML
                    <!--<div class="deal_header"></div>-->
                    <div class="section-heading">
                        <h2>Hot deals ⚡</h2>
                        <a href="">View all <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <!-- All selling on site starts -->
                    <!-- 6 to 12 -->
                    <div class="topselling_div" style="flex-wrap:wrap"><!-- .flex_div starts(.topselling) --> 
HTML;
                        $select_call2_stmt = Index_Segments::$pdo->prepare("SELECT * FROM products WHERE `label` = ? ORDER BY product_id DESC LIMIT ?, ?");
                        $select_call2_stmt->execute(["hot-deals",0,6]);
                        $select_call2_data = $select_call2_stmt->fetchAll(PDO::FETCH_OBJ);

                        if (count($select_call2_data)>0) { 
                            $i=0;
                            foreach ($select_call2_data as $sel_c2) {
                                $i++;
                                $product_name = ucfirst($sel_c2->product_name);
                                $short_description = substr($sel_c2->description,0,36);
                                $sel_c2_price = number_format($sel_c2->price);
                                $sel_c2_former_price = number_format($sel_c2->former_price);
                                
                                echo <<<HTML
                                    <div class="deal_div"><!-- .deal_div starts --> 
                                        <img src="/static/images/$sel_c2->image1" class="deal_img" onerror="this.onerror=null; this.src='/static/images/image-placeholder.png';"/>   
                                        <div class="below_deal_img"><!-- .below_deal_img starts -->
                                            <div class="topselling_choice_and_title">
                                                <span>
                                                    $product_name
                                                </span>
                                            </div>
                                            <span class="deal_price_black">
                                                <b>₦$sel_c2_price</b> <s class="deal_former_price">₦$sel_c2_former_price</s>
                                            </span>
                                            <div class="star_and_rating">
                                                <i class="fa fa-star"></i> <b>4.6</b> <span style="color:#888"> | </span> 1,000+ sold
                                            </div>
            
                                            <div class="deal_add_to_cart">
                                                Add to Cart
                                            </div>
                                        </div><!-- .below_deal_img ends -->
                                    </div><!-- .deal_div ends -->
HTML;
                            }
                        }
                echo <<<HTML
                    </div><!-- .flex_div(.topselling_div) ends -->
                    <!-- All selling on site ends -->

                    <!-- Loading More Products: -->
                    <!--<div class="topselling_div" style="flex-wrap:wrap" id="load_more_12" data-offset = "12"></div>-->
HTML;

            echo<<<HTML
                <!-- SHOP WITH CONFIDENCE starts -->
                <section class="confidence-banner">
                    <div class="confidence-icon">
                        <i class="fa fa-shirtsinbulk"></i>
                    </div>
                    <div class="confidence-text">
                        <h2>Shop with Confidence</h2>
                        <p>Your safety and satisfaction<br>is our priority.</p>
                    </div>
                    <a href="" class="confidence-button">
                        Learn More <i class="fa fa-arrow-right"></i>
                    </a>
                    <div class="lock-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                </section>
                <!-- SHOP WITH CONFIDENCE ends -->
HTML;

            echo <<<HTML
                    <!--<div class="deal_header"></div>-->
                    <div class="section-heading" style="margin-top:21px">
                        <h2>Supermarket</h2>
                        <a href="">View all <i class="fa fa-arrow-right"></i></a>
                    </div>
                    <!-- All selling on site starts -->
                    <!-- 6 to 12 -->
                    <div class="topselling_div" style="flex-wrap:wrap"><!-- .flex_div starts(.topselling) --> 
HTML;
                        $select_call2_stmt = Index_Segments::$pdo->prepare("SELECT * FROM products WHERE `label` = ? ORDER BY product_id DESC LIMIT ?, ?");
                        $select_call2_stmt->execute(["supermarket",0,6]);
                        $select_call2_data = $select_call2_stmt->fetchAll(PDO::FETCH_OBJ);

                        if (count($select_call2_data)>0) { 
                            $i=0;
                            foreach ($select_call2_data as $sel_c2) {
                                $i++;
                                $product_name = ucfirst($sel_c2->product_name);
                                $short_description = substr($sel_c2->description,0,36);
                                $sel_c2_former_price = number_format($sel_c2->former_price);
                                
                                echo <<<HTML
                                    <div class="deal_div"><!-- .deal_div starts --> 
                                        <img src="/static/images/$sel_c2->image1" class="deal_img" onerror="this.onerror=null; this.src='/static/images/image-placeholder.png';"/>   
                                        <div class="below_deal_img"><!-- .below_deal_img starts -->
                                            <div class="topselling_choice_and_title">
                                                <b style="font-size:14px"> $product_name </b>
                                            </div>
                                            <div style="font-size:12px;margin-bottom:8px">
                                                $short_description<!-- actually: Supermarket Location, not short_description -->
                                            </div>
                                            <div class="deal_price_black">
                                                <b>$sel_c2->price km</b><!-- actually: distance, not price -->
                                            </div>
                                            <div class="deal_add_to_cart" style="background-color:#fff;color:#000">
                                                View Branch
                                            </div>
                                        </div><!-- .below_deal_img ends -->
                                    </div><!-- .deal_div ends -->
HTML;
                            }
                        }
                echo <<<HTML
                    </div><!-- .flex_div(.topselling_div) ends -->
                    <!-- All selling on site ends -->

                    <!-- Loading More Products: -->
                    <!--<div class="topselling_div" style="flex-wrap:wrap" id="load_more_12" data-offset = "12"></div>-->
HTML;

            echo<<<HTML
                <!-- PICK FROM A VARIETY starts -->
                <section class="confidence-banner">
                    <div class="confidence-icon">
                        <i class="fa fa-shirtsinbulk"></i>
                    </div>
                    <div class="confidence-text">
                        <h2>Pick From a Variety</h2>
                        <p>We have limitless amount of products<br>from several outlets.</p>
                    </div>
                    <a href="" class="confidence-button">
                        Learn More <i class="fa fa-arrow-right"></i>
                    </a>
                    <div class="lock-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                </section>
                <!-- PICK FROM A VARIETY ends -->
HTML;

            echo <<<HTML
                <!-- ARTISAN SERVICES start -->
                <section class="section categories-section">
                    <div class="section-heading">
                        <h2>Artisan Services</h2>
                        <a href="">View all <i class="fa fa-arrow-right"></i></a>
                    </div>
                    <div class="categories-grid">
                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-filter"></i>
                            </div>
                            <h3>Plumbers</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon orange">
                                <i class="fa fa-flash"></i>
                            </div>
                            <h3>Electricians</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon blue">
                                <i class="fa fa-legal"></i>
                            </div>
                            <h3>Carpenters</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon blue">
                                <i class="fa fa-gears"></i>
                            </div>
                            <h3>Mechanics</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-wpforms"></i>
                            </div>
                            <h3>Tailors</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-paint-brush"></i>
                            </div>
                            <h3>Painters</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-snowflake-o"></i>
                            </div>
                            <h3>Cleaners</h3>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon blue">
                                <i class="fa fa-cube"></i>
                            </div>
                            <h3>More Services</h3>
                        </a>
                    </div>
                </section>
                <!-- ARTISAN SERVICES end -->
HTML;

            echo<<<HTML
                <!-- HIRE TRUSTED PROFESSIONALS starts -->
                <section class="confidence-banner">
                    <div class="confidence-icon">
                        <i class="fa fa-shirtsinbulk"></i>
                    </div>
                    <div class="confidence-text">
                        <h2>Hire Trusted Professionals</h2>
                        <p>Get your projects done<br>and time saved.</p>
                    </div>
                    <a href="" class="confidence-button">
                        Learn More <i class="fa fa-arrow-right"></i>
                    </a>
                    <div class="lock-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                </section>
                <!-- HIRE TRUSTED PROFESSIONALS ends -->
HTML;

           echo <<<HTML
                <!-- FINANCIAL SERVICES start -->
                <section class="section categories-section">
                    <div class="section-heading">
                        <h2>Financial Services</h2>
                        <a href="">View all <i class="fa fa-arrow-right"></i></a>
                    </div>
                    <div style="display:flex;justify-content:space-around;margin-bottom:12px">
                        <div class="confidence-button" style="font-size:14px">Quick Buy: <i class="fa fa-mobile-phone"></i> Airtime / <i class="fa fa-globe"></i> Data / <i class="fa fa-money"></i> Subscriptions</div>
                    </div>
                    <div class="categories-grid">
                        <a href="" class="category-card">
                            <div class="category-icon-image">
                                <img src="/static/images/icons/mtn.png"/>
                            </div>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon-image">
                                <img src="/static/images/icons/airtel.png"/>
                            </div>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon-image">
                                <img src="/static/images/icons/glo.png"/>
                            </div>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon-image">
                                <img src="/static/images/icons/9mobile.png"/>
                            </div>
                        </a>

                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-flash"></i>
                            </div>
                            <h3>Electricity Bills</h3>
                            <p>AEDC, EKEDC, PHED</p>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon blue">
                                <i class="fa fa-television"></i>
                            </div>
                            <h3>Cable TV</h3>
                            <p>DSTV, GOTV, Startimes</p>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon green">
                                <i class="fa fa-tint"></i>
                            </div>
                            <h3>Water Bills</h3>
                            <p>Edo, Ibadan, Lagos</p>
                        </a>
                        <a href="" class="category-card">
                            <div class="category-icon blue">
                                <i class="fa fa-cube"></i>
                            </div>
                            <h3>More Bills</h3>
                            <p>And More...</p>
                        </a>
                    </div>
                </section>
                <!-- FINANCIAL SERVICES end -->
HTML;

            echo<<<HTML
                <!-- PAY WITH EASE starts -->
                <section class="confidence-banner">
                    <div class="confidence-icon">
                        <i class="fa fa-shirtsinbulk"></i>
                    </div>
                    <div class="confidence-text">
                        <h2>Pay With Ease</h2>
                        <p>Online subscriptions and purchases<br>made super simple.</p>
                    </div>
                    <a href="" class="confidence-button">
                        Learn More <i class="fa fa-arrow-right"></i>
                    </a>
                    <div class="lock-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                </section>
                <!-- PAY WITH EASE ends -->
HTML;

            echo <<<HTML
                <div class="section-heading" style="margin-top:15px">
                    <h2>Logistics <i class="fa fa-motorcycle"></i></h2>
                    <a href="">View all <i class="fa fa-arrow-right"></i></a>
                </div>
                <div style="display:flex;justify-content:space-around;width:100%">
                    <img src="/static/images/track_your_order.png" style="width:96%;height:auto;border-radius:18px"/>
                </div>
                <div style="display:flex;justify-content:space-around;width:100%;margin-top:12px">
                    <input type="text" placeholder="Enter Order Number" style="width:70%;height:42px;font-size:15px;padding:12px 6px;border-radius:6px"/>
                    <button class="confidence-button" style="font-size:15px;Padding:12px 6px;width:26%;border-radius:6px;font-weight:bold;display:flex;justify-content:center">Track Order</button>
                </div>
HTML;

            echo<<<HTML
                <!-- SPEEDY DELIVERY starts -->
                <section class="confidence-banner" style="margin-top:18px">
                    <div class="confidence-icon">
                        <i class="fa fa-shirtsinbulk"></i>
                    </div>
                    <div class="confidence-text">
                        <h2>Speedy Delivery</h2>
                        <p>Your Orders get to you in a few hours<br>or a few days.</p>
                    </div>
                    <a href="" class="confidence-button">
                        Learn More <i class="fa fa-arrow-right"></i>
                    </a>
                    <div class="lock-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                </section>
                <!-- SPEEDY DELIVERY ends -->
HTML;

            echo<<<HTML
                </div><!-- .site_content ends -->
                </div><!-- .site_content_and_menu ends -->
                </div><!--.main_body end-->
HTML;
       }
                                                                
        public static function index_scripts(){
            $category = "no-category";
            if(isset($_GET["title"])) {
                $category = str_replace(" ", "", htmlentities($_GET["title"]));
                $category = str_replace("same-day", "Same Day", htmlentities($_GET["title"]));
            } 
        echo <<<HTML
                                                                
        <!-- Footer - index_scripts -->
        <script>
            //let div_id;
            function load_more_products(skip, callout, category_title="$category"){
                div_id = "load_more_" + skip;
                obj = new XMLHttpRequest;
                obj.onreadystatechange = function(){
                    if(obj.readyState == 4 && obj.status == 200){
                        let currentDiv = document.getElementById(div_id);
                        if (currentDiv){
                            currentDiv.innerHTML = obj.responseText;

                            if(obj.responseText.trim() !== ""){
                                const newDiv = document.createElement("div");
                                newDiv_id = skip + 12;
                                newDiv.id = "load_more_" + newDiv_id;
                                newDiv.className = "topselling_div";
                                newDiv.style.cssText = "flex-wrap:wrap";
                                document.getElementById(div_id).insertAdjacentElement("afterend",newDiv);
                                // Observe the newly created div
                                observer.observe(newDiv);
                            } else {
                                currentDiv.remove();
                            }
                        } 
                    }
                }  
                obj.open("GET","/ajax/ajax_load_more_products.php?s="+skip+"&c="+callout+"&title="+category_title);
                obj.send(null);
            }

            // Create Intersection Observer
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        let skip = parseInt(entry.target.id.replace("load_more_", ""));
                        // Stop observing this div to prevent repeated requests
                        observer.unobserve(entry.target);
                        // Automatically load the next 12 products
                        load_more_products(skip, 12);
                    }
                });
            }, {
                root: null,
                threshold: 0,
                rootMargin: "200px"
            });
            // Observe the initial Load More div
            if (document.getElementById("load_more_12")){
                observer.observe(document.getElementById("load_more_12"));
            }
        </script>

        <script>
            function like_product(prod_id,dt){
                if (dt > 0) {        
                    unliked = "/static/images/icons/unliked.png";               
                    liked = "/static/images/icons/liked.png";               
                    obj = new XMLHttpRequest;
                    obj.onreadystatechange = function(){
                        if(obj.readyState == 4){
                            if (document.getElementById("number_of_likes")){
                                document.getElementById("number_of_likes").innerHTML = obj.responseText;
                            }
                            if (document.getElementById("image_"+prod_id).getAttribute("src") == unliked) {
                                document.getElementById("image_"+prod_id).src = liked;    
                                
                                document.getElementById("added_to_wishlist").style = "display:block"; 
                                document.getElementById("added_to_wishlist").innerHTML = "<div class='added_to_wishlist'><div style='display:flex;justify-content:space-between;align-items:center;font-size:15px'><div><b><i class='fa fa-check-circle' style='color:green'></i> Added to wishlist</b></div> <div style='margin-right:39px'><a href='/wishlist' style='color:#000'>View all <i class='fa fa-angle-right'></i></a></div></div></div> <div class='grey_area' onclick=hide_this('added_to_wishlist') style='width:100%;height:93%;z-index:4'></div>";   
                            } else if (document.getElementById("image_"+prod_id).getAttribute("src") == liked) {
                                document.getElementById("image_"+prod_id).src = unliked; 
                                document.getElementById("added_to_wishlist").style = "display:none";            
                            }
                        }
                    }                                                    
                    obj.open("GET","/ajax/ajax_like_product.php?p_id="+prod_id);
                    obj.send(null);
                    
                } else { //if user is not logged in:
                    obj = new XMLHttpRequest;
                    obj.onreadystatechange = function(){
                        if(obj.readyState == 4){
                            if (document.getElementById("ajax_div")){
                                document.getElementById("ajax_div").innerHTML = obj.responseText;
                            }
                        }
                    }                                                  
                    obj.open("GET","/ajax/ajax_signin_popup.php");
                    obj.send(null);
                }
            }

            function hide_this(vari){
                if (document.getElementById(vari)){
                    document.getElementById(vari).style = "display:none";
                }
            }

            function show_this(vari){
                if (document.getElementById(vari)){
                    document.getElementById(vari).style = "display:block";
                }
            }

            function remove_from_wishlist (prod_id, dt){
                like_product(prod_id, dt);
                hide_this("deal_div_"+prod_id);
                hide_this("remove_"+prod_id);
            }
        </script>

        <script>
            function show_div(vari) {
                if (document.getElementById(vari).style.display == "none") {
                    document.getElementById(vari).style.display = "block";
                } else if (document.getElementById(vari).style.display == "block") {
                    document.getElementById(vari).style.display = "none";
                }
            }
        </script>
        
        <script>
            const collection = document.getElementsByClassName("invalid");
                                                                                                 
            for (let i=0; i < collection.length; i++){
                //collection[i].style = "display:none";
                                                                                                            
                var innerHT = collection[i].innerHTML;
                                                                                            
                var newInnerHT = innerHT + "<span style='float:right;margin:4px 18px'><i class='fa fa-times' onclick='hide_invalid_div()'></i></span>";
                          
                collection[i].innerHTML = newInnerHT;
            }
                                                                                           
            function hide_invalid_div() {
                //const collection = document.getElementsByClassName("invalid");
                i = 0;
                for (i=0; i<collection.length; i++){
                    collection[i].style.display = "none";
                }  
            }
                                                                
            //Implementing multi-line placeholder for textarea html documents
            var textAreas = document.getElementsByTagName('textarea');
                                                                
            Array.prototype.forEach.call(textAreas, function(elem) {
                elem.placeholder = elem.placeholder.replace(/\\n/g, '\\n');
            });
                                                                
            function show_bt_input_div(){
                document.getElementById("bt_input_div").style.display = "block";
            }
                                                                        
            function close_bt_input_div(){
                document.getElementById("bt_input_div").style.display = "none";
            }
                                                                    
            function calculate_total(){
                total_num = document.getElementById("total_number").value;
                amt_for_each = document.getElementById("amount_to_pay_each_person").value;
                total_amount = Number(total_num) * Number(amt_for_each);
                                                                    
                document.getElementById("total_to_transfer_text").innerHTML = "<div style='margin:12px 3px'>Total cost of transaction: <b><i class='fa fa-naira'></i>N "+total_amount.toString()+"</b></div>";
                                                                
                obj = new XMLHttpRequest;
                obj.onreadystatechange = function(){
                    if(obj.readyState == 4){
                        if (document.getElementById("current_balance_text")){
                            document.getElementById("current_balance_text").innerHTML = obj.responseText;
                        }
                    }
                }
                                                                        
                obj.open("GET","/ajax/ajax_cb.php?total_="+total_amount);
                obj.send(null);
                                                                
                //disable button and allow only when total_amount < current balance and amt_for_each > 100
                button_status = document.getElementById("proceed_to_pay_button");
                current_balance_text = document.getElementById("current_balance_text");
                if((Number((current_balance_text.innerHTML).replace("N", "")) >= total_amount) & (amt_for_each >= 10)) {
                    button_status.style="background-color:#333131";
                    button_status.disabled = false;
                } else {
                    button_status.style="background-color:#888";
                    button_status.disabled = true;
                }
                                                                
                //turn current balance text green or red depending on if it's > or < than total_amount
                if(Number((current_balance_text.innerHTML).replace("N", "")) >= total_amount) {
                    current_balance_text.style="color:green";
                } else {
                    current_balance_text.style="color:red";
                }
            }
        </script>

        <script>
            function ajax_index_search(){
                sq = document.getElementById("index_search").value;
                obj = new XMLHttpRequest;
                obj.onreadystatechange = function(){
                    if(obj.readyState == 4){
                        document.getElementById("search_hint").style.display = "block";
                        document.getElementById("search_hint").innerHTML = obj.responseText;
                    }
                }
        
                obj.open("GET","/ajax/ajax_index_search.php?search_query="+sq);
                obj.send(null);
            }
        
            function search_icon(){
                location = "/search.php?query=" + document.getElementById("index_search").value;
            }

            function clear_and_close(s_q) {
                document.getElementById("search_hint").style.display = "none";
                show_div(s_q)
            }
        </script>
HTML;
        }
                                                                
                                                                
        public static function footer($site_name = SITE_NAME_SHORT, $site_url = SITE_URL, $additional_scripts = "", $whatsapp_chat = "on", $shopping_cart = "on", $number_of_products_in_cart = INDEX_NUM_OF_PRODUCTS_IN_CART){ 
                                                                            
            $index_scripts = Index_Segments::index_scripts();

            if($shopping_cart == "on") {
                echo <<<HTML
                    <div id="ajax_div"></div><!-- sign in pop up utilizes this div -->
                    <!--<div id="number_of_likes"></div> ajax utilizes this div for testing -->
                    <div id="added_to_wishlist" style="display:none"></div><!-- the fixed div for: added to wishlist in the bottom -->
HTML;
            }
                                                                
        echo <<<HTML
        <br/><br/><br/><br/>
            <div class="footer"><!-- .footer starts --> 
                <div class="footer_site_name">$site_name</div>

                <div>This is your best online shop. We sell wholesale, retail, and single units to individuals. Enjoy free shipping.</div>

                <div class="footer_fa_links">
                    <a href="" style="color:#000"><i class="fa fa-facebook"></i></a> &nbsp;
                    <a href=""><img src="/static/images/icons/tiktok_logo.png" style="height:24px;width:auto;margin-bottom:-4px"/></a> &nbsp;
                    <a href="" style="color:#000"><i class="fa fa-instagram"></i></a> &nbsp;
                    <a href="" style="color:#000"><i class="fa fa-youtube-play"></i></a> &nbsp;
                </div>

                <div class="footer_heading">Shop</div>
                Terms & Conditions
                Sitemap
                Press   

                <div class="footer_heading">Support</div>
                Documentation
                <b><a href="/contact">Help Center</a></b>
                General FAQs
                
                <div class="footer_heading">Newsletter</div>
                Get 20% off for your first order by joining to our newsletter.
                
                 
                
                <div style="border-top:1px dotted #888;margin-top:15px;padding:15px 0;text-align:center">© 2025 Becklay <a href="/privacy-policy" style="font-weight:bold">Privacy Policy</a> All rights reserved. Designed & developed by Becklays Tech Team</div>
            </div><!-- .footer ends -->                                                          
            $index_scripts
            $additional_scripts

            <!-- .footer_menu starts -->
            <div class="footer_menu">
                <div class="footer_menu_items">
                    <i class="fa fa-clock-o"></i> <span>24/7 Support</span>
                </div>
                <div class="footer_menu_items">
                    <i class="fa fa-spinner"></i> <span>Easy Returns</span>
                </div>
                <div class="footer_menu_items">
                    <i class="fa fa-truck"></i> <span>Nationwide Delivery</span>
                </div>
            </div>
            <!-- .footer_menu ends -->

            <!-- this div is only meant to bring up the footer section of product page so that it's not covered by the fixed 'footer_menu' div-->
            <div style="margin-top:45px"></div>
        </body>
        </html>    
HTML;
    }
}

Index_Segments::inject($pdo);
?>