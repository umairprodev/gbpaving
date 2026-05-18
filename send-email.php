<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form fields
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Sanitize inputs
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $phone = filter_var($phone, FILTER_SANITIZE_STRING);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $subject = filter_var($subject, FILTER_SANITIZE_STRING);
    $message = filter_var($message, FILTER_SANITIZE_STRING);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }

    // Email details
    $to = "info@gbpaving.ca"; // Send email to your company's email address
    $from = "info@gbpaving.ca"; // Your company's email
    $headers = "From: $from";
    
    // Subject for the email to admin
    $email_subject = "New Contact Message: $subject";
    $email_body = "You have received a new message from the contact form on your website.\n\n".
                  "Here are the details:\n\n".
                  "Name: $name\n\n".
                  "Phone: $phone\n\n".
                  "Email: $email\n\n".
                  "Subject: $subject\n\n".
                  "Message:\n$message\n";

    // Send the email to admin/company
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Send a confirmation email to the user
        $confirmation_subject = "Thank you for contacting GB Paving";
        $confirmation_message = "Dear $name,\n\n".
                                "Thank you for reaching out to us. We have received your message and will get back to you soon.\n\n".
                                "Best regards,\n".
                                "GB Paving";
        $confirmation_headers = "From: info@gbpaving.ca";
        mail($email, $confirmation_subject, $confirmation_message, $confirmation_headers);

        echo "Message sent successfully!";
    } else {
        echo "Message could not be sent!";
    }
}
?>
