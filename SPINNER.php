
<?php
if($_POST){
  if($_POST['user']=="Priyanka" && $_POST['pass']=="777999"){
    echo "Login Success";
  } else {
    echo "Invalid Login";
  }
}
?>

<form method="post">
  <input Name="user" placeholder="Username">
  <input Name="pass" type="password" placeholder="Password">
  <button>Login</button>
</form>