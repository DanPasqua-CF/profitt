
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">
  <div class="container site-header__inner">
    <a href="./" class="logo" aria-label="Home">
      <img src="<?php echo esc_url(get_theme_file_uri('/img/profitt.jpeg')); ?>" alt="PRO-FITT logo" class="logo__mark logo__image">
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
      <span class="nav-toggle__bar" aria-hidden="true"></span>
      <span class="visually-hidden">Menu</span>
    </button>

    <nav id="primary-nav" class="primary-nav" aria-label="Primary">
      <ul class="primary-nav__list">
        <li class="has-submenu">
          <div class="submenu-head">
            <a href="about/" class="submenu-link">About</a>
            <button class="submenu-toggle" type="button" aria-expanded="false" aria-label="About submenu"></button>
          </div>
          <ul class="submenu">
            <li><a href="about/#history">History</a></li>
            <li><a href="about/#leadership">Leadership</a></li>
            <li><a href="about/#locations">Locations</a></li>
            <li><a href="about/#affiliations">Affiliations</a></li>
          </ul>
        </li>
        <li class="has-submenu">
          <div class="submenu-head">
            <a href="services/" class="submenu-link">Services</a>
            <button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Services submenu"></button>
          </div>
          <ul class="submenu">
            <li><a href="services/#pipe-fabrication">Pipe Fabrication</a></li>
            <li><a href="services/#industrial-construction">Industrial Construction</a></li>
            <li><a href="services/#maintenance">Maintenance</a></li>
            <li><a href="services/#engineering">Engineering</a></li>
            <li><a href="services/#electrical">Electrical</a></li>
            <li><a href="services/#technical-solutions">Technical Solutions</a></li>
          </ul>
        </li>
        <li><a href="industries/">Industries</a></li>
        <li><a href="safety/">Safety</a></li>
        <li><a href="projects/">Projects</a></li>
        <li><a href="news/">News</a></li>
        <li><a href="careers/">Careers</a></li>
        <li class="primary-nav__cta"><a href="contact/" class="btn btn--primary">Get a Quote</a></li>
      </ul>
    </nav>
  </div>
</header>
