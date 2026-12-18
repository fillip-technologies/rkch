<!DOCTYPE html>
<html lang="en">

<head>
  
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
rel="stylesheet"/>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
rel="stylesheet"/>
<!-- MDB -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css"
rel="stylesheet"/>
  <!-- page title-->
  <meta charset="utf-8">
  
   <title><?= isset($pageTitle) ? $pageTitle : "" ?></title>
    <meta name="description" content="<?= isset($pageDescription) ? $pageDescription : "" ?>">
    
        <meta http-equiv="x-ua-compatible" content="ie=edge">
   
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="keywords" content="Patna Pulmonologist | Patna Pulmonologist,pulmonologist for asthma,pulmonologist doctor means,a pulmonologist specialist, a pulmonologist near me,pulmonologist in Patna" />
   
    <meta name="author" content="Patna Pulmonologist" />
    <meta name="robots" content="index, follow" />
    <meta name="geo.region" content="IN-BR" />
    <meta name="geo.placename" content="patna" />
    <meta name="geo.position" content="51.421026, -1.345245" />
    <meta name="ICBM" content="51.421026, -1.345245" />
<?php
    // A page may set $canonicalUrl, $ogTitle, $ogDescription, $ogImage and $ogType
    // before including this file (the blog does). Other pages keep these defaults.
    $headCanonical = isset($canonicalUrl) ? $canonicalUrl : 'https://rkchpatna.com/';
    $headOgUrl     = isset($canonicalUrl) ? $canonicalUrl : 'https://www.rkchpatna.com/';
    $headOgTitle   = isset($ogTitle) ? $ogTitle : 'Patna Pulmonologist';
    $headOgType    = isset($ogType) ? $ogType : 'website';
    $headOgImage   = !empty($ogImage) ? $ogImage : 'https://rkchpatna.com/images/pic1.jpg';
    $headOgDesc    = isset($ogDescription) ? $ogDescription : 'Patna Pulmonologist, Best pulmonologist in Patna , Lungs Specialist in Patna, Top Pulmonologist in Patna. Dr. Sudhir Kumar Best pulmonologist in Delhi.';
    $headTwDesc    = isset($ogDescription) ? $ogDescription : 'Patna Pulmonologist, Best pulmonologist in Patna, Lungs Specialist in Patna, Top Pulmonologist in Patna. Dr. Sudhir Kumar Best pulmonologist in Patna.';
    $headEsc = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8', false); };
    ?>
    <meta property="og:title" content="<?= $headEsc($headOgTitle) ?>">
    <meta property="og:site_name" content="www.rkchpatna.com">
    <meta property="og:url" content="<?= $headEsc($headOgUrl) ?>">
    <meta property="og:description" content="<?= $headEsc($headOgDesc) ?>">
    <meta property="og:type" content="<?= $headEsc($headOgType) ?>">
    <meta property="og:image" content="<?= $headEsc($headOgImage) ?>">
    <meta name="twitter:card" content="<?= !empty($ogImage) ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:site" content="Patna Pulmonologist">
    <meta name="twitter:image" content="<?= $headEsc($headOgImage) ?>">
    <meta name="twitter:title" content="<?= $headEsc($headOgTitle) ?>">
    <meta name="twitter:description" content="<?= $headEsc($headTwDesc) ?>">
    <meta name="google-site-verification" content="-_rhf2lF9NmgiXvF6nRogMvs7JDDXQwG4fB_aPeD75w" />
    <link rel="canonical" href="<?= $headEsc($headCanonical) ?>">
    <meta name="author" content="rkchpatna" />
    <meta name="copyright" content="https/rkchpatna.com" />
    <meta name="robots" content="index, follow" />
    <meta name="allow-search" content="yes" />
    <meta name="revisit-after" content="daily" />
    <meta name="distribution" content="global" />
    <meta name="expires" content="never" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php define('BASE_URL', 'https://www.rkchpatna.com/'); ?>
    
    
     
    
     <!--start theme style -->
  <link rel="stylesheet" href="css/animate.css" media="screen" />
  <link rel="stylesheet" href="css/bootstrap.min.css" media="screen" />
  <link rel="stylesheet" href="css/font-awesome.css" media="screen" />
  <link rel="stylesheet" href="css/fonts.css" media="screen" />
  <link rel="stylesheet" href="css/owl.carousel.min.css" media="screen" />
  <link rel="stylesheet" href="css/owl.theme.default.min.css" media="screen" />
  <link rel="stylesheet" href="css/jquery.bxslider.css" media="screen" />
  <link rel="stylesheet" href="css/style.css" media="screen" />
  <link rel="stylesheet" id="theme-color" type="text/css" href="#" />
  
  <!-- favicon links -->
  <!--<link rel="icon" type="image/png" href="images/favicon.png" />-->
  <!--<link rel="icon" href="https://rkchpatna.com/images/favicon.png" type="image/png">-->


