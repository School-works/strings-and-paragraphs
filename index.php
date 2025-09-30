<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $str = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis blandit, nulla eu imperdiet scelerisque, 
    sapien neque dictum diam, 
    et sagittis tellus est condimentum libero. 
    Nam eu neque at nunc dictum faucibus non sit amet lacus. Maecenas sagittis tempor odio, 
    eget mattis nisi convallis non. Nam nisi justo, mollis porttitor erat sed, porta gravida ex. 
    Nullam in volutpat lectus. In euismod tellus eu odio cursus ultricies. 
    Donec ut ipsum in mauris mattis maximus a et nunc. 
    Morbi volutpat eleifend eros, id iaculis lectus interdum ac. Integer non aliquet erat.";

    $fontSizeGreen = rand(16, 40);
    echo "<p style='color: green; font-size: {$fontSizeGreen}px;'>$str</p>";

    $fontSizeBlue = rand(16, 40);
    echo "<p style='color: blue; font-size: {$fontSizeBlue}px;'>" . strtoupper($str) . "</p>";

    $charCount = strlen($str);
    echo "<h1 style='color: red;'>Numero di caratteri: $charCount</h1>";

    $wordCount = str_word_count($str);
    echo "<h2 style='color: yellow;'>Numero di parole: $wordCount</h2>";
    ?>
</body>
</html>