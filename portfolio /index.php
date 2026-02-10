<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Website</title>
    <meta author="Nana">
    <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'stylesheet_url' ); ?>" />
    <script src="https://kit.fontawesome.com/18a36ed233.js" crossorigin="anonymous"></script>

</head>
<body>
    <header>
        <a href="#" class="logo">Nana</a>
        <nav>
            <a href="#" class="active">Inici</a>
            <a href="#">Projects</a>
            <a href="#">About Me</a>
            <a href="#">Contact</a>
        </nav>
    </header>
    <section class="home">
        <div class="home-img">
            <img src="<?php echo get_theme_file_uri('img/principal.png'); ?>" />
        </div>
        <div class="home-content">
            <h1>Hi, It's <span>Nana</span></h1>
            <h3 class="typing-text">I'm a <span></span></h3>
            <p>nanabananana nabananananabananananabananananabananana nabananananabananananabananananabananana nabananananabananananabananananabananananabananananabananananabana nananabananananabananananabananananabananananabanana</p>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#"><i class="fa-brands fa-github"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
            <a href="#" class="btn">Hire Me</a>
        </div>
    </section>
    <section>
        <div class="Treballs">
            <h2>Web</h2>
            <ul>
                <li><a href="../../AEA1_02_horari/index.html">Horari</a></li>
                <li><a href="../../AEA2_01_feedly/index.html">Freedy</a></li>
                <li><a href="../../AEA3_03_watchmen/index.html">Watchmen</a></li>
                <li><a href="../../AEA2_04_damas/index.html">Damas</a></li>
                <li><a href="../../AEA3_02_weblock/index2.html">Weblock</a></li>
                <li><a href="../../AEA3_05 _ifpagram/index.html">Ifpagram</a></li>
                <li><a href="../../AEA4_ 01_ photoshop/index.html">Photoshop</a></li>
                <li><a href="../../AEA6_01_floreta/index.html">Floreta</a></li>
                <li><a href="../../AEA3_01_float/index.html">Float</a></li>
            </ul>

        </div>
    </section>
</body>
</html>