<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label: <?php echo e($plant->name); ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0; /* a light grey for screen view */
        }

        .label-card {
            width: 85mm;
            height: 55mm;
            box-sizing: border-box;
            border: 1px dashed #ccc;
            padding: 5mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: white;
            position: absolute;
            top: 10mm;
            left: 10mm;
        }

        .label-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            height: 70%;
        }

        .logo {
            width: 30%;
            height: auto;
            object-fit: contain;
        }

        .qr-code {
            width: 65%;
            height: 100%;
            display: flex;
            justify-content: flex-end;
        }
        
        .qr-code svg {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .label-footer {
            text-align: center;
            font-size: 14pt;
            font-weight: 700;
            margin-top: 5mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Print-specific styles */
        @media print {
            body {
                background-color: white;
            }
            .label-card {
                border: none;
                position: static;
                margin: 0;
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="label-card">
        <div class="label-header">
            <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Logo" class="logo">
            <div class="qr-code">
                <?php echo $qrCode; ?>

            </div>
        </div>
        <div class="label-footer">
            <?php echo e($plant->name); ?>

        </div>
    </div>
</body>
</html>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/plants/print.blade.php ENDPATH**/ ?>