<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation Successful</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #e9f7ef;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      perspective: 1000px;
    }

    .card {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      text-align: center;
      transform: scale(0.5);
      opacity: 0;
      animation: popBounce 1.2s ease-out forwards;
    }

    .card h1 {
      color: #28a745;
      margin-bottom: 10px;
      font-size: 2.5em;
    }

    .card p {
      font-size: 18px;
      color: #555;
      margin-bottom: 30px;
    }

    .btn {
      padding: 12px 28px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-size: 16px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: #218838;
    }

    @keyframes popBounce {
      0% {
        transform: scale(0.5);
        opacity: 0;
      }
      40% {
        transform: scale(1.15);
        opacity: 1;
      }
      60% {
        transform: scale(0.95);
      }
      80% {
        transform: scale(1.05);
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>🎉 Thank You!</h1>
    <p>Your donation was successfully submitted.</p>
    <a href="donation.php" class="btn">Return to Home</a>
  </div>
</body>
</html>
