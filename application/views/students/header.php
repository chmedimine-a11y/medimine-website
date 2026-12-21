<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHIP Student Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --ship-blue: #3399ff; /* Your #39f Color */
            --ship-dark: #2c3e50;
            --bg-light: #f4f7f6;
        }

        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-light); overflow-x: hidden; }

        .wrapper { display: flex; width: 100%; align-items: stretch; }

        /* Sidebar Styling */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: var(--ship-dark);
            color: #fff;
            transition: all 0.3s ease;
            min-height: 100vh;
            z-index: 999;
        }

        #sidebar.active { margin-left: -250px; }

        #sidebar .sidebar-header { padding: 20px; background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.05); }

        #sidebar ul.components { padding: 20px 0; }
        #sidebar ul li a { padding: 12px 20px; font-size: 1.1em; display: block; color: rgba(255,255,255,0.7); text-decoration: none; transition: 0.3s; }
        #sidebar ul li a:hover { color: #fff; background: var(--ship-blue); }
        #sidebar ul li.active > a { color: #fff; background: var(--ship-blue); border-left: 4px solid #fff; }

        /* Content Area */
        #content { width: 100%; transition: all 0.3s; }

        .navbar-custom {
            background: var(--ship-blue);
            color: white;
            padding: 12px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .btn-logout-custom {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 4px;
        }

        .btn-logout-custom:hover { background: #fff; color: var(--ship-blue); }

        /* Mobile View (Responsive) */
        @media (max-width: 768px) {
            #sidebar { margin-left: -250px; position: fixed; }
            #sidebar.active { margin-left: 0; }
            #content { width: 100%; }
        }
    </style>
</head>
<body>
<div class="wrapper">