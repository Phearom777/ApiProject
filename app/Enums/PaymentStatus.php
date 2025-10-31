<?php

namespace App\Enums;

enum PaymentStatus:int{
    case PENDING = 1;
    case PARTIAL = 2; 
    case PAID = 3;
}