<?php
// Define menu array before using it
$menuleft = array(
    array(
        "icon" => "bi bi-border-all",
        "title" => "List"
    ),
    array(
        "icon" => "bi bi-border-all",
        "title" => "List"
    ),
    array(
        "icon" => "bi bi-border-all",
        "title" => "List"
    ),
    array(
        "icon" => "bi bi-border-all",
        "title" => "List"
    ),
    array(
        "icon" => "bi bi-border-all",
        "title" => "List"
    )
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<style>
    div {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        overflow: hidden;
    }

    .menu {
        background-color: blueviolet;
        width: 10%;
        float: left;
        padding: 10px;
    }

    i,
    a {
        font-size: 32px;
        color: white;
        text-decoration: none;
    }

    ul {
        padding: 0;
    }

    ul li {
        text-decoration: none;
        list-style-type: none;
        margin-bottom: 10px;
    }
</style>

<body>
    <div class="menu">
        <ul>
            <?php foreach ($menuleft as $val) { ?>
                <li>
                    <a href="#">
                        <i class="<?php echo $val['icon']; ?>"></i>
                        <?php echo $val['title']; ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>
