<?php
$text = "Hello from PHP!";
?>

<!DOCTYPE html>
<html>
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<button class="btn btn-primary"
        data-bs-toggle="popover"
        title="Title"
        data-bs-content="<?php echo $text; ?>">
  Click me
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  var popover = new bootstrap.Popover(document.querySelector('[data-bs-toggle="popover"]'));
</script>

</body>
</html>