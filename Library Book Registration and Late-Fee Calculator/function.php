<?php


function calculateLateFee($dayslate,$dailylatefee){
    $totallatefee = $dayslate * $dailylatefee;
    return $totallatefee;
}

function calculateReplacementCost($BookPrice){
    $ReplacementCost = $BookPrice * 1.20 ; 
    return $ReplacementCost;
}

function calculateDiscount($BookPrice){
    if($BookPrice >= 1000){
        $FinalBookPrice = $BookPrice - 0.10;
        return $FinalBookPrice;

    }
    else if($BookPrice >= 500){
        $FinalBookPrice = $BookPrice - 0.05;
        return $FinalBookPrice;
    }
    else if($BookPrice <500){
        return $BookPrice;
    }
}

function checkBookValue($BookPrice){
   if($BookPrice >= 1000){
    return "High value";
    }
    else if($BookPrice >= 500){
        return "Medium Value";
    }
    else if($BookPrice <500){
        return "Standard Value";
    }
}

?>