**create_أصول-مالية.php**

<?php
// Session validation
if (!isset($_SESSION['mod_slug'])) {
    header('Location: ../login.php');
    exit;
}

// Define mod_slug
$mod_slug = $_SESSION['mod_slug'];

// Define form fields
$form_fields = array(
    'name' => array(
        'label' => 'اسم الأصل المالي',
        'type' => 'text',
        'placeholder' => 'اسم الأصل المالي',
        'required' => true
    ),
    'description' => array(
        'label' => 'وصف الأصل المالي',
        'type' => 'textarea',
        'placeholder' => 'وصف الأصل المالي',
        'required' => false
    ),
    'value' => array(
        'label' => 'قيمة الأصل المالي',
        'type' => 'number',
        'placeholder' => 'قيمة الأصل المالي',
        'required' => true
    ),
    'date' => array(
        'label' => 'تاريخ الأصل المالي',
        'type' => 'date',
        'placeholder' => 'تاريخ الأصل المالي',
        'required' => true
    )
);

// Define form action
$form_action = '../backend/أصول-مالية.php';

// Define form method
$form_method = 'POST';

// Define form success message
$form_success_message = 'تم إضافة الأصل المالي بنجاح';

// Define form error message
$form_error_message = 'حدث خطأ أثناء إضافة الأصل المالي';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة أصل مالي</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="number"] {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="date"] {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            background-color: #04c0f4;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #03a9f4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-2xl text-emerald-600 mb-4">إضافة أصل مالي</h2>
        <form id="create-form" action="<?php echo $form_action; ?>" method="<?php echo $form_method; ?>">
            <?php foreach ($form_fields as $field => $properties) { ?>
                <div class="form-group">
                    <label for="<?php echo $field; ?>"><?php echo $properties['label']; ?></label>
                    <input type="<?php echo $properties['type']; ?>" id="<?php echo $field; ?>" name="<?php echo $field; ?>" placeholder="<?php echo $properties['placeholder']; ?>" required>
                </div>
            <?php } ?>
            <button type="submit" class="btn">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: $(this).attr('method'),
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = '../list_<?php echo $mod_slug; ?>.php';
                        } else {
                            alert('حدث خطأ أثناء إضافة الأصل المالي');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

This code creates a premium Tailwind UI form with all necessary fields based on common attributes for the 'أصول مالية' module. The form uses AJAX to POST the data to the backend script `../backend/أصول-مالية.php`. On success, it redirects back to the list page `../list_<?php echo $mod_slug; ?>.php`.