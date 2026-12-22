<?php /*(Given an array arr[] of n integers and a target value, check if there exists a pair whose sum equals the target.

	ex: array = (1,2,3,4,5,6), target number = 5

		Expected output = array(2,3),array(1,4)
 
*/
$arr = [1, 2, 3, 4, 5, 6];
$target = 5;
$out = [];

for ($i = 0; $i < count($arr); $i++) {
    for ($j = $i + 1; $j < count($arr); $j++) {
        $sum = $arr[$i] + $arr[$j];

        if ($sum === $target) {
            $out[] = [$arr[$i], $arr[$j]];
        }
    }
}

print_r($out);

/*Count Occurrences of Each Element in an Array

Ex : Input: $arr = [10, 15, 20, 15, 20, 12, 10];

     Output: Array

(

    [10] => 2

    [15] => 2

    [20] => 2

    [12] => 1

)*/

$arr = [10, 15, 20, 15, 20, 12, 10];
$out = [];

for ($i = 0; $i < count($arr); $i++) {
    $count = 0;
    for ($j = 0; $j < count($arr); $j++) {
        if ($arr[$i] === $arr[$j]) {
            $count++;
        }
    }
    $out[$arr[$i]] = $count;
}
print_r($out);