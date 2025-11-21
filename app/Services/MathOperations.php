<?php 

    namespace App\Services;

use Illuminate\Support\Facades\Request;

    trait MathFunctions {
        function sum($a, $b) {
            return $a + $b;
        }
    }
    class MathOperations {
        public function __construct(Request $req)
        {
            
        }
        use MathFunctions;
    }
