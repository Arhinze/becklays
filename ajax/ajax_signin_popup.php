<?php
    $random_number = mt_rand(0, 3000);
?>

<div class='invalid' id="invalid_sign_in$random_number" style='background-color: #ff9100;color:#fff;top:25%;left:15%;height:fit-content;width:70%;padding:18px;border-radius:12px;display:block'>
    <div style="display:flex;justify-content:space-between">
        <div><b>kindly login to continue</b></div>
        <div onclick="show_div('invalid_sign_in$random_number')"><i class="fa fa-times"></i></div>
    </div>
    <div>    
        <div style="text-align:center;font-size:27px;margin-top:30px;margin-bottom:-16px;font-family:Dancing Script">Welcome to</div>
        <h1 style="font-size:30px;text-align:center">My<span style="color: #d6e2fb">bilo</span></h1>
        <div style="color: #d6e2fb;font-size:15px;text-align:center;margin-top:-19px"><i class="fa fa-key"></i>&nbsp; All data is encrypted</div>
    </div>

    <div class="input" style="border-radius:36px;text-align:center;background-color:#d6e2fb;border:1px solid blue;font-weight:bold;margin-top:30px">
        <a href="/auth/google-login.php" style="color: #2b8eeb;padding:12px 21%"><i class="fa fa-google" id="signinButton"></i>&nbsp; Continue with Google</a>
    </div>

    <div class="input" style="border-radius:36px;text-align:center;background-color:blue;border:1px solid blue;font-weight:bold;color:#fff;margin-top:15px">
        <a href="/login.php" style="color:#fff;padding:12px 21%"> &nbsp; Login/Sign up</a>
    </div>
</div>