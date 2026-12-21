<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medimine Khulna Health Project</title>

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Header Style */
        .header {
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
            color: white;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            position: relative;
            z-index: 10;
        }

        .header span {
            font-size: 12px;
            background: rgba(255,255,255,0.2);
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        /* Container for the Viewer */
        .pdf-wrapper {
            height: calc(100vh - 50px);
            width: 100%;
            background-color: #525659;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Mobile specific adjustments */
        @media (max-width: 600px) {
            .header {
                font-size: 13px;
                padding: 10px;
            }
        }
    </style>

    <script>
        // Disable right-click
        document.addEventListener('contextmenu', event => event.preventDefault());

        // Disable Print, Save, and View Source shortcuts
        document.onkeydown = function(e) {
            if (e.ctrlKey && (e.key === 's' || e.key === 'u' || e.key === 'p' || e.key === 'i' || e.key === 'j')) {
                return false;
            }
            if (e.metaKey && (e.key === 'p' || e.key === 's')) { // For Mac
                return false;
            }
        };
    </script>
<link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"></head>
<body>

    <div class="header">
        <div>Medimine Healthcare Limited (<small>Khulna Integrated Health City Project</small>)</div>
        
    </div>

    <div class="pdf-wrapper">
        <iframe 
            src="https://docs.google.com/viewer?url=<?php echo urlencode(base_url('uploads/khulna_project/Khulna-Hospital-project.pdf')); ?>&embedded=true" 
            allow="fullscreen">
        </iframe>
    </div>

</body>
</html>