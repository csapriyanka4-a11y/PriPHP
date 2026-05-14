<?php

echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program of Spinner</title>
    <style>
        /* Spinner Container */
        .spinner {
            border: 4px solid rgb(41, 177, 7); /* cyan */
            border-top: 4px solid #008fa9; /* lemonyellow */
            border-radius: 50%;
            width: 200px;
            height: 150px;
            animation: circular 6s linear infinite;  /* Spinner animation */
            margin: 40px auto;
        }

        /* Spinner Animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Center the spinner on the page */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200vh;
            margin: 0;
            background-color: #f7f7f7;
        }
    </style>
</head>
<body>
    <div class="spinner"></div>
    <div class="spinner"></div>
    <div class="spinner"></div>
    
</body>
</html>
';
?>