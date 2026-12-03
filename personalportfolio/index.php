<?php
// Connect to database first
require_once 'db.php'; 

$feedback_msg = "";

// ---------------------------------------------------------
// 1. CONTACT FORM LOGIC (Receiving messages)
// ---------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $email !== '' && $message !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $messages_table = $conn->query("SHOW TABLES LIKE 'messages'");

        if ($messages_table && $messages_table->num_rows > 0) {
            $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $name, $email, $message);
                if ($stmt->execute()) {
                    $feedback_msg = "Thank you! Your message has been sent successfully.";
                } else {
                    $feedback_msg = "Oops! Something went wrong.";
                }
                $stmt->close();
            } else {
                $feedback_msg = "Oops! Something went wrong.";
            }
        } else {
            $feedback_msg = "Messages table is missing. Please create it in the database first.";
        }
    } else {
        $feedback_msg = "Please fill in all fields with a valid email address.";
    }
}

// ---------------------------------------------------------
// 2. DYNAMIC HERO SECTION LOGIC
// ---------------------------------------------------------
$hero_title = "Welcome To My Portfolio";
$hero_name = "Pushpit Mohanta";
$hero_desc = "Web Developer | BCA Student | Future Full Stack Developer";
$hero_btn = "Explore More";
$profile_img = "image/profile.png"; 
$bg_img = ""; 

$hero_query = "SELECT * FROM herosetting WHERE id = 1";
$hero_result = $conn->query($hero_query);

if ($hero_result && $hero_result->num_rows > 0) {
    $hero_row = $hero_result->fetch_assoc();
    
    if (!empty($hero_row['main_title'])) $hero_title = htmlspecialchars($hero_row['main_title'], ENT_QUOTES, 'UTF-8');
    if (!empty($hero_row['user_name'])) $hero_name = htmlspecialchars($hero_row['user_name'], ENT_QUOTES, 'UTF-8');
    if (!empty($hero_row['description'])) $hero_desc = htmlspecialchars($hero_row['description'], ENT_QUOTES, 'UTF-8');
    if (!empty($hero_row['btn_text'])) $hero_btn = htmlspecialchars($hero_row['btn_text'], ENT_QUOTES, 'UTF-8');
    
    if (!empty($hero_row['profile_image'])) {
        $profile_img = 'admin/' . htmlspecialchars($hero_row['profile_image'], ENT_QUOTES, 'UTF-8');
    }
    if (!empty($hero_row['bg_image'])) {
        $bg_img = 'admin/' . htmlspecialchars($hero_row['bg_image'], ENT_QUOTES, 'UTF-8');
    }
}

// ---------------------------------------------------------
// 3. DYNAMIC ABOUT SECTION LOGIC (Also provides social links for footer)
// ---------------------------------------------------------
$about_greeting = "Hello, I'm Pushpit Mohanta";
$about_p1 = "I am a passionate BCA student with a strong interest in Web Development, PHP, Java and modern technologies.";
$about_p2 = "I enjoy building responsive websites, learning new programming skills and working on real-world projects.";
$about_p3 = "My goal is to become a Full Stack Developer and create innovative digital solutions.";
$about_fb = "#";
$about_ig = "#";
$about_li = "#";
$about_gh = "#";
$about_side_img = "image/profile.png"; 
$about_bg_img = "";

$about_query = "SELECT * FROM aboutsetting WHERE id = 1";
$about_result = $conn->query($about_query);

if ($about_result && $about_result->num_rows > 0) {
    $about_row = $about_result->fetch_assoc();

    if (!empty($about_row['greeting'])) $about_greeting = htmlspecialchars($about_row['greeting'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['paragraph_1'])) $about_p1 = htmlspecialchars($about_row['paragraph_1'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['paragraph_2'])) $about_p2 = htmlspecialchars($about_row['paragraph_2'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['paragraph_3'])) $about_p3 = htmlspecialchars($about_row['paragraph_3'], ENT_QUOTES, 'UTF-8');

    if (!empty($about_row['social_facebook'])) $about_fb = htmlspecialchars($about_row['social_facebook'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['social_instagram'])) $about_ig = htmlspecialchars($about_row['social_instagram'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['social_linkedin'])) $about_li = htmlspecialchars($about_row['social_linkedin'], ENT_QUOTES, 'UTF-8');
    if (!empty($about_row['social_github'])) $about_gh = htmlspecialchars($about_row['social_github'], ENT_QUOTES, 'UTF-8');

    if (!empty($about_row['side_image'])) {
        $about_side_img = 'admin/' . htmlspecialchars($about_row['side_image'], ENT_QUOTES, 'UTF-8');
    }
    if (!empty($about_row['bg_image'])) {
        $about_bg_img = 'admin/' . htmlspecialchars($about_row['bg_image'], ENT_QUOTES, 'UTF-8');
    }
}

// ---------------------------------------------------------
// 4. DYNAMIC CONTACT SECTION LOGIC
// ---------------------------------------------------------
$contact_title = "Contact Me";
$contact_subtitle = "Get In Touch";
$contact_email = "pushpitmohanta9331@gmail.com";
$contact_phone = "+91 9337808133";
$contact_address = "Jashipur, Mayurbhanj, Odisha";

$contact_query = "SELECT * FROM contactsetting WHERE id = 1";
$contact_result = $conn->query($contact_query);

