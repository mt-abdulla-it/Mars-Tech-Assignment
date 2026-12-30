<?php
$errors = [];
$success = false;

$name = "";
$email = "";
$contact = "";
$dob = "";
$position = "";
$cover = "";
$linkedin = "";
$experience = "";
$skills = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $contact = trim($_POST["contact"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $position = trim($_POST["position"] ?? "");
    $cover = trim($_POST["cover_letter"] ?? "");
    $linkedin = trim($_POST["linkedin"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $skills = $_POST["skills"] ?? [];

    if ($name === "") $errors[] = "Full Name is required.";
    if ($email === "") {
        $errors[] = "Email Address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address format.";
    }
    if ($contact === "") {
        $errors[] = "Contact Number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $contact)) {
        $errors[] = "Contact Number must be 10 digits.";
    }
    if ($dob === "") $errors[] = "Date of Birth is required.";
    if ($position === "") $errors[] = "Position Applied For is required.";
    if ($cover === "") $errors[] = "Cover Letter is required.";
    if ($linkedin === "") {
        $errors[] = "LinkedIn Profile is required.";
    } elseif (!filter_var($linkedin, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid LinkedIn URL.";
    }
    if ($experience === "") $errors[] = "Work Experience is required.";
    if (empty($skills)) $errors[] = "Select at least one skill.";

    if (!isset($_FILES["resume"]) || $_FILES["resume"]["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Resume PDF file is required.";
    } else {
        $ext = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));
        if ($ext !== "pdf") {
            $errors[] = "Resume must be a .pdf file.";
        }
    }

    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Application Form</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f7f7f7; }
    .box { max-width: 600px; background: #fff; padding: 20px; border: 1px solid #ddd; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input[type=text], input[type=email], input[type=date], input[type=url], input[type=number], select, textarea {
      width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;
    }
    .err { color: red; margin-bottom: 10px; }
    .ok { color: green; font-weight: bold; margin-bottom: 10px; }
  </style>
</head>
<body>
<div class="box">
  <h2>Job Application Form</h2>

  <?php if (!empty($errors)): ?>
    <div class="err">
      <ul>
        <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="ok">Application submitted successfully!</div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($name); ?>">

    <label>Email Address</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

    <label>Contact Number (10 digits)</label>
    <input type="text" name="contact" value="<?php echo htmlspecialchars($contact); ?>">

    <label>Date of Birth</label>
    <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>">

    <label>Position Applied For</label>
    <select name="position">
      <option value="">-- Select --</option>
      <option value="Software Developer" <?php if ($position == "Software Developer") echo "selected"; ?>>Software Developer</option>
      <option value="Web Designer" <?php if ($position == "Web Designer") echo "selected"; ?>>Web Designer</option>
      <option value="Project Manager" <?php if ($position == "Project Manager") echo "selected"; ?>>Project Manager</option>
    </select>

    <label>Resume Upload (.pdf only)</label>
    <input type="file" name="resume" accept=".pdf">

    <label>Cover Letter</label>
    <textarea name="cover_letter" rows="4"><?php echo htmlspecialchars($cover); ?></textarea>

    <label>LinkedIn Profile</label>
    <input type="url" name="linkedin" value="<?php echo htmlspecialchars($linkedin); ?>">

    <label>Work Experience (Years)</label>
    <input type="number" name="experience" min="0" value="<?php echo htmlspecialchars($experience); ?>">

    <label>Skills</label>
    <?php
    $allSkills = ["HTML", "CSS", "JavaScript", "PHP", "Java"];
    foreach ($allSkills as $s) {
        $checked = in_array($s, $skills) ? "checked" : "";
        echo "<input type='checkbox' name='skills[]' value='$s' $checked> $s ";
    }
    ?>

    <br><br>
    <button type="submit">Submit Application</button>
  </form>
</div>
</body>
</html>
