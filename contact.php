<?php require_once __DIR__.'/inc/header.php';
require_once __DIR__.'/inc/db.php';

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    if(!$name || !$email || !$message) $errors[] = 'Please fill required fields.';
    if(empty($errors)){
        $stmt = $pdo->prepare('INSERT INTO enquiries (name,email,phone,message,status,created_at) VALUES (?,?,?,?,?,NOW())');
        $stmt->execute([$name,$email,$phone,$message,'new']);
        $saved = true;
    }
}
?>

<section class="container contact">
  <h1>Contact Us</h1>
  <p>Email: <strong>akbuilder1994@gmail.com</strong><br>Phone: <strong>0709522677</strong><br>Address: <strong>Nehru Nagar, Kannarpalayam, Karamadai – 641104</strong></p>

  <?php if(!empty($errors)): ?><div class="alert error"><?php echo esc(implode('<br>', $errors)); ?></div><?php endif; ?>
  <?php if(!empty($saved)): ?><div class="alert success">Thank you — your enquiry has been received.</div><?php endif; ?>

  <form method="post" id="contactForm">
    <label>Name *</label>
    <input name="name" required>
    <label>Email *</label>
    <input type="email" name="email" required>
    <label>Phone</label>
    <input name="phone">
    <label>Message *</label>
    <textarea name="message" required></textarea>
    <button class="btn" type="submit">Send Enquiry</button>
  </form>
</section>

<?php require_once __DIR__.'/inc/footer.php'; ?>