if ($contact_result && $contact_result->num_rows > 0) {
    $contact_row = $contact_result->fetch_assoc();

    if (!empty($contact_row['section_title'])) $contact_title = htmlspecialchars($contact_row['section_title'], ENT_QUOTES, 'UTF-8');
    if (!empty($contact_row['subtitle'])) $contact_subtitle = htmlspecialchars($contact_row['subtitle'], ENT_QUOTES, 'UTF-8');
    if (!empty($contact_row['email_address'])) $contact_email = htmlspecialchars($contact_row['email_address'], ENT_QUOTES, 'UTF-8');
    if (!empty($contact_row['phone_number'])) $contact_phone = htmlspecialchars($contact_row['phone_number'], ENT_QUOTES, 'UTF-8');
    if (!empty($contact_row['address_text'])) $contact_address = htmlspecialchars($contact_row['address_text'], ENT_QUOTES, 'UTF-8');
}

// ---------------------------------------------------------
// 5. DYNAMIC FOOTER SECTION LOGIC
// ---------------------------------------------------------
$footer_address = "Jashipur, Mayurbhanj,<br> Odisha - 757034";
$footer_copyright = "&copy; 2026 Pushpit Mohanta";
$footer_map = "https://www.google.com/maps?q=Jashipur,Odisha&output=embed";
$footer_bg = "#111827";

$footer_query = "SELECT * FROM footersetting WHERE id = 1";
$footer_result = $conn->query($footer_query);

if ($footer_result && $footer_result->num_rows > 0) {
    $footer_row = $footer_result->fetch_assoc();

    if (!empty($footer_row['address'])) $footer_address = nl2br(htmlspecialchars($footer_row['address'], ENT_QUOTES, 'UTF-8'));
    if (!empty($footer_row['copyright_text'])) $footer_copyright = htmlspecialchars($footer_row['copyright_text'], ENT_QUOTES, 'UTF-8');
    if (!empty($footer_row['map_embed_url'])) $footer_map = htmlspecialchars($footer_row['map_embed_url'], ENT_QUOTES, 'UTF-8');
    if (!empty($footer_row['bg_color'])) $footer_bg = htmlspecialchars($footer_row['bg_color'], ENT_QUOTES, 'UTF-8');
}
?>

<?php include 'header.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero" id="hero" style="<?php echo !empty($bg_img) ? "background-image: url('$bg_img');" : ''; ?>">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1><?php echo $hero_title; ?></h1>
            <h2><?php echo $hero_name; ?></h2>
            <p><?php echo $hero_desc; ?></p>
            <button class="hero-btn"><?php echo $hero_btn; ?></button>
        </div>
        <div class="hero-image">
            <img src="<?php echo $profile_img; ?>" alt="profile">
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about-section" id="about">
        <h1 class="about-title">About Me</h1>
        <div class="about-card" style="<?php echo !empty($about_bg_img) ? "background: url('$about_bg_img') center center / cover no-repeat !important;" : ''; ?>">
            <div class="about-left">
                <img src="<?php echo $about_side_img; ?>" alt="Profile" style="width: 100%; height: auto; object-fit: cover;">
            </div>
            <div class="about-right">
                <h2><?php echo $about_greeting; ?></h2>
                <p><?php echo $about_p1; ?></p>
                <p><?php echo $about_p2; ?></p>
                <p><?php echo $about_p3; ?></p>

                <div class="about-social">
                    <a href="<?php echo $about_fb; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo $about_ig; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo $about_li; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?php echo $about_gh; ?>" target="_blank"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>  
    </section>

    <!-- CONTACT SECTION -->
    <section class="contact-section" id="contact">
        <h1 class="section-title"><?php echo $contact_title; ?></h1>
        <div class="contact-container">
            <div class="contact-info">
                <h2><?php echo $contact_subtitle; ?></h2>
                <div class="info-box">
                    <h4>Email</h4>
                    <p><?php echo $contact_email; ?></p>
                </div>
                <div class="info-box">
                    <h4>Phone</h4>
                    <p><?php echo $contact_phone; ?></p>
                </div>
                <div class="info-box">
                    <h4>Address</h4>
                    <p><?php echo nl2br($contact_address); ?></p>
                </div>
            </div>

            <div class="contact-form">
                <form method="POST" class="contact-form">
                    <?php if (!empty($feedback_msg)): ?>
                        <p style="color: #00ffff;"><?php echo htmlspecialchars($feedback_msg, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>

                    <input type="text" name="name" placeholder="Your Name" required class="contact-input">
                    <input type="email" name="email" placeholder="Your Email" required class="contact-input">
                    <textarea name="message" placeholder="Your Message" required class="contact-textarea"></textarea>
                    
                    <button type="submit" name="submit_contact" class="contact-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER SECTION -->
    <footer class="footer" style="background-color: <?php echo $footer_bg; ?>;">
        <div class="footer-left">
            <div class="social-icons">
                <a href="<?php echo $about_fb; ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="<?php echo $about_ig; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="<?php echo $about_li; ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                <a href="<?php echo $about_gh; ?>" target="_blank"><i class="fab fa-github"></i></a>
            </div>
            <p>
                <?php echo $footer_address; ?>
            </p>
        </div>

        <div class="footer-center">
            <?php echo $footer_copyright; ?>
        </div>

        <!-- Only show the map box if a URL is provided -->
        <?php if (!empty($footer_map)): ?>
        <div class="footer-right">
            <iframe src="<?php echo $footer_map; ?>"></iframe>
        </div>
        <?php endif; ?>
    </footer>