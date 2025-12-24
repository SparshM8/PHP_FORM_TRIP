<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Basics Demo</title>
</head>

<body>
    <div class="container">
        <h1>Welcome to the Homepage</h1>
        <p>This is a sample PHP page.</p>

        <?php
            // Display current date
            echo "<p>Today's date is " . date("Y-m-d") . ".</p>";
        ?>
    </div>

    <p>
        <?php
            echo "This is my first time learning PHP";
        ?>
    </p>

    <!-- Comments in PHP -->
    <br>
    <!-- Single-line comment: // -->
    <!-- Multi-line comment:
        /*
            This is a multi-line comment
        */
    -->
    <br>

    <?php
        // ------------------------------
        // VARIABLES IN PHP
        // ------------------------------

        $name = "John Doe";
        $age = 30;

        echo "<p>Name: $name</p>";
        echo "<p>Age: $age</p>";
        echo "<hr>";
    ?>

    <?php
        echo "<br>";
        echo "<hr>";
    ?>

    <?php
        // ------------------------------
        // OPERATORS IN PHP
        // ------------------------------

        $a = 10;
        $b = 5;

        // Arithmetic
        $sum = $a + $b;
        echo "<p>Sum: $sum</p>";

        // Comparison
        if ($a > $b) {
            echo "<p>$a is greater than $b</p>";
        }

        // Logical
        if ($a > 5 && $b < 10) {
            echo "<p>Both conditions are true.</p>";
        }

        // Increment / Decrement
        $a++;
        $a--;
        ++$a;
        --$a;
        echo "<p>Final value of a: $a</p>";

        // Assignment
        $c = 20;
        $c += 10;
        echo "<p>Value of c: $c</p>";

        $c -= 5;
        echo "<p>Value of c after subtraction: $c</p>";

        echo "<hr>";
    ?>

    <?php
        // ------------------------------
        // DATA TYPES IN PHP
        // ------------------------------

        $stringVar = "Hello, World!";
        $intVar = 42;
        $floatVar = 3.14;
        $boolVar = true;
        $arrayVar = array("Apple", "Banana", "Cherry");
        $nullVar = null;
        $objectVar = (object) ['property' => 'value'];

        echo "<p>String: $stringVar</p>";
        echo "<p>Integer: $intVar</p>";
        echo "<p>Float: $floatVar</p>";
        echo "<p>Boolean: " . ($boolVar ? "true" : "false") . "</p>";
        echo "<p>Array: " . implode(", ", $arrayVar) . "</p>";
        echo "<p>Null Variable: " . var_export($nullVar, true) . "</p>";
        echo "<p>Object Property: " . $objectVar->property . "</p>";

        echo "<hr>";
    ?>

    <?php
        // ------------------------------
        // CONSTANTS IN PHP
        // ------------------------------

        define("PI", 3.14);
        echo "<p>The value of PI is: " . PI . "</p>";

        echo "<hr>";
    ?>
</body>
</html>
