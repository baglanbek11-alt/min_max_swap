<?php

$array = [1, 0, 6, 9, 4, 5, 2, 3, 8, 7];
$originalArray = $array;

$min = $array[0];
$max = $array[0];
$min_index = 0;
$max_index = 0;

foreach ($array as $key => $value) {
    if ($min > $value) {
        $min = $value;
        $min_index = $key;
    }

    if ($max < $value) {
        $max = $value;
        $max_index = $key;
    }
}

echo "Исходный массив:\n";
print_r($originalArray);

echo "\nМинимальный элемент: $min\n";
echo "Индекс минимума: $min_index\n";

echo "\nМаксимальный элемент: $max\n";
echo "Индекс максимума: $max_index\n";

$temp = $array[$min_index];
$array[$min_index] = $array[$max_index];
$array[$max_index] = $temp;

echo "\nМассив после обмена:\n";
print_r($array);

?>
