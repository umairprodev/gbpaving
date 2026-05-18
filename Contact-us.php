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
    $to = $email; // Send email to the entered email address
    $from = "info@gbpaving.ca"; // Your company's email
    $headers = "From: $from";

    // Compose email
    $email_subject = "New Contact Message: $subject";
    $email_body = "You have received a new message from the contact form.\n\n".
                  "Here are the details:\n\n".
                  "Name: $name\n\n".
                  "Phone: $phone\n\n".
                  "Email: $email\n\n".
                  "Subject: $subject\n\n".
                  "Message:\n$message\n";

    // Send the email
    if (mail($to, $email_subject, $email_body, $headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Message could not be sent!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GB Paving | Lower Mainland Paving Company and Asphalt Contractor</title>
    <link rel="icon" href="images/favicon.png">
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <link href="./css/style.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>


<body>


    <!-- header -->
    <header data-aos="fade-right" data-aos-duration="1000">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="index.html">
                    <img src="./images/08-Logo.png" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto d-flex align-items-center nav-list">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Home</a>
                        </li>
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown"
                                aria-expanded="false">
                                Services
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="commercial.html">Commercial</a>
                                <a class="dropdown-item" href="Munciple.html">Municipal</a>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="Projects.html">Projects</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="FNP.html">First Nation Partnership</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="About-us.html">About</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="Contact-us.html">Contact</a>
                        </li>
                    </ul>
                    <a href="Contact-us.html" class="default-btn">Get A Quote</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- hero -->
    <section class="hero-section page" style="background-image: url('images/hero-page.png');">
        <div class="overlay"></div>
        <div class="container">
            <div class="hero-wrapper">
                <div class="hero-pillor" data-aos="fade-down" data-aos-duration="1500">
                    <div class="social-icon-wrapper">
                        <a href="https://www.facebook.com/www.gbpaving.ca" class="icon-wrapper">
                            <i class="fab fa-facebook" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.instagram.com/gbpaving/" class="icon-wrapper">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                <div class="hero-content" data-aos="fade-right" data-aos-duration="2000">
                    <h1>Contact Us</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- features -->
    <section class=" features contact-page ">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="1000">
                    <div class="head">
                        <div class="border-div"></div>
                        <h2>Excellence in Every Detail</h2>
                        <p>Unmatched precision, innovative solutions, and a commitment to your success. Discover why we
                            stand
                            out in the paving industry.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 m-0 feature-box feature-box1 d-flex " style="gap:10px;">
                            <div class="icon bigicon"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <h4>Our Location</h4>
                                <p>22051 56th Avenue, Surrey BC, Canada V3W 2H4.</p>
                            </div>
                        </div>
                        <div class="col-md-6 m-0 feature-box feature-box2 d-flex " style="gap:10px;">
                            <div class="icon bigicon"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <h4>Phone Number</h4>
                                <p>+1 778-237-0533</p>
                            </div>
                        </div>
                        <div class="col-md-6 m-0 feature-box feature-box3 d-flex " style="gap:10px;">
                            <div class="icon bigicon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <h4>Office Hour</h4>
                                <p>Mon-Fri : 8am-6pm Weekends : Closed</p>
                            </div>
                        </div>
                        <div class="col-md-6 m-0 feature-box feature-box4 d-flex " style="gap:10px;">
                            <div class="icon bigicon"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <h4>Email Address</h4>
                                <p>info@gbpaving.ca</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-wrapper">
                        <form action="Contact-us.php" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter your name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter your phone number" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subject">Subject</label>
                                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter the subject" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="message">Message</label>
                                        <textarea class="form-control" name="message" id="message" rows="4" placeholder="Enter your message" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="default-btn w-100">Submit</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer
        style="background-image: linear-gradient(to bottom, rgb(30 28 31 / 81%), rgb(30 28 31 / 91%)), url(../images/bg-projects.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <a href="index.html">
                        <img src="./images/08-Logo.png" alt="logo">
                    </a>
                    <p>
                        GB Paving provides a full line of Residential, Commercial and Municipal paving services with
                        professional technicians and equipment. We are proud to serve the Lower Mainland.
                    </p>
                </div>
                <div class="col-md-3">
                    <h2>Quick LinkS</h2>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="Projects.html">Projects</a></li>
                        <li><a href="About-us.html">About</a></li>
                        <li><a href="Contact-us.html">Contacts</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h2>Products</h2>
                    <ul>
                        <li><a href="commercial.html">Commercial</a></li>
                        <li><a href="Munciple.html">Municipal</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h2>Contact Info</h2>
                    <ul>
                        <li>
                            <a href="tel:+17782370533">+1 778-237-0533</a>
                        </li>
                        <li>
                            <a href="mailto:info@gbpaving.ca">info@gbpaving.ca</a>
                        </li>
                        <li>
                            22051 56th Avenue, Surrey BC, Canada V3W 2H4.
                        </li>
                        <li class="social-icon-wrapper">
                            <a href="https://www.facebook.com/www.gbpaving.ca" class="icon-wrapper">
                                <i class="fab fa-facebook" aria-hidden="true"></i>
                            </a>
                            <a href="https://www.instagram.com/gbpaving/" class="icon-wrapper">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
    <script src="./js/custome.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>