<?php
// Array of input strings
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

// Function: Count the number of consonants in a given string
function countConsonants($string) {
    // List of vowels (both lowercase and uppercase)
    $vowels = ['a','e','i','o','u','A','E','I','O','U'];

    // Counter for consonants
    $count = 0;

    // Loop through each character in the string
    for ($i = 0; $i < strlen($string); $i++) {
        $ch = $string[$i]; // Get the i-th character

        // Check: if the character is an alphabet AND not a vowel → it's a consonant
        if (ctype_alpha($ch) && !in_array($ch, $vowels)) {
            $count++; // Increase consonant counter
        }
    }

    // Return total number of consonants
    return $count;
}

// Loop through each string in the array
foreach ($strings as $string) {
    // Count consonants
    $consonantCount = countConsonants($string);

    // Convert string to uppercase
    $uppercase = strtoupper($string);

    // Print result
    // Note: if you run this in browser, replace "\n" with "<br>"
    echo "Original String: {$string}, Consonant Count: {$consonantCount}, Uppercase String: {$uppercase}\n";
}
?>