<!-- Favicon links -->
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>favicon-32x32.png">
<link rel="icon" href="/favicon.png" sizes="32x32" type="image/png">


<!-- Favicons -->
  <!--<link rel="icon" type="image/x-icon" href="favicon.ico">-->
  <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <!--<link rel="icon" type="image/png" sizes="192x192" href="android-chrome-192x192.png">-->
    <!--<link rel="icon" type="image/png" sizes="512x512" href="android-chrome-512x512.png">-->
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
    <link rel="manifest" href="site.webmanifest">



  <script type="text/javascript">
    (function (i, s, o, g, r, a, m) {
      i['GoogleAnalyticsObject'] = r; i[r] = i[r] || function () {
        (i[r].q = i[r].q || []).push(arguments)
      }, i[r].l = 1 * new Date(); a = s.createElement(o),
        m = s.getElementsByTagName(o)[0]; a.async = 1; a.src = g; m.parentNode.insertBefore(a, m)
    })(window, document, 'script', '../../../../www.google-analytics.com/analytics.js', 'ga');

    ga('create', 'UA-35935151-8', 'auto');
    ga('send', 'pageview');

  </script>
  
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-4B326ZERG8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-4B326ZERG8');
</script>

<!-- Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "rkchpatna",
  "url": "https://www.rkchpatna.com/",
  "logo": "https://www.rkchpatna.com/images/rkch-logo.png",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "9204065612",
    "contactType": "customer service",
    "areaServed": "IN",
    "availableLanguage": ["en","Hindi"]
  },
  "sameAs": [
    "https://www.facebook.com/RamKrishnaChestHospital",
    "https://www.instagram.com/ramkrishnachesthospitalpatna/?igsh=NW5uOTg3OWY5bXEw",
    "https://www.youtube.com/@ramkrishnachesthospital777/videos"
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "rkchpatna",
  "image": "https://www.rkchpatna.com/images/rkch-logo.png",
  "@id": "",
  "url": "https://www.rkchpatna.com/",
  "telephone": "9204065612",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "New Bypass Main Road, 500 Yards East from Mithapur Bus Stand More(Sipara Pull) , 200 Yards West from Ramkrishna Nagar,",
    "addressLocality": "Patna",
    "postalCode": "800020",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 25.58510508227476,
    "longitude": 85.13986778040177
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday"
    ],
    "opens": "09:00",
    "closes": "19:00"
  },
  "sameAs": [
    "https://www.facebook.com/RamKrishnaChestHospital",
    "https://www.instagram.com/ramkrishnachesthospitalpatna/?igsh=NW5uOTg3OWY5bXEw",
    "https://www.youtube.com/@ramkrishnachesthospital777/videos"
  ]
}
</script>
<?php if (!empty($extraHead)) { echo $extraHead; } ?>

</head>

