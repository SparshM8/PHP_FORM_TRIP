<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Complete Demo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
        }
        .container, .section {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            box-shadow: 2px 2px 12px #aaa;
        }
        .section {
            border-color: #ddd;
            box-shadow: 1px 1px 8px #bbb;
        }
        h1, h2, h3 {
            margin-bottom: 10px;
        }
        p, li {
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <!-- =======================
         PHP Operators Section
    ======================== -->
    <div class="container">
        <h1>PHP Operators Demo</h1>
        <p>This page demonstrates various PHP operators.</p>
        <br>

        <?php
            echo "<u>Are you invited to the PHP workshop?</u>";

            $age = 20; // test with other values like 15, 25, 30 etc.

            if ($age >= 18) {
                echo "<p>You are eligible to attend the PHP workshop.</p>";
            } else {
                echo "<p>Sorry, you must be at least 18 years old to attend.</p>";
            }

            echo "<br>";
        ?>
    </div>

    <!-- =======================
         Arrays in PHP
    ======================== -->
    <div class="section">
        <h2>Arrays in PHP</h2>
        <br>

        <?php
            // Indexed Array
            echo "<h3>Indexed Array:</h3>";
            $fruits = array("Apple", "Banana", "Cherry");

            echo "<ul>";
            foreach ($fruits as $fruit) {
                echo "<li>$fruit</li>";
            }
            echo "</ul><br>";

            // Associative Array
            echo "<h3>Associative Array:</h3>";
            $ages = array("Alice" => 25, "Bob" => 30, "Charlie" => 35);

            echo "<ul>";
            foreach ($ages as $name => $age) {
                echo "<li>$name is $age years old.</li>";
            }
            echo "</ul><br>";

            // Multidimensional Array
            echo "<h3>Multidimensional Array:</h3>";
            $contacts = array(
                array("name" => "David", "phone" => "123-456-7890"),
                array("name" => "Eva", "phone" => "987-654-3210")
            );

            echo "<ul>";
            foreach ($contacts as $contact) {
                echo "<li>" . $contact['name'] . " - " . $contact['phone'] . "</li>";
            }
            echo "</ul><br>";

            // Array Count
            $numbers = array(1, 2, 3, 4, 5);
            $count = count($numbers);

            echo "<h3>Array Operations:</h3>";
            echo "<p>There are $count numbers in the array.</p>";
        ?>
    </div>

    <!-- =======================
         Loops in PHP
    ======================== -->
    <div class="section">
        <h2>Loops in PHP</h2>

        <?php
            // For Loop
            echo "<h3>For Loop:</h3>";
            for ($i = 1; $i <= 5; $i++) {
                echo "<p>Iteration: $i</p>";
            }
            echo "<br>";

            // While Loop
            echo "<h3>While Loop:</h3>";
            $j = 1;
            while ($j <= 5) {
                echo "<p>Count: $j</p>";
                $j++;
            }
            echo "<br>";

            // Do-While Loop
            echo "<h3>Do-While Loop:</h3>";
            $k = 1;
            do {
                echo "<p>Number: $k</p>";
                $k++;
            } while ($k <= 5);
            echo "<br>";

            // Foreach Loop
            echo "<h3>Foreach Loop:</h3>";
            $colors = array("Red", "Green", "Blue");

            foreach ($colors as $color) {
                echo "<p>Color: $color</p>";
            }
            echo "<br>";
        ?>
    </div>

    <!-- =======================
         Functions in PHP
    ======================== -->
    <div class="section">
        <h2>Functions in PHP</h2>

        <?php
            function print_number($num) {
                echo "<p>The number is: $num</p>";
            }

            print_number(10);
        ?>
    </div>

    <!-- =======================
         String Functions in PHP
    ======================== -->
    <div class="section">
        <h2>String Functions in PHP</h2>

        <?php
            $sampleString = " Hello, PHP World! ";

            echo "<p>Length of string: " . strlen($sampleString) . "</p>";
            echo "<p>Uppercase: " . strtoupper($sampleString) . "</p>";
            echo "<p>Lowercase: " . strtolower($sampleString) . "</p>";
            echo "<p>Trimmed string: '" . trim($sampleString) . "'</p>";
            echo "<p>Replaced string: " . str_replace("PHP", "JavaScript", $sampleString) . "</p>";
            echo "<p>Position of 'World': " . strpos($sampleString, "World") . "</p>";
            echo "<p>Reversed string: " . strrev($sampleString) . "</p>";
        ?>
    </div>

</body>
</html>
