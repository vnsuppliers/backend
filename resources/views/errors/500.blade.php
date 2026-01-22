<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>500 - Something Went Wrong</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1d2b64, #f8cdda);
      color: #fff;
      overflow: hidden;
    }

    h1 {
      font-size: 10rem;
      margin: 0;
      animation: glow 2s infinite alternate;
    }

    h2 {
      font-size: 2rem;
      margin: 10px 0;
      font-weight: 400;
      animation: fadeIn 1.5s ease-in-out;
    }

    p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.85;
    }

    button {
      background: none;
      border: 2px solid #fff;
      padding: 12px 30px;
      border-radius: 30px;
      font-size: 1rem;
      color: #fff;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background: #fff;
      color: #1d2b64;
      transform: scale(1.05);
    }

    @keyframes glow {
      from { text-shadow: 0 0 10px #fff, 0 0 20px #ff6b6b, 0 0 40px #845ef7; }
      to   { text-shadow: 0 0 20px #fff, 0 0 30px #ff8787, 0 0 60px #9775fa; }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <h1>500</h1>
  <h2>Something Went Wrong</h2>
  <p>Our server ran into a problem. Please try again later.</p>
  <button onclick="history.back()">⬅ Go Back</button>
</body>
</html>
