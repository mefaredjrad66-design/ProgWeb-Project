
<?php
require_once('includes/db.php');
require_once('includes/csrf.php');
include('includes/header.php');
?>

<main class="container">

    <h1 class="section-title">Contact Us</h1>

    <div class="contact-form-container">

        <form id="contact-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    minlength="2"
                    maxlength="100"
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    maxlength="150"
                >
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    required
                    minlength="3"
                    maxlength="150"
                >
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    required
                    minlength="10"
                    maxlength="2000"
                ></textarea>
            </div>

            <button type="submit" class="btn-search">
                Send Message
            </button>

        </form>

        <p id="contact-result"></p>

    </div>

</main>

<script src="assets/js/contact.js"></script>

<?php
include('includes/footer.php');
?>
