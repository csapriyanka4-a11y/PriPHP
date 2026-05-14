
<?php
echo '
<div id="t" style="position:fixed;bottom:20px;left:50%;transform:translateX(-50%);background:#000;color:#fff;padding:8px;display:none;">Done</div>
<script>
let pk=document.getElementById("t");
pk.style.display="block";
setTimeout(()=>pk.style.display="none",2000);
</script>
';
?>