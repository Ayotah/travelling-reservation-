<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✨ Game Portal - Login / Sign Up (Mailto Demo - INSECURE) ✨</title>
    <!-- Optional: Add a catchy Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* Catchy Gradient Background */
            background: linear-gradient(135deg, #ff7e5f, #feb47b, #86a8e7, #7f7fd5);
            background-size: 400% 400%; /* Needed for animation */
            animation: gradientBG 15s ease infinite; /* Animate the background */

            font-family: 'Quicksand', sans-serif; /* Nice readable font */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            padding: 20px; /* Add some padding for smaller screens */
        }

        /* Keyframes for background animation */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }


        .container {
            background-color: rgba(255, 255, 255, 0.95); /* Slightly transparent white */
            padding: 30px 40px; /* Adjust padding slightly */
            border-radius: 20px; /* More rounded corners */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); /* Softer, larger shadow */
            width: 90%;
            max-width: 450px;
            text-align: center;
            overflow: hidden; /* Ensures content stays within rounded corners */
            transition: height 0.3s ease-in-out; /* Smooth transition if height changes */
        }

        .form-container {
            width: 60%;
            background-color: white;
            padding: 24px;
            border-radius: 15px; 
            transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
        }

        /* Class to hide the form */
        .form-container.hidden {
             /* Use display none for switching */
            
        }


        h2 {
            /* Using the 'pixel' font for headings */
            font-family: 'Press Start 2P', cursive;
            font-size: 1.6em; /* Adjust size slightly for responsiveness */
            margin-bottom: 30px;
            color: #4a4a8a; /* Darker purple color */
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left; /* Align labels left */
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.9em; /* Slightly smaller label */
        }

        .input-group input[type="text"],
        .input-group input[type="email"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd; /* Slightly thicker border */
            border-radius: 10px; /* Rounded input fields */
            font-size: 1em;
            font-family: 'Quicksand', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #86a8e7; /* Highlight color matching gradient */
            box-shadow: 0 0 8px rgba(134, 168, 231, 0.5); /* Soft glow on focus */
        }

        /* Style placeholder text */
        ::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
          color: #aaa;
          opacity: 1; /* Firefox */
        }
        :-ms-input-placeholder { /* Internet Explorer 10-11 */
          color: #aaa;
        }
        ::-ms-input-placeholder { /* Microsoft Edge */
          color: #aaa;
        }

        .btn {
            width: 100%;
            padding: 14px 15px;
            background: linear-gradient(45deg, #6a11cb 0%, #2575fc 100%); /* Button gradient */
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 700;
            font-family: 'Quicksand', sans-serif;
            cursor: pointer;
            margin-top: 15px;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            transform: translateY(-3px); /* Slight lift on hover */
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .btn:active {
            transform: translateY(-1px); /* Press down effect */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .switch-form {
            margin-top: 25px;
            font-size: 0.9em;
            color: #666;
        }

        .switch-form a {
            color: #2575fc; /* Link color matching button/gradient */
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .switch-form a:hover {
            color: #6a11cb; /* Darker color on hover */
            text-decoration: underline;
        }

        /* Style emojis consistently */
        .emoji {
            display: inline-block; /* Allows transform */
            margin-left: 5px;
            font-size: 1.1em; /* Slightly larger emoji */
            vertical-align: middle; /* Align better with text */
            transition: transform 0.3s ease;
        }

        h2 .emoji {
            font-size: 1em; /* Adjust emoji size in heading if needed */
        }

        a:hover .emoji,
        button:hover .emoji {
            transform: rotate(15deg) scale(1.2); /* Fun rotate/scale effect on hover */
        }

         /* Responsive Adjustments */
        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
             h2 {
                font-size: 1.4em;
            }
            .btn {
                font-size: 1em;
                padding: 12px 10px;
            }
             .input-group label {
                font-size: 0.85em;
            }
            .switch-form {
                font-size: 0.85em;
            }
        }
    </style>

</head>
<body>

