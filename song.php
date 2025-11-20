<?php
// Gamboa, Rodel Vincent B.
// CYB-201 - 6DWEB
//November 20, 2025

// STRING VARIABLES
$title  = "Residuals"; // Title of the Song
$artist = "Chris Brown"; // Song Artist
$mood   = "jaded";

// NUMERIC VARIABLES
$verseCount   = 3; // Number of verses in the song
$repeatChorus = 2; // Number of times the chorus repeats

// SAFE NUMERIC OPERATIONS
$totalSections = $verseCount + $repeatChorus; // Total number of sections in the song (verses + choruses)
$halfSections = $totalSections / 2; // Half the total sections for visual use or logic

// TYPE JUGGLING 
$typeJuggle1 = (int)"5" + 10;  // String '5' converted to int and added to 10
$typeJuggle2 = (int)"3" * 2;   // String '3' converted to int and multiplied by 2

// NOUNS, VERBS, and ADJECTIVES FROM SONG LYRICS
$nouns = ["heart", "night", "love", "rain", "city"];
$verbs = ["run", "dance", "sing", "fall", "cry"];
$adjectives = ["happy", "complicated", "jaded", "blind"];

// SONG SECTIONS (verses, chorus)
$verse1 = [ // firstverse
    "Don't know when my nights became so complicated",
    "Can't recall my mornin's ever bein' this faded",
    "Maybe this is karma, definition of jaded, oh",
    "This stays on my mind, this stays on my mind"
];

$verse2 = [ // secondverse
    "Tryna put a muzzle on my crazy feelin's",
    "One minute I'm cool and then the next, I'm trippin', no",
    "With somebody new, I swear she don't deserve this",
    "Wasted on my mind, she's still on my mind"
];

$verse3 = [ // thirdverse
    "Made it clear you didn't wanna see the sequel",
    "I was lyin' when I said the feeling's mutual, oh",
    "It took some time to realize all the different people",
    "And love is blind, I see love is blind"
];

$chorus = [ //choruss
    "Please tell me who",
    "Who's gettin' all my love?",
    "Who's gettin' all my love?",
    "Tell me who",
    "Who's gettin' all my time?",
    "All of that used to be mine, oh",
    "Who did you teach what I taught ya?",
    "Better not give him my nickname",
    "I don't like thinkin' about it",
    "I swear that it's wearin' me down, oh",
    "But tell me who",
    "Who's gettin' all of my?",
    "Who's gettin' all of my residuals?",
    "Who's gettin' all of my?",
    "Who's gettin' all of my residuals?",
    "(Who)",
    "Who's gettin' all of my?",
    "Who's gettin' all of my residuals?"
];

// Combining sections for easy display
$songSections = [$verse1, $verse2, $chorus, $verse3, $chorus];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title . " Residuals by Chris Brown " . $artist; ?></title>
  <style>
    body {
      background: url('https://s1.ticketm.net/dam/a/c02/93faea5e-ee33-411f-a8e6-6df0bb884c02_RETINA_PORTRAIT_3_2.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .player-container {
      background: rgba(24, 24, 24, 0.8);
      width: 500px;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.7);
      color: #fff;
      font-family: Arial, sans-serif;
    }

    .cover {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .song-info {
      text-align: center;
      margin-bottom: 15px;
    }

    .song-title {
      font-size: 28px;
      font-weight: bold;
    }

    .artist {
      font-size: 20px;
      color: #1DB954;
    }

    .mood {
      font-size: 14px;
      color: #bbb;
    }

    .lyrics {
      background: #121212;
      padding: 15px;
      border-radius: 10px;
      max-height: 300px;
      overflow-y: auto;
      line-height: 1.6;
      margin-top: 20px;
    }

    .lyrics strong {
      color: #1DB954;
      display: block;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="player-container">

  <div class="song-info">
    <p class="song-title"><?php echo $title; ?></p>
    <p class="artist"><?php echo $artist; ?></p>
    <p class="mood">Mood: <em><?php echo $mood; ?></em></p>
  </div>

 
  <img src="https://s1.ticketm.net/dam/a/c02/93faea5e-ee33-411f-a8e6-6df0bb884c02_RETINA_PORTRAIT_3_2.jpg" alt="Cover Art" class="cover">


  <div class="lyrics">
    <?php 
      foreach ($songSections as $i => $section) {
        echo "<strong>Section " . ($i + 1) . "</strong><br>";
        foreach ($section as $line) {
          echo $line . "<br>";
        }
        echo "<br>";
      }
    ?>
  </div>

</div>

</body>
</html>
