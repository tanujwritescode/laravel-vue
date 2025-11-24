<?php

# 1.
$a = [1, 2, 3, 5, 6, 10, 11, 12, 9, 15];

# 2.
$f = [];


$filtered_array =  array_filter($a, function($item){
    return $item < 10;
});
# 3.
// ...
print_r($a);
print_r($filtered_array);