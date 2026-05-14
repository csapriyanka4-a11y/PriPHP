<?php 
$message = "Login Successfull!"; 
?>

<button onclick="toggle()">Clickme</button>

<div id="box" style="display:none; background:black; color:white; padding:5px;">
  <?php 
  echo 
  $message; 
  ?>
</div>

<script>
function toggle() {
  var pover = document.getElementById("box");
  if (pover.style.display == "none") {
    pover.style.display = "block";
  } else {
    pover.style.display = "none";
  }
}
</script>