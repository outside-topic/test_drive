<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>403 - Access Denied</title>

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
    background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* floating locked particles */
.blob {
    position: absolute;
    width: 280px;
    height: 280px;
    background: var(--accent-color);
    opacity: 0.12;
    border-radius: 50%;
    filter: blur(70px);
    animation: float 7s infinite ease-in-out;
}

.blob:nth-child(2) {
    background: #ffffff;
    top: 15%;
    left: 25%;
    animation-delay: 2s;
}

.blob:nth-child(3) {
    background: var(--primary-color);
    bottom: 10%;
    right: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-35px); }
}

.container {
    position: relative;
    z-index: 2;
    background: var(--glass-background);
    backdrop-filter: blur(14px);
    padding: 55px;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    text-align: center;
    max-width: 520px;
}

.lock-icon {
    font-size: 60px;
    margin-bottom: 10px;
}

h1 {
    font-family: var(--font-heading);
    font-size: 85px;
    margin: 0;
    color: var(--secondary-color);
}

h2 {
    font-family: var(--font-heading);
    margin-top: -10px;
    color: var(--primary-color);
}

p {
    color: var(--text-color);
    margin: 15px 0 30px;
    line-height: 1.6;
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

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: rgba(133, 35, 65, 0.1);
    color: var(--secondary-color);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="blob"></div>
<div class="blob"></div>
<div class="blob"></div>

<div class="container">

    <div class="lock-icon">🔒</div>

    <div class="badge">403 ACCESS RESTRICTED</div>

    <h1>403</h1>
    <h2>Permission Required</h2>

    <p>
        This lesson is locked 🔐<br>
        You don’t have access to this content yet.<br>
        Upgrade your access or contact support to continue learning.
    </p>

    <a href="/" class="btn btn-primary">Go Home</a>
    <a href="/courses" class="btn btn-accent">Explore Courses</a>

</div>

</body>
</html>