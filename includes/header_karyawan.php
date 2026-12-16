<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . " - Portal Karyawan" : 'Dashboard Karyawan' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #20c997;
            --bg-light: #f4f7f6;
        }

        body { 
            background: var(--bg-light); 
            font-family: 'Inter', sans-serif; 
            overflow-x: hidden;
        }

        /* Container Utama */
        .main-content { 
            margin-left: 260px; /* Sesuai lebar sidebar */
            padding: 40px; 
            min-height: 100vh; 
            transition: all 0.3s ease; 
        }

        /* Komponen Kartu Absen */
        .card-absen { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        }

        .time-display { 
            font-size: 2.5rem; 
            letter-spacing: -1px; 
            font-weight: 700;
        }

        /* Webcam Styling */
        #webcam-container { 
            width: 100%; 
            max-width: 400px; 
            margin: 0 auto; 
            border-radius: 15px; 
            overflow: hidden; 
            background: #000; 
            border: 3px solid #eee; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        #webcam { 
            width: 100%; 
            height: auto; 
            transform: scaleX(-1); /* Mirror effect */
        }

        /* Responsive Breakpoints */
        @media (max-width: 768px) { 
            .main-content { 
                margin-left: 0; 
                padding: 20px; 
            } 
        }

        /* Utility */
        .rounded-pill-lg {
            border-radius: 50px;
            padding-left: 30px;
            padding-right: 30px;
        }
    </style>
</head>
<body>