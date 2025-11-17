<?php

 //info
$title = "At the Beginning";
$artist = "Richard Marx & Donna Lewis";
$mood = "Hopeful";

// Numeric variables
$verseCount = 3;      
$repeatChorus = 1;   

//nouns verb
$nouns = ["strangers", "journey", "dreams", "heart", "hope", "road", "river", "world", "storm", "love"];
$verbs = ["starting", "dreaming", "standing", "find", "remind", "keep", "flowing", "turning", "tear"];


// lyrics
$verse1 = [
    "We were " . $nouns[0] . ", starting out on a " . $nouns[1],
    "Never " . $verbs[1] . ", what we'd have to go through",
    "Now here we are, I'm suddenly " . $verbs[2],
    "At the beginning with you",
    "No one told me, I was going to " . $verbs[3] . " you",
    "Unexpected, what you did to my " . $nouns[3],
    "When I lost " . $nouns[4] . ", you were there to " . $verbs[4]
];

$verse2 = [
    "And " . $nouns[5] . " is a road that I wanna " . $verbs[5] . " going",
    $nouns[6] . " is a river, I wanna " . $verbs[6],
    $nouns[5] . " is a road, now and forever, wonderful " . $nouns[1]
];

$verse3 = [
    "Knew there was somebody, somewhere",
    "A new " . $nouns[9] . " in the dark",
    "Now I know my " . $nouns[2] . " will live on",
    "I've been waiting so long",
    "Nothing's gonna " . $verbs[8] . " us apart"
];

// Chorus lyrics
$chorus = [
    "And " . $nouns[5] . " is a road that I wanna " . $verbs[5] . " going",
    $nouns[6] . " is a river, I wanna " . $verbs[6],
    $nouns[5] . " is a road, now and forever, wonderful " . $nouns[1],
    "I'll be there when the " . $nouns[7] . " stops " . $verbs[7],
    "I'll be there when the " . $nouns[8] . " is through",
    "In the end I wanna be " . $verbs[2],
    "At the beginning with you"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title . " by : " . $artist; ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #DC9B97;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #FDECEF;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #800000;
            text-align: center;
        }
        p {
            font-size: 1.2rem;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        .verse, .chorus {
            margin-bottom: 30px;
        }
        .verse h3, .chorus h3 {
            font-size: 1.5rem;
            color: #4E7665;
            font-style: bold;
            text-align: center;
        }
        .verse p, .chorus p {
            font-weight: normal;
            text-align: center;
            font-style: bold;
            color: black;
        }
        .chorus p {
            font-weight: normal;
            color: black;
            text-align: center;
        }
        .verse p + p {
            margin-top: 15px;
        }
        .mood {
        text-align: center;   
        font-style: bold;   
        font-size: 1.2rem;
        margin-bottom: 30px;
        color: #800000;       
}

    </style>
</head>
<body>
    <div class="container">
    <h1><?php echo $title; ?></h1>
    <h2>by <?php echo $artist; ?></h2>
    <p class="mood"><strong>Mood:</strong> <?php echo $mood; ?></p>

    <!-- Verses -->
    <?php
    $verses = [$verse1, $verse2, $verse3];
    $verseIndex = 1;
    foreach ($verses as $verse) {
        echo "<div class='verse'><h3>Verse $verseIndex</h3>";
        foreach ($verse as $line) {
            echo "<p>$line</p>";
        }
        echo "</div>";
        $verseIndex++;
    }
    ?>

    <!-- Chorus -->
    <div class="chorus">
        <h3>Chorus</h3>
        <?php
        foreach ($chorus as $line) {
            echo "<p>$line</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
