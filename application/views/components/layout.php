<!-- application/views/templates/layout.php -->
<!DOCTYPE html>
<html>
<head>
    <title><?php echo isset($title) ? $title : "Aplikasi Point Of Sales"; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; }
        .content { margin-left:220px; padding:20px; }
        .sidebar ul li { margin:10px 0; }
    </style>
</head>
<body>

    <?php $this->load->view('components/sidebar'); ?>
    <?php $this->load->view('components/navbar'); ?>

    <div class="content">
        <?php $this->load->view($view, isset($data) ? $data : []); ?>
    </div>

</body>
</html>
