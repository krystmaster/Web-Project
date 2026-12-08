<?php
$coupons = ["LETO20","STUDENT15","VIP50"];
$enteredCoupon = ["STUDENT15"];

foreach ($coupons as $coupon) {
    if (in_array($coupon, $enteredCoupon)) {
        echo "neplatný kupon ";
        echo $coupon;
    } else {
        echo "Platný kupon ";
        echo $coupon;

    }
    echo "<br>";
}
