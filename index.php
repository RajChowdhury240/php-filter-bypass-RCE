<?php

$output = "";
$debug_msg = "";
$initial_code = "echo 'Hello, Hacker!';";

if (isset($_POST['code'])) {
    $code = $_POST['code'];
    $initial_code = $code;

    // THE FILTER
    // Blocking dangerous PHP functions to prevent RCE.
    // NOTE: 'bash' is NOT blacklisted, but you need a way to invoke it!
    $blacklist = [
        'system', 'exec', 'shell_exec', 'passthru', 
        'popen', 'proc_open', 'pcntl_exec', 'eval', 
        'assert', '`' // blocking backticks
    ];
    
    $detected = false;
    foreach ($blacklist as $bad_word) {
        if (stripos($code, $bad_word) !== false) {
            $detected = true;
            $debug_msg = " [!] Security Alert: Dangerous function '$bad_word' is not allowed.";
            break;
        }
    }

    if (!$detected) {
        ob_start();
        try {
            eval($code);
        } catch (Throwable $e) {
            echo "Runtime Error: " . $e->getMessage();
        }
        $output = ob_get_clean();
    } else {
        $output = "Execution blocked by Security Sandbox.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Playground | Secure Environment</title>
    <style>
        :root {
            --bg-color: #1e1e1e;
            --sidebar-bg: #252526;
            --editor-bg: #1e1e1e;
            --output-bg: #000000;
            --text-color: #d4d4d4;
            --accent-color: #007acc;
            --btn-hover: #0062a3;
            --border-color: #3e3e42;
            --keyword: #569cd6;
            --string: #ce9178;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        header {
            background-color: #333333;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .brand {
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .badge {
            background-color: #4CAF50;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .main-container {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .editor-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border-color);
            position: relative;
        }

        .editor-header {
            background-color: var(--sidebar-bg);
            padding: 8px 15px;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border-color);
            color: #969696;
        }

        textarea {
            flex: 1;
            background-color: var(--editor-bg);
            color: var(--text-color);
            border: none;
            padding: 20px;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 14px;
            resize: none;
            line-height: 1.5;
            outline: none;
        }

        .output-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: #1e1e1e;
        }

        .output-header {
            background-color: var(--sidebar-bg);
            padding: 8px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .output-title {
            font-size: 0.9rem;
            color: #969696;
            text-transform: uppercase;
        }

        .console {
            flex: 1;
            background-color: var(--output-bg);
            padding: 15px;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 13px;
            color: #cccccc;
            overflow-y: auto;
            white-space: pre-wrap;
        }

        .console-error {
            color: #f48771;
            margin-bottom: 10px;
        }

        button {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 20px;
            font-size: 0.9rem;
            cursor: pointer;
            border-radius: 2px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        button:hover {
            background-color: var(--btn-hover);
        }

        .play-icon {
            width: 0; 
            height: 0; 
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            border-left: 8px solid white;
        }

    </style>
</head>
<body>

<header>
    <div class="brand">
        <span>PHP Sandbox</span>
        <span class="badge">Safe Mode On</span>
    </div>
    <div style="font-size: 0.8rem; color: #888;">
        Flag located at: ./flag.txt
    </div>
</header>

<form method="POST" class="main-container">
    <div class="editor-container">
        <div class="editor-header">
            main.php
        </div>
        <textarea name="code" spellcheck="false"><?php echo htmlspecialchars($initial_code); ?></textarea>
    </div>

    <div class="output-container">
        <div class="output-header">
            <span class="output-title">Terminal Output</span>
            <button type="submit">
                <div class="play-icon"></div> Run Code
            </button>
        </div>
        <div class="console">
            <?php 
                if ($debug_msg) {
                    echo "<div class='console-error'>" . htmlspecialchars($debug_msg) . "</div>";
                    echo "<div class='console-error'>Execution Halted.</div>";
                } elseif ($output !== "") {
                    echo htmlspecialchars($output);
                } else {
                    echo "<span style='color: #666;'>Ready to execute...</span>";
                }
            ?>
        </div>
    </div>
</form>

</body>
</html>