<body>

  <!--header start-->
  <div class="header">
    <div class="container">
      <div class="row bg-gredient">
        <div class="col-lg-9 col-md-12 col-sm-12 ">
          <div class="hlc_topheader_textleft  rounded text-white text-center mt-2 d-flex align-item-end
          flex-column justify-content-center p-1">
            <p class="pt-2"><b>खर्राटा, दमा, टी.बी., निमोनिया, ILD, फेफड़ा सिकुडन, फेफड़ा कैंसर, साँस, छाती एवं फेफड़ा रोगों का अस्पताल</b></p>
          </div>
        </div>
        <div class="col-lg-3 col-md-12 col-sm-12">
          <div class="hlc_topheader_textright p-1">
            <p><i class="fa fa-volume-control-phone" aria-hidden="true"></i>+91-9204065612, <br> +91-7061387191</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <header class="sticky">
       <nav class="navbar navbar-expand-lg  bg-body">
          <div class="container-fluid">
             <a href="index.php"> 
               <img src="images/rkch-logo.png" class="img-fluid head-logo" alt="Chest Hospital in Patna">
             </a>
             <button data-mdb-button-init class="navbar-toggler px-0" type="button" data-mdb-collapse-init
                  data-mdb-target="#rkch" aria-controls="rkch" aria-expanded="false"
                  aria-label="Toggle navigation">
                  <i class="fas fa-bars"></i>
             </button> 
             <div class="collapse navbar-collapse" id="rkch">
              <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                <li class="nav-item active">
                  <a href="index.php" class="active  nav-link">Home</a>
                </li>
                <li class="nav-item active">
                  <a href="about.php" class=" nav-link">About Us</a>
                </li>
                <!-- <li class="nav-item active">
                  <a href="facilities.php" class=" nav-link">Our Facilities</a>
                </li> -->
                <!-- <li class="nav-item dropdown dropdown-hover">
                    <a  data-mdb-dropdown-init class="nav-link dropdown-toggle"
                    id="navbarDropdownMenuLink" role="button" aria-expanded="false">Our Facilities</a>
                  <ul class="dropdown-menu dropdown-first" aria-labelledby="navbarDropdownMenuLink">
                    <li><a href="Minor-OT.php" class="dropdown-item">Minor O.T</a></li>
                    <li><a href="respiratory-ICU.php" class="dropdown-item">Respiratory ICU</a></li>
                    <li><a href="diagnostic-services.php" class="dropdown-item">Diagnostic Services</a></li>
                  </ul>
                </li> -->
                <!-- dropdown -->
                <li class="nav-item dropdown dropdown-hover">
                        <a data-mdb-dropdown-init class="nav-link dropdown-toggle"
                        id="navbarDropdownMenuLink" role="button" aria-expanded="false" href="comming.php">Our Facilities</a>
                        <ul class="dropdown-menu dropdown-first" aria-labelledby="navbarDropdownMenuLink">
                          <li>
                            <a href="Minor-OT.php" class="dropdown-item">Minor O.T</a>
                          </li>
                          
                          <li>
                             <a href="respiratory-ICU.php" class="dropdown-item">Respiratory ICU</a>
                          </li>
                          <li>
                            <a class="dropdown-item dropdown-hover" href="#">
                              Diagnostic Services &raquo;
                            </a>
                            <ul class="dropdown-menu dropdown-submenu">
                            <li>
                                <a class="dropdown-item" href="pulmonary.php"> Pulmonary FT Lab</a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="sleep-lab.php">Sleep Lab</a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="in-house-biochemistry.php">In-house Biochemistry & Haematology Lab</a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="video-bronchoscopy .php">Video bronchoscopy </a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="fibre-optic-bronchoscopy.php">Fiberoptic Bronchoscopy </a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="fot.php">FOT (Airway Oscillometry Test) </a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="feno.php">FENO (Forced Expiratory Nitric Oxide)</a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="dlco.php">DLCO </a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="walk-test.php"> 6-minute Walk Test</a>
                              </li> 
                              <li>
                                <a class="dropdown-item" href="chest-radiology.php">chest radiology</a>
                              </li> 
                              <li>
                                <a class="dropdown-item" href="cardiography.php">Echocardiography </a>
                              </li> 
                            </ul>
                          </li>
                          <li>
                             <a href="chest-physiotherapy.php" class="dropdown-item">Chest Physiotherapy Unit</a>
                          </li>
                          <li>
                             <a href="diet-advice.php" class="dropdown-item">Free Diet Advice by qualified Dietician</a>
                          </li>
                          <li>
                             <a href="training-and-counselling.php" class="dropdown-item">⁠Free training and Counselling Services</a>
                          </li>
                        </ul>
                      </li>
            
                <!-- <li class="nav-item dropdown dropdown-hover">
                   <a data-mdb-dropdown-init class="nav-link dropdown-toggle"
                   id="navbarDropdownMenuLink" role="button" aria-expanded="false"> Specialities</a>
                  <ul class="dropdown-menu dropdown-first" aria-labelledby="navbarDropdownMenuLink">
                    <li><a href="asthma.php" class="dropdown-item">Asthma</a></li>
                    <li><a href="pneumonia.php" class="dropdown-item">Pneumonia</a></li>
                    <li><a href="tuberculosis.php" class="dropdown-item">Tuberculosis</a></li>
                    <li><a href="chronic_obstructive_pulmonary_disease.php" class="dropdown-item">Chronic obstructive pulmonary disease (COPD)</a></li>
                    <li><a href="obstructive_sleep.php" class="dropdown-item">Obstructive Sleep Apnea Syndrome</a></li>
                    <li><a href="interstitial-lung-disease.php" class="dropdown-item">Interstitial Lung Disease</a></li>
                    <li><a href="lung-cancer.php" class="dropdown-item">Lung cancer</a></li>
                  </ul>
                </li> -->
                <!--  -->

                <!--<li class="nav-item active">-->
                <!--  <a href="patient_testimonials.php" class=" nav-link"> Patient Info</a>-->
                <!--</li>-->
                
                <li class="nav-item active">
                  <a href="doctor.php" class=" nav-link"> Doctor Info</a>
                </li>
                <!-- <li class="nav-item dropdown dropdown-hover">
                   <a data-mdb-dropdown-init class="nav-link dropdown-toggle"
                    id="navbarDropdownMenuLink" role="button" aria-expanded="false"> Patient Info</a>
                  <ul class="dropdown-menu dropdown-first" aria-labelledby="navbarDropdownMenuLink">
                    <li><a href="patient_testimonials.php" class=" dropdown-item">Patient Testimonials</a></li>
                    <li><a href="faqs.php" class=" dropdown-item">FAQs</a></li>
                    <li><a href="opd.php" class=" dropdown-item">OPD </a></li>
                    <li><a href="#" class=" dropdown-item"> Infrastructure and Equipment </a></li>
                  </ul> -->
                </li>
                <li class="nav-item dropdown dropdown-hover">
                    <a data-mdb-dropdown-init class="nav-link dropdown-toggle"
                    id="navbarDropdownMenuLink" role="button" aria-expanded="false">Conditions We Treat</a>
                  <ul class="dropdown-menu dropdown-first" aria-labelledby="navbarDropdownMenuLink">
                    <li><a href="cough.php" class="dropdown-item">Cough</a></li>
                    <li><a href="chest-pain.php" class="dropdown-item">⁠Chest pain</a></li>
                    <li><a href="breathing-problems.php" class="dropdown-item">⁠Breathing problems</a></li>
                    <li><a href="asthma.php" class=" dropdown-item">Asthma</a></li>
                    <li><a href="chronic_obstructive_pulmonary_disease.php" class=" dropdown-item">COPD</a></li>
                    <li><a href="lung-cancer.php" class="dropdown-item">Lung Cancer</a></li>
                    <li><a href="pneumonia.php" class="dropdown-item">Pneumonia</a></li>
                    <li><a href="tuberculosis.php" class="dropdown-item">Tuberculosis</a></li>
                    <li><a href="obstructive_sleep.php" class="dropdown-item">Obstructive Sleep Apnea Syndrome</a></li>
                    <li><a href="interstitial-lung-disease.php" class="dropdown-item">Interstitial Lung Disease</a></li>
                  </ul>
                </li>
                  <li><a href="
editorial-board-members.php" class=" nav-link">Editorial Board Members</a></li>
                   <li><a href="blog.php" class=" nav-link">Respiratory Journal</a></li>
                <li><a href="gallery.php" class=" nav-link">Gallery</a></li>
                <li><a href="contact.php" class=" nav-link">Contact Us</a></li>
              </ul>
             </div>
          </div>
       </nav>
  </header>
  <!--header end---->