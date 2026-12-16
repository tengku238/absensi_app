<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --manager-dark: #2c3e50; --manager-blue: #3498db; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        
        /* Sidebar Styling (Tetap diletakkan di sini atau di file CSS terpisah) */
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #fff; border-right: 1px solid #e0e0e0; z-index: 100; }
        .sidebar-brand { padding: 25px; background: var(--manager-dark); color: #fff; text-align: center; font-weight: 700; letter-spacing: 1px; }
        .nav-link { color: #5a6a85; padding: 15px 25px; border-left: 4px solid transparent; transition: 0.3s; font-size: 0.95rem; }
        .nav-link:hover, .nav-link.active { background: #f0f7ff; color: var(--manager-blue); border-left-color: var(--manager-blue); }
        
        
        /* Layout Styling */
        .main { margin-left: var(--sidebar-width); padding: 30px; }
        .card-stat { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: #fff; transition: 0.3s; position: relative; overflow: hidden; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-bg { position: absolute; right: 20px; bottom: 15px; font-size: 3rem; opacity: 0.15; }
        .stat-link { text-decoration: none; color: inherit; }
    </style>
</head>
<body>