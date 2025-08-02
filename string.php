<?php

//string for reversing the string and counting the number of vowels
$strings = ["Hello", "World", "PHP", "Programming"];

// Condition to count the number of vowels in each string with reversing the string
foreach ($strings as $string) {
    $vowel_count = preg_match_all('/[aeiouAEIOU]/', $string);

    // Example of reversing a string
    function ($string) {
        return strrev($string);
    };

    // Full Output
    echo "Original String: $string, Vowel Count: $vowel_count, Reversed String: " . strrev($string) . "\n";
}
