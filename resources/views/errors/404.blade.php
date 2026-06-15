<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>404 - Page Not Found</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #275160;
    --secondary-color: #852341;
    --accent-color: #d4af37;
    --text-color: #333333;
    --light-gray: #f8f9fa;
    --white: #ffffff;
    --glass-background: rgba(255, 255, 255, 0.8);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --font-heading: 'Outfit', sans-serif;
    --font-body: 'Inter', sans-serif;
    --shadow-soft: 0 4px 30px rgba(0, 0, 0, 0.1);
}

body {
    margin: 0;
    font-family: var(--font-body);
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* floating blobs */
.blob {
    position: absolute;
    width: 300px;
    height: 300px;
    background: var(--accent-color);
    opacity: 0.15;
    border-radius: 50%;
    filter: blur(60px);
    animation: float 8s infinite ease-in-out;
}

.blob:nth-child(2) {
    background: #ffffff;
    top: 10%;
    left: 20%;
    animation-delay: 2s;
}

.blob:nth-child(3) {
    background: var(--secondary-color);
    bottom: 10%;
    right: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-40px); }
}

.container {
    position: relative;
    z-index: 2;
    background: var(--glass-background);
    backdrop-filter: blur(12px);
    padding: 50px;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    text-align: center;
    max-width: 500px;
}

h1 {
    font-family: var(--font-heading);
    font-size: 90px;
    margin: 0;
    color: var(--primary-color);
}

h2 {
    font-family: var(--font-heading);
    margin-top: -10px;
    color: var(--secondary-color);
}

p {
    color: var(--text-color);
    margin: 15px 0 30px;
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

<div class="blob"></div>
<div class="blob"></div>
<div class="blob"></div>

<div class="container">
    <h1>404</h1>
    <h2>Oops! Not Found</h2>
    <p>
        Looks like this page took a break<br>
        Let’s get you back to learning.
    </p>

    <a href="/" class="btn btn-primary">Back to Home</a>
    <a href="/courses" class="btn btn-accent">Browse Courses</a>
</div>

</body>
</html>