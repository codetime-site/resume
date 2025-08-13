<!DOCTYPE html>
<html lang="ru">

<head>
    <?php generate_meta_tags($site_info['title'], $site_info['description']); ?>
    <link rel="stylesheet" href="<?php echo $config['css_path']; ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" type="image/png" href="<?php echo $site_info['logo'];?>">
</head>

<body>
    <!-- Шапка сайта -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo $config['base_url']?>">
                    <img src="<?php echo $site_info['logo']?>" alt="">
                    <?php // echo substr($site_info['name'], 0, 4); ?><span><?php// echo substr($site_info['name'], 4); ?></span>
                </a>
            </div>
            <nav class="nav">
                <ul>
                    <?php foreach ($menu_items as $item): ?>
                        <li><a href="<?php echo $item['url']; ?>"
                                class="<?php echo get_active_class($item['url']); ?>"><?php echo $item['name']; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>