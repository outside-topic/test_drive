<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>500 - Server Error</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #275160;
    --secondary-color: #852341;
    --accent-color: #d4af37;
    --text-color: #333333;
    --light-gray: #f8f9fa;
    --white: #ffffff;
    --glass-background: rgba(255, 255, 255, 0.82);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --font-heading: 'Outfit', sans-serif;
    --font-body: 'Inter', sans-serif;
    --shadow-soft: 0 4px 30px rgba(0, 0, 0, 0.1);
}

body {
    margin: 0;
    font-family: var(--font-body);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: linear-gradient(135deg, var(--primary-color), #111827);
}

/* glitch background energy */
.glow {
    position: absolute;
    width: 350px;
    height: 350px;
    background: var(--accent-color);
    opacity: 0.12;
    border-radius: 50%;
    filter: blur(80px);
    animation: float 6s infinite ease-in-out;
}

.glow:nth-child(2) {
    background: var(--secondary-color);
    top: 15%;
    left: 20%;
    animation-delay: 2s;
}

.glow:nth-child(3) {
    background: #ffffff;
    bottom: 10%;
    right: 15%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-40px); }
}

/* glitch text effect */
h1 {
    font-family: var(--font-heading);
    font-size: 95px;
    margin: 0;
    color: var(--accent-color);
    position: relative;
    animation: glitch 1.5s infinite;
}

@keyframes glitch {
    0% { transform: translate(0); }
    20% { transform: translate(-2px, 2px); }
    40% { transform: translate(2px, -2px); }
    60% { transform: translate(-1px, 1px); }
    80% { transform: translate(1px, -1px); }
    100% { transform: translate(0); }
}

.container {
    position: relative;
    z-index: 2;
    background: var(--glass-background);
    backdrop-filter: blur(16px);
    padding: 55px;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    text-align: center;
    max-width: 520px;
}

h2 {
    font-family: var(--font-heading);
    color: var(--primary-color);
    margin-top: -10px;
}

p {
    color: var(--text-color);
    margin: 15px 0 30px;
    line-height: 1.6;
}

.badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    background: rgba(37, 81, 96, 0.1);
    color: var(--primary-color);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.btn {
    display: inline-block;
    padding: 12px 25px;
    margin: 5px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: #1f3f4c;
}

.btn-accent {
    background: var(--accent-color);
    color: #000;
}

.btn-accent:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<div class="glow"></div>
<div class="glow"></div>
<div class="glow"></div>

<div class="container">

    <div class="badge">500 SERVER ERROR</div>

    <h1>500</h1>
    <h2>Something Broke on Our Side</h2>

    <p>
        Our server just tripped over its own code 💥<br>
        We’re already fixing it. Try again in a moment.
    </p>

    <a href="/" class="btn btn-primary">Back To Home</a>
    <a href="/contact" class="btn btn-accent">Contact Support</a>

</div>

</body>
</html>