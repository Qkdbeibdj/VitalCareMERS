<?php
// Temporary debug page - DELETE after fixing
// Visit: http://localhost/mers/public/debug_upload.php
echo "<h2>PHP Upload Settings</h2>";
echo "<table border='1' cellpadding='6'>";
$keys = ['file_uploads','upload_max_filesize','post_max_size','max_input_vars','memory_limit','max_execution_time'];
foreach ($keys as $k) {
    echo "<tr><td><b>$k</b></td><td>" . ini_get($k) . "</td></tr>";
}
echo "</table>";

echo "<h2>Storage Folder Writable?</h2>";
$paths = [
    dirname(__DIR__) . '/storage/uploads/receipts/',
    dirname(__DIR__) . '/storage/uploads/certificates/',
];
foreach ($paths as $p) {
    $exists   = is_dir($p) ? 'YES' : 'NO';
    $writable = is_writable($p) ? 'YES' : 'NO';
    echo "<p><b>$p</b><br>Exists: $exists | Writable: $writable</p>";
}

echo "<h2>Test POST + File Upload</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>POST fields:</h3><pre>";
    foreach ($_POST as $k => $v) {
        if ($k === 'camera_data') {
            echo "$k => [base64 length: " . strlen($v) . " chars]\n";
        } else {
            echo "$k => " . htmlspecialchars($v) . "\n";
        }
    }
    echo "</pre>";
    echo "<h3>FILES:</h3><pre>";
    print_r($_FILES);
    echo "</pre>";
    
    // Test saving camera data
    $cam = $_POST['camera_data'] ?? '';
    if ($cam) {
        $pos = strpos($cam, 'base64,');
        if ($pos !== false) {
            $b64  = substr($cam, $pos + 7);
            $data = base64_decode($b64);
            $dest = dirname(__DIR__) . '/storage/uploads/receipts/test_' . time() . '.jpg';
            $result = file_put_contents($dest, $data);
            echo "<p style='color:green'><b>Camera save test: " . ($result !== false ? "SUCCESS ($result bytes written)" : "FAILED") . "</b></p>";
            if ($result !== false) unlink($dest); // clean up test file
        }
    }
}
?>
<h3>Test camera capture:</h3>
<video id="v" autoplay playsinline muted style="width:320px;background:#000"></video><br>
<button onclick="start()">Start Camera</button>
<button onclick="capture()">Capture</button>
<button onclick="submitTest()">Submit Test</button>
<p id="status" style="color:blue"></p>
<img id="preview" style="max-width:320px;display:none">

<form method="POST" enctype="multipart/form-data" id="testForm">
    <input type="hidden" name="camera_data" id="cam_data">
    <input type="hidden" name="test" value="1">
</form>

<script>
let stream;
async function start() {
    stream = await navigator.mediaDevices.getUserMedia({video:true,audio:false});
    document.getElementById('v').srcObject = stream;
    document.getElementById('status').textContent = 'Camera started';
}
function capture() {
    const v = document.getElementById('v');
    const c = document.createElement('canvas');
    c.width = v.videoWidth; c.height = v.videoHeight;
    c.getContext('2d').drawImage(v,0,0);
    const data = c.toDataURL('image/jpeg', 0.7);
    document.getElementById('cam_data').value = data;
    document.getElementById('preview').src = data;
    document.getElementById('preview').style.display = 'block';
    document.getElementById('status').textContent = 'Captured! Data length: ' + data.length + ' chars (~' + Math.round(data.length*0.75/1024) + ' KB). Now click Submit Test.';
    if (stream) stream.getTracks().forEach(t=>t.stop());
}
function submitTest() {
    document.getElementById('testForm').submit();
}
</script>
