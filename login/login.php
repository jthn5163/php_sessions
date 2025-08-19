<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>

  <div class="container" style="display: flex;justify-content:center;align-items:center; height:100vh;">
    <form action="" id="userForm">
      <label for="userEmail">Email</label><br>
      <input type="userEmail" id="email" name="email"><br><br>

      <label for="password">Password</label><br>
      <input type="password" id="password" name="password"><br><br>
      <style>
        input {
          padding: 1vw;
          border-radius: 0.2em;
        }
      </style>

      <input type="submit">
    </form>
  </div>

</body>

</html>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
  $(document).ready(function() {

    $('#userForm').on('submit', function(e) {
      e.preventDefault();

      // collect values
      let email = $('#email').val();
      let password = $('#password').val();

      // prepare form data
      let formData = new FormData();
      formData.append("email", email);
      formData.append("password", password);

      // send to backend (example: login.php)
      fetch("backend.php", {
          method: "POST",
          body: formData
        })
        .then(response => response.json()) // expect JSON from PHP
        .then(data => {
          if (data.success) {
            alert("✅ Login successful");
            window.location.href = "../home/home.php"; // redirect if needed
          } else {
            alert("❌ " + data.message);
          }
        })
        .catch(error => {
          console.error("Error:", error);
        });

    });

  });
</script>



