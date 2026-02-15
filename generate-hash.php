<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
/**
 * Generate BCRYPT Password Hash
 * This file generates secure BCRYPT hashes for user passwords
 * 
 * Usage: 
 * 1. Open this file in browser: http://localhost/SAYMON/generate-hash.php
 * 2. Copy the generated hash
 * 3. Update data/users.json with the hash
 */

// Check if password is provided via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'password' => $password,
        'hash' => $hash,
        'verification' => password_verify($password, $hash)
    ]);
    exit();
}

// Generate default hash for 'admin123'
$defaultPassword = 'admin123';
$defaultHash = password_hash($defaultPassword, PASSWORD_BCRYPT, ['cost' => 12]);
$defaultHashVerify = password_verify($defaultPassword, $defaultHash);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طھظˆظ„ظٹط¯ ظƒظ„ظ…ط§طھ ظ…ط±ظˆط± ط¢ظ…ظ†ط© - BCRYPT Hash Generator</title>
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
            margin-bottom: 10px;
            text-align: center;
        }
        
        .description {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-right: 4px solid #667eea;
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
            resize: vertical;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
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
        
        .result {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #27ae60;
            margin-top: 15px;
            display: none;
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
        
        .default-hash {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .default-hash .code-block {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            word-break: break-all;
            margin: 10px 0;
            color: #333;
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
            font-weight: bold;
        }
        
        .error-msg {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ًں”گ ظ…ظˆظ„ط¯ ظƒظ„ظ…ط§طھ ظ…ط±ظˆط± BCRYPT ط§ظ„ط¢ظ…ظ†ط©</h1>
        <p class="description">طھظˆظ„ظٹط¯ ظˆطھط­ظ‚ظ‚ ظ…ظ† ظƒظ„ظ…ط§طھ ط§ظ„ظ…ط±ظˆط± ط§ظ„ظ…ط´ظپط±ط© ط¨ط·ط±ظٹظ‚ط© BCRYPT ط§ظ„ط¢ظ…ظ†ط©</p>
        
        <!-- ط§ظ„ظ‚ط³ظ… ط§ظ„ط£ظˆظ„: ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ط§ظ„ط§ظپطھط±ط§ط¶ظٹط© -->
        <div class="section">
            <h2>ًں“‹ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ط§ظ„ط§ظپطھط±ط§ط¶ظٹط© (admin123)</h2>
            
            <div class="default-hash">
                <p><strong>ظ„ظ„ظ…ط³طھط®ط¯ظ…: </strong><code>admin</code></p>
                <p><strong>ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±: </strong><code>admin123</code></p>
                <p><strong>Hash BCRYPT:</strong></p>
                <div class="code-block"><?php echo htmlspecialchars($defaultHash); ?></div>
                
                <p><strong>ط§ظ„طھط­ظ‚ظ‚ ظ…ظ† ط§ظ„طµط­ط©:</strong> 
                    <span class="success-msg"><?php echo $defaultHashVerify ? 'âœ“ طµط­ظٹط­' : 'âœ— ط®ط·ط£'; ?></span>
                </p>
                
                <button class="copy-btn" onclick="copyToClipboard('<?php echo addslashes($defaultHash); ?>')">
                    ًں“‹ ظ†ط³ط® ط§ظ„ظ€ Hash
                </button>
            </div>
            
            <div class="instructions">
                <strong>ظƒظٹظپظٹط© ط§ظ„ط§ط³طھط®ط¯ط§ظ…:</strong>
                <ol>
                    <li>ط§ظ†ط³ط® ط§ظ„ظ€ Hash ط£ط¹ظ„ط§ظ‡</li>
                    <li>ط§ظپطھط­ ظ…ظ„ظپ <code>data/users.json</code></li>
                    <li>ط§ط³طھط¨ط¯ظ„ ظ‚ظٹظ…ط© <code>"password"</code> ط¨ظ‡</li>
                    <li>ط§ط­ظپط¸ ط§ظ„ظ…ظ„ظپ</li>
                    <li>ط§ط³طھط®ط¯ظ… ط§ظ„ظ…ط³طھط®ط¯ظ… <strong>admin</strong> ظ…ط¹ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± <strong>admin123</strong></li>
                </ol>
            </div>
        </div>
        
        <!-- ط§ظ„ظ‚ط³ظ… ط§ظ„ط«ط§ظ†ظٹ: طھظˆظ„ظٹط¯ hash ظ…ط®طµطµ -->
        <div class="section">
            <h2>ًں”‘ طھظˆظ„ظٹط¯ Hash ظ„ظƒظ„ظ…ط© ظ…ط±ظˆط± ظ…ط®طµطµط©</h2>
            
            <form id="hashForm">
                <div class="form-group">
                    <label for="customPassword">ط£ط¯ط®ظ„ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ط§ظ„ظ…ط±ط§ط¯ طھط´ظپظٹط±ظ‡ط§:</label>
                    <input type="text" id="customPassword" name="password" placeholder="ط£ط¯ط®ظ„ ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±">
                </div>
                
                <button type="submit" class="btn">طھظˆظ„ظٹط¯ ط§ظ„ظ€ Hash</button>
            </form>
            
            <div id="customResult" class="result">
                <h3 id="resultTitle">âœ“ طھظ… ط§ظ„طھظˆظ„ظٹط¯ ط¨ظ†ط¬ط§ط­</h3>
                <p><strong>ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±:</strong></p>
                <div class="code-block" id="resultPassword"></div>
                <p><strong>Hash BCRYPT:</strong></p>
                <div class="code-block" id="resultHash"></div>
                <p><strong>ط§ظ„طھط­ظ‚ظ‚:</strong> <span id="resultVerification" class="success-msg">âœ“ طµط­ظٹط­</span></p>
                <button class="copy-btn" onclick="copyHashResult()">ًں“‹ ظ†ط³ط® ط§ظ„ظ€ Hash</button>
            </div>
        </div>
        
        <!-- ظ…ط¹ظ„ظˆظ…ط§طھ ط¥ط¶ط§ظپظٹط© -->
        <div class="section">
            <h2>â„¹ï¸ڈ ظ…ط¹ظ„ظˆظ…ط§طھ ظ…ظ‡ظ…ط©</h2>
            <ul style="padding-right: 20px; color: #333; font-size: 13px; line-height: 1.8;">
                <li>BCRYPT ظ‡ظٹ ط£ظ‚ظˆظ‰ ط·ط±ظٹظ‚ط© طھط´ظپظٹط± ظ„ظƒظ„ظ…ط§طھ ط§ظ„ظ…ط±ظˆط±</li>
                <li>ظٹظ…ظƒظ† ط§ظ„طھط­ظ‚ظ‚ ظ…ظ† طµط­ط© ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ط¨ط§ط³طھط®ط¯ط§ظ… <code>password_verify()</code></li>
                <li>ظƒظ„ hash ظٹط­طھظˆظٹ ط¹ظ„ظ‰ ظ…ظ„ط­ (salt) ط¹ط´ظˆط§ط¦ظٹ ظٹط®طھظ„ظپ ظپظٹ ظƒظ„ ظ…ط±ط©</li>
                <li>ظ„ط§ طھط¹ظٹط¯ ط§ط³طھط®ط¯ط§ظ… ظ†ظپط³ ط§ظ„ظ€ HashطŒ ط¨ظ„ ط§ط·ظ„ط¨ hash ط¬ط¯ظٹط¯ ط¯ط§ط¦ظ…ط§ظ‹</li>
                <li>ظٹط¬ط¨ ط­ظپط¸ ط§ظ„ظ€ Hash ظپظٹ ظ‚ط§ط¹ط¯ط© ط§ظ„ط¨ظٹط§ظ†ط§طھ ط£ظˆ ظ…ظ„ظپ JSON</li>
                <li>ظ„ط§ طھظ†ط³ط® ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط± ظ†ظپط³ظ‡ط§ ط¨ظ„ ط§ظ†ط³ط® ط§ظ„ظ€ Hash ظپظ‚ط·</li>
            </ul>
        </div>
    </div>
    
    <script>
        // ظ…ط¹ط§ظ„ط¬ط© ظ†ظ…ظˆط°ط¬ طھظˆظ„ظٹط¯ ط§ظ„ظ€ hash ط§ظ„ظ…ط®طµطµ
        document.getElementById('hashForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('customPassword').value;
            
            if (!password) {
                alert('ط§ظ„ط±ط¬ط§ط، ط¥ط¯ط®ط§ظ„ ظƒظ„ظ…ط© ظ…ط±ظˆط±');
                return;
            }
            
            try {
                const response = await fetch('<?php echo $_SERVER['PHP_SELF']; ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'password=' + encodeURIComponent(password)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('resultPassword').textContent = data.password;
                    document.getElementById('resultHash').textContent = data.hash;
                    document.getElementById('resultVerification').textContent = 
                        data.verification ? 'âœ“ طµط­ظٹط­' : 'âœ— ط®ط·ط£';
                    
                    document.getElementById('resultTitle').textContent = 
                        data.verification ? 'âœ“ طھظ… ط§ظ„طھظˆظ„ظٹط¯ ظˆط§ظ„طھط­ظ‚ظ‚ ط¨ظ†ط¬ط§ط­' : 'âœ— ط­ط¯ط« ط®ط·ط£ ظپظٹ ط§ظ„طھط­ظ‚ظ‚';
                    
                    document.getElementById('customResult').classList.add('show');
                } else {
                    alert('ط­ط¯ط« ط®ط·ط£ ظپظٹ طھظˆظ„ظٹط¯ ط§ظ„ظ€ hash');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('ط®ط·ط£: ' + error.message);
            }
        });
        
        // ظ†ط³ط® ط¥ظ„ظ‰ ط§ظ„ط­ط§ظپط¸ط©
        function copyToClipboard(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            alert('âœ“ طھظ… ط§ظ„ظ†ط³ط® ط¨ظ†ط¬ط§ط­');
        }
        
        function copyHashResult() {
            const hash = document.getElementById('resultHash').textContent;
            copyToClipboard(hash);
        }
    </script>
</body>
</html>
