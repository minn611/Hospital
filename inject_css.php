<?php
$dirs = ['bacsi', 'benhnhan', 'yta', 'bacsixn', 'letan'];
$css_links = "\n<!-- Injected Global Styles -->\n<link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">\n<link rel=\"stylesheet\" href=\"../assets/css/style.css\">\n<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css\">\n";

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = scandir($dir);
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) == 'php') {
            $path = $dir . '/' . $file;
            $content = file_get_contents($path);
            
            // Skip the dashboards we already manually fully redesigned
            if ($file == 'index.php' || ($dir == 'letan' && $file == 'thembenhnhan.php')) {
                continue;
            }

            // Check if already injected
            if (strpos($content, 'assets/css/style.css') !== false) {
                continue;
            }

            $injected = false;
            if (strpos($content, '</head>') !== false) {
                $content = str_replace('</head>', $css_links . '</head>', $content);
                file_put_contents($path, $content);
                echo "Injected into $path\n";
                $injected = true;
            } elseif (strpos($content, '<body>') !== false) {
                $content = str_replace('<body>', "<head>$css_links</head>\n<body>", $content);
                file_put_contents($path, $content);
                echo "Injected into $path (created head)\n";
                $injected = true;
            }

            // Add a back button if they don't have one and we injected style
            if ($injected) {
                $back_btn = "\n<div style='padding: 20px;'><a href='index.php' class='btn btn-secondary'><i class='fas fa-arrow-left'></i> Quay lại Dashboard</a></div>\n";
                $content = file_get_contents($path);
                // Insert after body
                $content = preg_replace('/<body[^>]*>/i', '$0' . $back_btn, $content);
                file_put_contents($path, $content);
            }
        }
    }
}
echo "Done.";
?>
