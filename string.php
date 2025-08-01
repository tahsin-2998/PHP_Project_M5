<?php

//string for reversing the string and counting the number of vowels
$strings = ["Hello", "World", "PHP", "Programming"];

// Condition to count the number of vowels in each string with reversing the string
foreach ($strings as $string) {
    $vowel_count = preg_match_all('/[aeiouAEIOU]/', $string);

    // Example of reversing a string
    array_map(function ($string) {
        return strrev($string);
    }, $strings);

    // Full Output
    echo "Original string: '$string', Vowel count: $vowel_count, Reversed string: " . "'" . strrev($string) . "'" . "\n";
}
