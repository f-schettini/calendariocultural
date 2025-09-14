<?php
// Panel de Debug - Muestra el ambiente actual
require_once 'admin/config/environment.php';

$isProduction = AdminEnvironment::isProduction();
$current = AdminEnvironment::current();
?>

<div id="debug-panel" style="
    position: fixed;
    bottom: 10px;
    right: 10px;
    background: <?= $isProduction ? '#dc3545' : '#28a745' ?>;
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    font-family: monospace;
    font-size: 12px;
    z-index: 9999;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    cursor: pointer;
" onclick="toggleDebugInfo()">
    <strong><?= strtoupper($current) ?></strong>
    <div id="debug-info" style="display: none; margin-top: 8px; font-size: 10px;">
        <div>Base: <?= AdminEnvironment::baseUrl() ?></div>
        <div>Admin: <?= AdminEnvironment::adminUrl() ?></div>
        <div>API: <?= AdminEnvironment::apiUrl() ?></div>
        <div>React: <?= AdminEnvironment::reactUrl() ?></div>
    </div>
</div>

<script>
function toggleDebugInfo() {
    const info = document.getElementById('debug-info');
    info.style.display = info.style.display === 'none' ? 'block' : 'none';
}
</script>