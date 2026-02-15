<?php
// Set UTF-8 encoding
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

/**
 * ظ†ط¸ط§ظ… ط§ظ„ط¥ط¹ط¯ط§ط¯ ط§ظ„طھظ„ظ‚ط§ط¦ظٹ
 * ظٹظ‚ظˆظ… ط¨ط¥ط¹ط¯ط§ط¯ ط§ظ„ظ†ط¸ط§ظ… ط¨ط´ظƒظ„ طھظ„ظ‚ط§ط¦ظٹ
 */

$setupDir = __DIR__;
$usersFile = $setupDir . '/data/users.json';

// ط§ظ„ط¯ط§ظ„ط© ط§ظ„ط±ط¦ظٹط³ظٹط©
function runSetup() {
    global $usersFile;
    
    $setup = new Setup();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return $setup->handleFormSubmit();
    }
    
    return $setup->renderPage();
}

class Setup {
    private $usersFile;
    
    public function __construct() {
        $this->usersFile = __DIR__ . '/data/users.json';
    }
    
    public function handleFormSubmit() {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'generate_hash') {
            return $this->generateHash($_POST['password'] ?? '');
        }
        
        if ($action === 'setup_system') {
            return $this->setupSystem($_POST['password'] ?? '');
        }
        
        return null;
    }
    
    private function generateHash($password) {
        if (!$password) {
            return json_encode([
                'success' => false,
                'message' => 'ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ظ…ط·ظ„ظˆط¨ط©'
            ]);
        }
        
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $verify = password_verify($password, $hash);
        
        return json_encode([
            'success' => true,
            'hash' => $hash,
            'verify' => $verify
        ], JSON_UNESCAPED_UNICODE);
    }
    
    private function setupSystem($password) {
        if (!$password) {
            return json_encode([
                'success' => false,
                'message' => 'ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ظ…ط·ظ„ظˆط¨ط©'
            ], JSON_UNESCAPED_UNICODE);
        }
        
        // طھظˆظ„ظٹط¯ hash
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        // ط¥ظ†ط´ط§ط، ط¨ظٹط§ظ†ط§طھ ط§ظ„ظ…ط³طھط®ط¯ظ…ظٹظ†
        $users = [
            [
                'id' => 1,
                'username' => 'admin',
                'email' => 'admin@saymon.local',
                'password' => $hash,
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 'active',
                'notes' => 'ط§ظ„ظ…ط³ط¤ظˆظ„ ط§ظ„ط±ط¦ظٹط³ظٹ ظ„ظ„ظ†ط¸ط§ظ…'
            ]
        ];
        
        // ط­ظپط¸ ط§ظ„ظ…ظ„ظپ
        $dataDir = __DIR__ . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        
        $result = file_put_contents(
            $this->usersFile,
            json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
        
        if ($result !== false) {
            return json_encode([
                'success' => true,
                'message' => 'طھظ… ط¥ط¹ط¯ط§ط¯ ط§ظ„ظ†ط¸ط§ظ… ط¨ظ†ط¬ط§ط­! ط§ط³طھط®ط¯ظ… admin ظ…ط¹ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ط§ظ„ظ…ط¯ط®ظ„ط©'
            ], JSON_UNESCAPED_UNICODE);
        }
        
        return json_encode([
            'success' => false,
            'message' => 'ظپط´ظ„ ط­ظپط¸ ط§ظ„ط¨ظٹط§ظ†ط§طھ. طھط£ظƒط¯ ظ…ظ† طµظ„ط§ط­ظٹط§طھ ط§ظ„ظƒطھط§ط¨ط© ظپظٹ ظ…ط¬ظ„ط¯ data'
        ], JSON_UNESCAPED_UNICODE);
    }
    
    public function renderPage() {
        $usersExist = file_exists($this->usersFile);
        
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ط¥ط¹ط¯ط§ط¯ ظ†ط¸ط§ظ… ط§ظ„ظ…طµط§ط¯ظ‚ط©</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            direction: rtl;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 600px;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .status-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .status-ok {
            background: #d5f4e6;
            color: #27ae60;
            border-right: 4px solid #27ae60;
        }
        
        .status-warning {
            background: #fdf2e9;
            color: #f39c12;
            border-right: 4px solid #f39c12;
        }
        
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .section h2 {
            color: #667eea;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Courier New', monospace;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #f39c12;
            margin-top: 10px;
        }
        
        .btn-secondary:hover {
            background: #e67e22;
        }
        
        .result {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
            border-left: 4px solid #27ae60;
        }
        
        .result.show {
            display: block;
        }
        
        .result.error {
            border-left-color: #e74c3c;
            background: #fadbd8;
        }
        
        .result h3 {
            color: #27ae60;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .result.error h3 {
            color: #e74c3c;
        }
        
        .code-block {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            word-break: break-all;
            margin: 10px 0 10px 0;
            color: #333;
            direction: ltr;
        }
        
        .copy-btn {
            padding: 8px 15px;
            background: #27ae60;
            font-size: 12px;
            width: auto;
            margin-top: 10px;
        }
        
        .copy-btn:hover {
            background: #229954;
        }
        
        .instructions {
            background: #e8f4f8;
            padding: 15px;
            border-radius: 8px;
            color: #333;
            font-size: 13px;
            line-height: 1.6;
            border-right: 4px solid #3498db;
        }
        
        .instructions ol {
            padding-right: 20px;
        }
        
        .instructions li {
            margin: 8px 0;
        }
        
        .success-msg {
            color: #27ae60;
        }
        
        .error-msg {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ًں”گ ط¥ط¹ط¯ط§ط¯ ظ†ط¸ط§ظ… ط§ظ„ظ…طµط§ط¯ظ‚ط©</h1>
HTML;
        
        // ط¹ط±ط¶ ط­ط§ظ„ط© ط§ظ„ظ†ط¸ط§ظ…
        if ($usersExist) {
            $html .= '<div class="status-box status-ok">âœ“ طھظ… ط¥ط¹ط¯ط§ط¯ ط§ظ„ظ†ط¸ط§ظ… ط¨ظ†ط¬ط§ط­!</div>';
        } else {
            $html .= '<div class="status-box status-warning">âڑ  ط§ظ„ظ†ط¸ط§ظ… ظ„ظ… ظٹطھظ… ط¥ط¹ط¯ط§ط¯ظ‡ ط¨ط¹ط¯</div>';
        }
        
        $html .= <<<'HTML'
        
        <div class="section">
            <h2>ًںڑ€ ط§ظ„ط¥ط¹ط¯ط§ط¯ ط§ظ„ط³ط±ظٹط¹</h2>
            <p style="color: #666; margin-bottom: 15px;">
                ط£ط¯ط®ظ„ ظƒظ„ظ…ط© ظ…ط±ظˆط± ظ‚ظˆظٹط© ظ„ط­ط³ط§ط¨ ط§ظ„ظ…ط³ط¤ظˆظ„:
            </p>
            
            <form id="setupForm">
                <input type="hidden" name="action" value="setup_system">
                
                <div class="form-group">
                    <label for="adminPassword">ظƒظ„ظ…ط© ظ…ط±ظˆط± ط§ظ„ظ…ط³ط¤ظˆظ„:</label>
                    <input 
                        type="password" 
                        id="adminPassword" 
                        name="password" 
                        placeholder="ط£ط¯ط®ظ„ ظƒظ„ظ…ط© ظ…ط±ظˆط± ظ‚ظˆظٹط©"
                        required
                        minlength="6"
                    >
                </div>
                
                <div class="form-group">
                    <label for="confirmPassword">طھط£ظƒظٹط¯ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±:</label>
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        placeholder="ط£ط¹ط¯ ط¥ط¯ط®ط§ظ„ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±"
                        required
                    >
                </div>
                
                <button type="submit" class="btn">ط¥ط¹ط¯ط§ط¯ ط§ظ„ظ†ط¸ط§ظ… ط§ظ„ط¢ظ†</button>
            </form>
            
            <div id="setupResult" class="result"></div>
        </div>
        
        <div class="section">
            <h2>ًں”‘ طھظˆظ„ظٹط¯ Hash ظٹط¯ظˆظٹ</h2>
            
            <form id="hashForm">
                <div class="form-group">
                    <label for="customPassword">ط£ط¯ط®ظ„ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±:</label>
                    <input 
                        type="text" 
                        id="customPassword" 
                        placeholder="ط£ظٹ ظƒظ„ظ…ط© ظ…ط±ظˆط± طھط±ظٹط¯ طھط´ظپظٹط±ظ‡ط§"
                    >
                </div>
                
                <button type="button" class="btn btn-secondary" onclick="generateCustomHash()">
                    طھظˆظ„ظٹط¯ Hash
                </button>
            </form>
            
            <div id="hashResult" class="result"></div>
        </div>
        
        <div class="section">
            <h2>â„¹ï¸ڈ ظ…ط¹ظ„ظˆظ…ط§طھ ط§ظ„ظ†ط¸ط§ظ…</h2>
            <ul style="padding-right: 20px; color: #333; font-size: 13px; line-height: 1.8;">
                <li><strong>ط§ط³ظ… ط§ظ„ظ…ط³طھط®ط¯ظ… ط§ظ„ط§ظپطھط±ط§ط¶ظٹ:</strong> admin</li>
                <li><strong>ظ…ظˆظ‚ط¹ ط§ظ„ط¨ظٹط§ظ†ط§طھ:</strong> data/users.json</li>
                <li><strong>طµظپط­ط© ط§ظ„ط¯ط®ظˆظ„:</strong> login.html</li>
                <li><strong>ظ„ظˆط­ط© ط§ظ„طھط­ظƒظ…:</strong> dashboard.php</li>
                <li><strong>ظ†ط¸ط§ظ… ط§ظ„طھط´ظپظٹط±:</strong> BCRYPT (ط£ظ‚ظˆظ‰ طھط´ظپظٹط±)</li>
            </ul>
        </div>
    </div>
    
    <script>
        // ظ…ط¹ط§ظ„ط¬ط© ط¥ط¹ط¯ط§ط¯ ط§ظ„ظ†ط¸ط§ظ…
        document.getElementById('setupForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('adminPassword').value;
            const confirm = document.getElementById('confirmPassword').value;
            const resultDiv = document.getElementById('setupResult');
            
            // ط§ظ„طھط­ظ‚ظ‚ ظ…ظ† طھط·ط§ط¨ظ‚ ظƒظ„ظ…ط§طھ ط§ظ„ظ…ط±ظˆط±
            if (password !== confirm) {
                resultDiv.className = 'result show error';
                resultDiv.innerHTML = '<h3>â‌Œ ط®ط·ط£</h3><p>ظƒظ„ظ…ط§طھ ط§ظ„ظ…ط±ظˆط± ط؛ظٹط± ظ…طھط·ط§ط¨ظ‚ط©</p>';
                return;
            }
            
            // ط§ظ„طھط­ظ‚ظ‚ ظ…ظ† ظ‚ظˆط© ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±
            if (password.length < 6) {
                resultDiv.className = 'result show error';
                resultDiv.innerHTML = '<h3>â‌Œ ط®ط·ط£</h3><p>ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ظٹط¬ط¨ ط£ظ† طھظƒظˆظ† 6 ط£ط­ط±ظپ ط¹ظ„ظ‰ ط§ظ„ط£ظ‚ظ„</p>';
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'setup_system');
                formData.append('password', password);
                
                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });
                
                const data = JSON.parse(await response.text());
                
                if (data.success) {
                    resultDiv.className = 'result show';
                    resultDiv.innerHTML = `
                        <h3>âœ… ظ†ط¬ط­ ط§ظ„ط¥ط¹ط¯ط§ط¯!</h3>
                        <p>${data.message}</p>
                        <p style="margin-top: 10px; font-size: 12px; color: #666;">
                            <strong>ط®ط·ظˆطھظƒ ط§ظ„طھط§ظ„ظٹط©:</strong><br>
                            ط§ظپطھط­ <strong>login.html</strong> ظˆط§ط³طھط®ط¯ظ…:<br>
                            ط§ط³ظ… ط§ظ„ظ…ط³طھط®ط¯ظ…: <strong>admin</strong><br>
                            ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±: <strong>${password}</strong>
                        </p>
                    `;
                    
                    // ط¥ط¹ط§ط¯ط© ط§ظ„طھظˆط¬ظٹظ‡ ط¨ط¹ط¯ 2 ط«ط§ظ†ظٹط©
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 3000);
                } else {
                    resultDiv.className = 'result show error';
                    resultDiv.innerHTML = `<h3>â‌Œ ط®ط·ط£</h3><p>${data.message}</p>`;
                }
            } catch (error) {
                resultDiv.className = 'result show error';
                resultDiv.innerHTML = `<h3>â‌Œ ط®ط·ط£</h3><p>${error.message}</p>`;
            }
        });
        
        // طھظˆظ„ظٹط¯ Hash ظ…ط®طµطµ
        async function generateCustomHash() {
            const password = document.getElementById('customPassword').value;
            const resultDiv = document.getElementById('hashResult');
            
            if (!password) {
                alert('ط§ظ„ط±ط¬ط§ط، ط¥ط¯ط®ط§ظ„ ظƒظ„ظ…ط© ظ…ط±ظˆط±');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'generate_hash');
                formData.append('password', password);
                
                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });
                
                const data = JSON.parse(await response.text());
                
                if (data.success) {
                    resultDiv.className = 'result show';
                    resultDiv.innerHTML = `
                        <h3>âœ… طھظ… ط§ظ„طھظˆظ„ظٹط¯ ط¨ظ†ط¬ط§ط­</h3>
                        <p><strong>ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±:</strong></p>
                        <div class="code-block">${password}</div>
                        <p><strong>BCRYPT Hash:</strong></p>
                        <div class="code-block">${data.hash}</div>
                        <p><strong>ط§ظ„طھط­ظ‚ظ‚:</strong> <span class="success-msg">âœ“ طµط­ظٹط­</span></p>
                        <button class="copy-btn" onclick="copyToClipboard('${data.hash.replace(/'/g, "\\'")}')">
                            ًں“‹ ظ†ط³ط® ط§ظ„ظ€ Hash
                        </button>
                    `;
                } else {
                    resultDiv.className = 'result show error';
                    resultDiv.innerHTML = `<h3>â‌Œ ط®ط·ط£</h3><p>${data.message}</p>`;
                }
            } catch (error) {
                resultDiv.className = 'result show error';
                resultDiv.innerHTML = `<h3>â‌Œ ط®ط·ط£</h3><p>${error.message}</p>`;
            }
        }
        
        // ظ†ط³ط® ط¥ظ„ظ‰ ط§ظ„ط­ط§ظپط¸ط©
        function copyToClipboard(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            alert('âœ“ طھظ… ط§ظ„ظ†ط³ط® ط¥ظ„ظ‰ ط§ظ„ط­ط§ظپط¸ط©');
        }
    </script>
</body>
</html>
HTML;
        
        return $html;
    }
}

// طھظ†ظپظٹط° ط§ظ„ط¥ط¹ط¯ط§ط¯
header('Content-Type: text/html; charset=utf-8');
echo runSetup();
