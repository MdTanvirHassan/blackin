<?php
$p = 'C:/xampp8.2/htdocs/blackin/resources/views/frontend/partials/voice_assistant.blade.php';
$n = 'C:/xampp8.2/htdocs/blackin/.scratch_imgs/voice_guide_block.js';
$c = file_get_contents($p);
$b = file_get_contents($n);
$s = strpos($c, '    function buildGuideSteps()');
$e = strpos($c, "    document.addEventListener('DOMContentLoaded', syncUI);");
if ($s === false || $e === false || $e <= $s) {
    fwrite(STDERR, "markers s=$s e=$e\n");
    exit(1);
}
$out = substr($c, 0, $s) . $b . "\n" . substr($c, $e);
file_put_contents($p, $out);
echo "spliced " . strlen($out) . "\n";
