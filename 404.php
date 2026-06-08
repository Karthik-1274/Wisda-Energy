<?php http_response_code(404);
include('includes/header.php');?>
<!--<!DOCTYPE html>-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found</title>
    <style>
        :root {
            --primary-green: #8CC63F; /* The bright green from your button */
            --dark-blue: #1A565E;    /* The deep teal/blue from your button circle */
            --white: #ffffff;
            --text-gray: #555555;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fcfcfc;
        }

        .ul-404-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
            padding: 20px;
        }

        .ul-404-container {
            max-width: 600px;
        }

        .ul-404-img img {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
        }

        .ul-section-title {
            font-size: 2.5rem;
            color: var(--dark-blue);
            margin-bottom: 15px;
        }

        p {
            font-size: 1.1rem;
            color: var(--text-gray);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        #count {
            color: var(--primary-green);
            font-weight: bold;
        }

        /* The Button styled with your Green/Blue combo */
        .ul-btn {
            display: inline-flex;
            align-items: center;
            background-color: var(--primary-green);
            color: var(--white);
            text-decoration: none;
            padding: 12px 12px 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 18px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .ul-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .ul-btn .icon-circle {
            background-color: var(--dark-blue);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 20px;
        }

        .ul-btn svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: white;
            stroke-width: 2.5;
        }
    </style>
</head>
<body>

<main class="ul-404-wrapper">
    <div class="ul-404-container">
        <div class="ul-404-img">
            <img src="assets/404-img.avif" alt="404 Error">
        </div>

        <h2 class="ul-section-title">Oops! Something went wrong</h2>

        <p>
            Sorry, the page you are looking for is not available.<br>
            Redirecting to homepage in <strong><span id="count">5</span></strong> seconds...
        </p>

        <a href="/" class="ul-btn">
            Back to Home
            <div class="icon-circle">
                <svg viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </a>
    </div>
</main>

<script>
    let time = 5;
    const countEl = document.getElementById("count");

    const timer = setInterval(() => {
        time--;
        countEl.innerText = time;

        if (time <= 0) {
            clearInterval(timer);
            window.location.href = "/";
        }
    }, 1000);
</script>

</body>
</html>
