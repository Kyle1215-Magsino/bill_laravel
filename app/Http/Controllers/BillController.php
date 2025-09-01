<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillController extends Controller
{
    public function compute()
    {
        $customerName = "Kyle Magsino";
        $customertype = "commercial";
        $consumption = 150;   
    
        $rpk = 0;
        $fixedcharge =0;
        $discount = 0;

    if ($customertype == "lifeline"){
        $rpk = 5.00;
        $fixedcharge =0;
        $discount =0.20;
    }elseif($customertype == "regular"){
         $rpk = 9.50;
         $fixedcharge =50;
         $discount =0;
        }elseif($customertype == "commercial"){
         $rpk = 12.00;
         $fixedcharge =200;
         $discount =0.05;
        }


        $basebill = $consumption*$rpk;

        if($customertype == "lifeline"){
            $totabill = $basebill -($basebill*$discount);
        }elseif($customertype == "regular"){
            $totabill = $basebill + $fixedcharge;
        }elseif($customertype == "commercial"){
            $totabill =($basebill + $fixedcharge) - ($basebill*$discount);
        }

        $basebillformat = number_format($basebill);
        $totalbillformat = number_format($totabill);


    return view('bill', compact(
        'customerName',
        'customertype',
        'consumption',
        'basebillformat',
        'totalbillformat'
    ));
    }    
}


