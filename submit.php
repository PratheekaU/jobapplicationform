<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $qualification = $_POST['qualification'];
  $experience = $_POST['experience'];
  $skills = $_POST['skills'];
  $position = $_POST['position'];

  $resume = $_FILES['resume']['name'];
  $tmp = $_FILES['resume']['tmp_name'];

  if (!file_exists("uploads")) {
      mkdir("uploads", 0777, true);
  }

  if (!empty($resume)) {
      move_uploaded_file($tmp, "uploads/" . $resume);
  }

  // SHOW POPUP MESSAGE
  echo "<script>alert('Your application has been submitted successfully!');</script>";

  // THEN SHOW THE RESULT PAGE
  echo "<h2>Application Submitted Successfully!</h2>";
  echo "<p><b>Name:</b> $name</p>";
  echo "<p><b>Email:</b> $email</p>";
  echo "<p><b>Mobile:</b> $mobile</p>";
  echo "<p><b>Qualification:</b> $qualification</p>";
  echo "<p><b>Experience:</b> $experience years</p>";
  echo "<p><b>Skills:</b> $skills</p>";
  echo "<p><b>Position Applied:</b> $position</p>";

  if (!empty($resume)) {
      echo "<p><b>Resume:</b> <a href='uploads/$resume' target='_blank'>View Resume</a></p>";
  } else {
      echo "<p><b>Resume:</b> Not uploaded</p>";
  }
}
?>