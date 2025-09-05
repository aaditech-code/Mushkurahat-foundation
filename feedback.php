<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Feedback Form</title>
 
  <style>
    body {
  font-family: 'Segoe UI', sans-serif;
  background: #f5f7fa;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.feedback-container {
  background-color: #fff;
  padding: 30px 40px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
  max-width: 500px;
  width: 100%;
}

.feedback-container h2 {
  margin-bottom: 20px;
  color: #333;
}

.feedback-form label {
  display: block;
  margin-top: 15px;
  margin-bottom: 5px;
  color: #444;
  font-weight: 500;
}

.feedback-form input,
.feedback-form select,
.feedback-form textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  transition: border-color 0.3s;
}

.feedback-form input:focus,
.feedback-form select:focus,
.feedback-form textarea:focus {
  border-color: #007bff;
  outline: none;
}

.feedback-form button {
  margin-top: 20px;
  background-color: #007bff;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 6px;
  width: 100%;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s;
}

.feedback-form button:hover {
  background-color: #0056b3;
}

    </style>
</head>
<body>
  <div class="feedback-container">
    <h2>We Value Your Feedback</h2>
    <form action="feedbackconnection.php" method="POST" class="feedback-form">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="rating">Rating</label>
      <select id="rating" name="rating" required>
        <option value="">Choose a rating</option>
        <option value="5">Excellent (5)</option>
        <option value="4">Very Good (4)</option>
        <option value="3">Good (3)</option>
        <option value="2">Fair (2)</option>
        <option value="1">Poor (1)</option>
      </select>

      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit" name="ff" >Submit Feedback</button>
    </form>
  </div>
</body>
</html>
