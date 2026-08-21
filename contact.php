<?php
$error = "";
$success = "";

if (isset($_POST['contact_btn'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($message)) {
        $error = "Name and message are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $uploaded_filename = "";

        // Only process the file if the visitor actually chose one
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {

            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png', 'docx', 'txt'];
            $original_name = basename($_FILES['attachment']['name']);
            $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed_ext)) {
                $error = "File type not allowed. Allowed: " . implode(', ', $allowed_ext);
            } elseif ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
                $error = "File is too large (max 5MB).";
            } else {
                $uploaded_filename = time() . "_" . $original_name;
                $destination = "uploads/" . $uploaded_filename;
                move_uploaded_file($_FILES['attachment']['tmp_name'], $destination);
            }

        }

        if ($error == "") {
            $success = "Thank you, " . htmlspecialchars($name) . "! Your message has been received.";
        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .contact-box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.15); width: 400px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #2c7be5; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error-msg { color: red; }
        .success-msg { color: green; }
    </style>
</head>
<body>
    <div class="contact-box">
        <h2>Contact Us</h2>

        <?php if (!empty($error)) { ?><p class="error-msg"><?php echo htmlspecialchars($error); ?></p><?php } ?>
        <?php if (!empty($success)) { ?><p class="success-msg"><?php echo $success; ?></p><?php } ?>

        <form action="contact.php" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="message">Message:</label>
            <textarea name="message" id="message" rows="4" required></textarea>

            <label for="attachment">Attachment (optional, one file):</label>
            <input type="file" name="attachment" id="attachment">

            <button type="submit" name="contact_btn">Send</button>
        </form>
    </div>
</body>
</html>
