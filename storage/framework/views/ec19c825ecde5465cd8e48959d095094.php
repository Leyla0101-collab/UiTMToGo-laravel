<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .order-content {
            background-color: #f1f1f1;
            border-left: 5px solid
                <?php echo e($themeColor); ?>

            ;
            padding: 15px;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            background-color: #f1f1f1;
            color: #555;
        }

        .footer a {
            color:
                <?php echo e($themeColor); ?>

            ;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="order-content">
            <?php echo $content; ?>

        </div>

        <div class="footer">
            <?php echo e(config('app.name')); ?>

        </div>
    </div>
</body>

</html><?php /**PATH C:\Users\norla\Downloads\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/emails/sendmail.blade.php ENDPATH**/ ?>