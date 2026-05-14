<?php $p = 77; ?>
<!DOCTYPE html>
<html>
<head>
<style>
.bar{width:100%;background:#ddd;border-radius:20px;}
.fill{width:<?= $p ?>%;background:lightblue;color:#fff;text-align:center;border-radius:20px;}
</style>
</head>
<body>
<h3>Progress Bar</h3>
<h3><?= $p ?>%</h3>

<div class="bar">
<div class="fill"><?= $p ?>%</div>
</div>

</body>
</html>