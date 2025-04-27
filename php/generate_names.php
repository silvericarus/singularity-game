<?php
function generate_name()
{
    $adjectives = [
        "quick",
        "lazy",
        "happy",
        "sad",
        "angry",
        "excited",
        "bored",
        "curious",
        "confused",
        "surprised",
        "calm",
        "energetic",
        "thoughtful",
        "playful"
    ];
    $sustantives = [
        "fox",
        "dog",
        "cat",
        "bird",
        "fish",
        "turtle",
        "rabbit",
        "hamster",
        "lizard",
        "frog",
        "snake",
        "horse",
        "cow",
        "sheep",
        "goat",
        "chicken",
        "duck",
        "turkey",
        "pig",
        "elephant",
        "giraffe",
        "lion",
        "tiger",
    ];
    $verbs = [
        "jump",
        "run",
        "swim",
        "fly",
        "crawl",
        "climb",
        "dance",
        "sing",
        "play",
        "eat",
        "drink",
        "sleep",
        "laugh",
        "cry",
        "think",
        "read",
        "write",
        "draw",
        "paint",
        "build",
    ];

    $word1 = $verbs[array_rand($verbs)];
    $word2 = $adjectives[array_rand($adjectives)];
    $word3 = $sustantives[array_rand($sustantives)];
    $word4 = rand(1,999);

    return "{$word1}-{$word2}-{$word3}-{$word4}";
}