<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Report a Bug</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f5f7fa, #dbe9ff);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .bug-container {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      width: 100%;
    }

    .bug-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      display: block;
      margin-top: 16px;
      font-weight: 600;
      color: #444;
    }

    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      background: #f9f9f9;
      transition: 0.3s;
    }

    input:focus, textarea:focus, select:focus {
      border-color: #007bff;
      background: #fff;
      outline: none;
    }

    textarea {
      resize: vertical;
    }

    button {
      margin-top: 24px;
      width: 100%;
      padding: 14px;
      background: linear-gradient(to right, #007bff, #4a90e2);
      border: none;
      color: white;
      font-size: 16px;
      font-weight: 600;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: linear-gradient(to right, #0056b3, #367bcc);
    }
  </style>
</head>
<body>
  <div class="bug-container">
    <h2>Report a Bug</h2>
    <form action="reportconnection.php" method="POST">
      <label for="name">Your Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Your Email</label>
      <input type="email" id="email" name="email" required>

      <label for="summary">Bug Summary</label>
      <input type="text" id="summary" name="summary" required>

      <label for="description">Detailed Description</label>
      <textarea id="description" name="description" rows="5" required></textarea>

      <label for="environment">Browser/OS</label>
      <input type="text" id="environment" name="environment" placeholder="e.g., Chrome on Windows 11">

      <label for="priority">Priority</label>
      <select id="priority" name="priority" required>
        <option value="">Select Priority</option>
        <option value="High">High</option>
        <option value="Medium">Medium</option>
        <option value="Low">Low</option>
      </select>

      <button name="rb" type="submit">Submit Bug Report</button>
    </form>
  </div>
</body>
</html>
