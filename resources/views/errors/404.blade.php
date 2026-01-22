<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - Page Not Found</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #232526, #414345);
      color: #f1f1f1;
      text-align: center;
    }
    h1 {
      font-size: 10rem;
      margin: 0;
      color: #ff6b6b;
      animation: float 2s infinite ease-in-out;
    }
    h2 {
      font-size: 2rem;
      margin: 15px 0;
    }
    p {
      font-size: 1.2rem;
      margin-bottom: 25px;
      opacity: 0.8;
    }
    button {
      background: #ff6b6b;
      border: none;
      padding: 12px 30px;
      border-radius: 30px;
      font-size: 1rem;
      color: #fff;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #ff8787;
      transform: scale(1.05);
    }
    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
      100% { transform: translateY(0px); }
    }
  </style>
</head>
<body>
  <h1>404</h1>
  <h2>Page Not Found</h2>
  <p>The page you’re looking for doesn’t exist or has been moved.</p>
  <button onclick="history.back()">⬅ Go Back</button>
</body>
</html>
