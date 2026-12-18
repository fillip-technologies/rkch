<?php

$pageTitle = "Editorial Board Members | Ramkrishna Chest Hospital";
$pageDescription = "Meet the Editorial Board Members of Ramkrishna Chest Hospital, Patna.";

include 'header.php';

?>

<style>

/* =========================================================
   EDITORIAL BOARD PAGE
   ========================================================= */

.editorial-board-section {
    padding: 70px 0;
    background: #ffffff;
}


/* =========================================================
   ACADEMIC & EDITORIAL CONTRIBUTIONS
   ========================================================= */

.academic-editorial-section {
    padding: 65px 0 20px;
    background: #ffffff;
}

.academic-editorial-intro {
    max-width: 900px;
    margin: 0 auto 40px;
    text-align: center;
}

.academic-editorial-intro .hs_heading {
    margin-bottom: 18px;
}

.academic-editorial-intro p {
    max-width: 850px;
    margin: 0 auto;
    color: #666;
    font-size: 16px;
    line-height: 1.8;
}


/* Journal information */

.journal-info-box {
    max-width: 1000px;
    margin: 0 auto;
    padding: 28px 32px;
    background: #f8f9fb;
    border-left: 4px solid #d9534f;
}

.journal-info-box h2 {
    margin: 0 0 12px;
    color: #222;
    font-size: 24px;
    font-weight: 600;
}

.journal-info-box p {
    margin: 0;
    color: #666;
    font-size: 15px;
    line-height: 1.7;
}


/* =========================================================
   EDITORIAL BOARD HEADER
   ========================================================= */

.editorial-board-header {
    text-align: center;
    margin-bottom: 50px;
}

.editorial-board-header .hs_heading {
    margin-bottom: 15px;
}

.editorial-board-header p {
    max-width: 750px;
    margin: 0 auto;
    color: #666;
    font-size: 16px;
    line-height: 1.8;
}


/* =========================================================
   MEMBER CARD
   ========================================================= */

.editorial-member-card {
    height: 100%;
    display: flex;
    background: #ffffff;
    border: 1px solid #e6e6e6;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

.editorial-member-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
}


/* =========================================================
   MEMBER IMAGE
   ========================================================= */

.editorial-member-image {
    width: 190px;
    min-width: 190px;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.editorial-member-image img {
    width: 100%;
    height: 100%;
    min-height: 250px;
    object-fit: cover;
    display: block;
}


/* =========================================================
   MEMBER CONTENT
   ========================================================= */

.editorial-member-content {
    padding: 28px;
    flex: 1;
}

.editorial-member-content h3 {
    margin: 0 0 12px;
    font-size: 22px;
    line-height: 1.35;
    font-weight: 600;
    color: #222;
}

.editorial-member-line {
    width: 45px;
    height: 3px;
    background: #d9534f;
    margin-bottom: 18px;
}

.editorial-member-content p {
    margin: 0 0 8px;
    color: #555;
    font-size: 15px;
    line-height: 1.65;
}

.editorial-member-content .member-designation {
    color: #222;
    font-weight: 600;
}

.editorial-member-content .member-email {
    margin-top: 18px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    word-break: break-word;
}

.editorial-member-content .member-email i {
    color: #d9534f;
    margin-top: 4px;
    flex-shrink: 0;
}

.editorial-member-content .member-email a {
    color: #555;
    text-decoration: none;
    transition: color 0.3s ease;
}

.editorial-member-content .member-email a:hover {
    color: #d9534f;
}


/* =========================================================
   JOURNAL PUBLISHER
   ========================================================= */

.journal-publisher-section {
    padding: 20px 0 70px;
}

.journal-publisher-box {
    background: #f8f9fb;
    padding: 35px;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
}

.journal-publisher-box h2 {
    margin-bottom: 20px;
    color: #222;
    font-size: 25px;
    font-weight: 600;
}

.journal-publisher-box p {
    margin-bottom: 7px;
    color: #555;
    font-size: 16px;
    line-height: 1.7;
}

.journal-publisher-box .publisher-name {
    font-weight: 600;
    color: #222;
    margin-bottom: 15px;
}

.journal-visit {
    margin-top: 22px;
}

.journal-visit a {
    display: inline-block;
    padding: 11px 22px;
    background: #d9534f;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.journal-visit a:hover {
    background: #c9302c;
    color: #fff;
}


/* =========================================================
   CONTACT SECTION
   ========================================================= */

.editorial-contact-section {
    padding: 50px 0 70px;
}

.editorial-contact-section .row {
    align-items: stretch;
}


/* =========================================================
   CONTACT FORM
   ========================================================= */

.editorial-contact-form {
    height: 100%;
}

.editorial-contact-form .hs_heading {
    margin-bottom: 25px;
}


/* =========================================================
   RIGHT CONTACT CARD
   ========================================================= */

.editorial-contact-section .contact-column {
    display: flex;
}

.editorial-contact-card {
    width: 100%;
    height: 100%;
    background: #f8f9fb;
    border-top: 3px solid #12b886;
    border-bottom: 3px solid #12b886;
    padding: 35px 32px 30px;
    box-sizing: border-box;
}


/* Contact heading */

.editorial-contact-card .hs_heading {
    margin: 0 0 28px;
    padding: 0 0 12px;
    font-size: 24px;
    color: #0878f9;
    position: relative;
}

.editorial-contact-card .hs_heading:after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 58px;
    height: 2px;
    background: #9aa7b2;
}


/* =========================================================
   CONTACT DETAILS
   ========================================================= */

.editorial-contact-card .hs_contact {
    margin: 0;
    padding: 0;
}

.editorial-contact-card .hs_contact ul {
    margin: 0;
    padding: 0;
    list-style: none;
}

.editorial-contact-card .hs_contact ul li {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    margin: 0 0 22px;
    padding: 0 0 25px;
    border-bottom: 1px solid #e1e1e1;
}

.editorial-contact-card .hs_contact ul li:last-child {
    margin-bottom: 0;
}


/* Contact icons */

.editorial-contact-card .hs_contact ul li > i {
    width: 46px;
    min-width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0878f9;
    color: #ffffff;
    font-size: 21px;
    margin: 0;
}


/* Contact text */

.editorial-contact-card .hs_contact ul li p {
    flex: 1;
    margin: 0 0 5px;
    padding: 0;
    color: #666;
    font-size: 14px;
    line-height: 1.7;
}

.editorial-contact-card .hs_contact ul li p:last-child {
    margin-bottom: 0;
}


/* Phone */

.editorial-contact-card .phone-numbers {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.editorial-contact-card .phone-numbers p {
    margin: 0 !important;
}


/* =========================================================
   SOCIAL ICONS
   ========================================================= */

.editorial-contact-card .hs_contact_social {
    margin-top: 30px;
    padding: 0;
}

.editorial-contact-card .hs_profile_social {
    margin: 0;
    padding: 0;
}

.editorial-contact-card .hs_profile_social ul {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.editorial-contact-card .hs_profile_social ul li {
    margin: 0;
    padding: 0;
}

.editorial-contact-card .hs_profile_social ul li a {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #aebdc8;
    color: #7190a3;
    background: transparent;
    text-decoration: none;
    transition: all 0.3s ease;
}

.editorial-contact-card .hs_profile_social ul li a:hover {
    background: #0878f9;
    border-color: #0878f9;
    color: #ffffff;
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 991px) {

    .editorial-board-section {
        padding: 55px 0;
    }

    .academic-editorial-section {
        padding-top: 50px;
    }

    .editorial-member-card {
        display: block;
    }

    .editorial-member-image {
        width: 100%;
        min-width: 100%;
        height: 280px;
    }

    .editorial-member-image img {
        height: 280px;
        min-height: 280px;
        object-fit: contain;
    }

    .editorial-contact-section .contact-column {
        margin-top: 35px;
    }

    .editorial-contact-card {
        height: auto;
        padding: 30px 25px;
    }

}


@media (max-width: 767px) {

    .editorial-board-section {
        padding: 45px 0;
    }

    .academic-editorial-section {
        padding: 45px 0 10px;
    }

    .academic-editorial-intro {
        margin-bottom: 30px;
    }

    .academic-editorial-intro p {
        font-size: 14px;
    }

    .journal-info-box {
        padding: 25px 20px;
    }

    .journal-info-box h2 {
        font-size: 21px;
    }

    .journal-info-box p {
        font-size: 14px;
    }

    .editorial-board-header {
        margin-bottom: 35px;
    }

    .editorial-board-header p {
        font-size: 14px;
    }

    .editorial-member-image {
        height: 260px;
    }

    .editorial-member-image img {
        height: 260px;
        min-height: 260px;
    }

    .editorial-member-content {
        padding: 22px;
    }

    .editorial-member-content h3 {
        font-size: 20px;
    }

    .editorial-member-content p {
        font-size: 14px;
    }

    .journal-publisher-box {
        padding: 25px 20px;
    }

    .journal-publisher-box h2 {
        font-size: 21px;
    }

    .journal-publisher-box p {
        font-size: 14px;
    }

}


@media (max-width: 575px) {

    .editorial-contact-card {
        padding: 25px 20px;
    }

    .editorial-contact-card .hs_heading {
        font-size: 22px;
    }

    .editorial-contact-card .hs_contact ul li {
        gap: 14px;
    }

    .editorial-contact-card .hs_contact ul li > i {
        width: 42px;
        min-width: 42px;
        height: 42px;
        font-size: 18px;
    }

    .editorial-contact-card .hs_contact ul li p {
        font-size: 13px;
    }

}


@media (max-width: 480px) {

    .editorial-member-image {
        height: 230px;
    }

    .editorial-member-image img {
        height: 230px;
        min-height: 230px;
    }

    .editorial-member-content {
        padding: 20px;
    }

    .editorial-member-content h3 {
        font-size: 19px;
    }

    .editorial-member-content .member-email {
        font-size: 13px;
    }

}

</style>


<!-- =========================================================
     PAGE TITLE / BREADCRUMB
     ========================================================= -->

<div class="hs_page_title">

    <div class="container">

        <h3>Editorial Board Members</h3>

        <ul>

            <li>
                <a href="index.php">
                    Home
                </a>
            </li>

            <li>
                <a href="editorial-board.php">
                    Editorial Board Members
                </a>
            </li>

        </ul>

    </div>

</div>



<!-- =========================================================
     ACADEMIC & EDITORIAL CONTRIBUTIONS
     ========================================================= -->

<section class="academic-editorial-section">

    <div class="container">

        <div class="academic-editorial-intro">

            <h1 class="hs_heading">
                Academic &amp; Editorial Contributions
            </h1>

            <p>
                Senior doctors associated with Ramkrishna Chest Hospital,
                Patna contribute to academic publishing and respiratory
                medicine as members of the Editorial Board of
                Breath and Beyond Respiratory Journal, an open-access,
                peer-reviewed scientific journal in respiratory medicine
                and allied health sciences.
            </p>

        </div>


        <div class="journal-info-box">

            <h2>
                Editorial Board Members - Breath and Beyond Respiratory Journal
            </h2>

            <p>
                Senior medical professionals associated with Ramkrishna
                Chest Hospital, Patna contribute their expertise to
                academic publishing and respiratory medicine through
                the journal's Editorial Board.
            </p>

        </div>

    </div>

</section>



<!-- =========================================================
     EDITORIAL BOARD MEMBERS
     ========================================================= -->

<section class="editorial-board-section">

    <div class="container">

        <div class="editorial-board-header">

            <h1 class="hs_heading">
                Editorial Board Members
            </h1>

            <p>
                Meet the distinguished medical professionals serving on
                the Editorial Board of Breath and Beyond Respiratory Journal.
            </p>

        </div>


        <div class="row g-4">


            <!-- =================================================
                 DR. DEEPENDRA KUMAR RAI
                 ================================================= -->

            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">

                <div class="editorial-member-card">

                    <div class="editorial-member-image">

                        <img
                            src="images/editorial-board/dr-deependra-kumar-rai.png"
                            class="img-fluid"
                            alt="Dr. Deependra Kumar Rai">

                    </div>


                    <div class="editorial-member-content">

                        <h3>
                            Dr. Deependra Kumar Rai
                        </h3>

                        <div class="editorial-member-line"></div>

                        <p class="member-designation">
                            Senior Consultant, Pulmonary Medicine
                        </p>

                        <p>
                            Former Professor &amp; Head, AIIMS Patna
                        </p>

                        <p>
                            Ramkrishna Chest Hospital, Patna
                        </p>

                        <p class="member-email">

                            <i class="fa fa-envelope"></i>

                            <a href="mailto:deependrakumar@ramkrishnachesthosptal.in">
                                deependrakumar@ramkrishnachesthosptal.in
                            </a>

                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 DR. PAWAN KUMAR AGRAWAL
                 ================================================= -->

            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">

                <div class="editorial-member-card">

                    <div class="editorial-member-image">

                        <img
                            src="images/editorial-board/dr-pawan-kumar-agrawal.png"
                            class="img-fluid"
                            alt="Dr. Pawan Kumar Agrawal">

                    </div>


                    <div class="editorial-member-content">

                        <h3>
                            Dr. (Prof.) Pawan Kumar Agrawal
                        </h3>

                        <div class="editorial-member-line"></div>

                        <p class="member-designation">
                            Senior Consultant, Pulmonary Medicine
                        </p>

                        <p>
                            Former Professor &amp; HOD,
                            Patna Medical College and Hospital
                        </p>

                        <p>
                            Ramkrishna Chest Hospital, Patna
                        </p>

                        <p class="member-email">

                            <i class="fa fa-envelope"></i>

                            <a href="mailto:pawanagrawal@ramkrishnachesthosptal.in">
                                pawanagrawal@ramkrishnachesthosptal.in
                            </a>

                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 DR. AJAY KUMAR SINHA
                 ================================================= -->

            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">

                <div class="editorial-member-card">

                    <div class="editorial-member-image">

                        <img
                            src="images/editorial-board/dr-ajay-kumar-sinha.png"
                            class="img-fluid"
                            alt="Dr. Ajay Kumar Sinha">

                    </div>


                    <div class="editorial-member-content">

                        <h3>
                            Dr. Ajay Kumar Sinha
                        </h3>

                        <div class="editorial-member-line"></div>

                        <p class="member-designation">
                            Consultant
                        </p>

                        <p>
                            Former Head, Department of Medicine,
                            Nalanda Medical College and Hospital, Patna
                        </p>

                        <p>
                            Ramkrishna Chest Hospital, Patna
                        </p>

                        <p class="member-email">

                            <i class="fa fa-envelope"></i>

                            <a href="mailto:ajaykumarsinha@ramkrishnachesthosptal.in">
                                ajaykumarsinha@ramkrishnachesthosptal.in
                            </a>

                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 DR. KUMAR ABHISHEK
                 ================================================= -->

            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">

                <div class="editorial-member-card">

                    <div class="editorial-member-image">

                        <img
                            src="images/editorial-board/dr-kumar-abhishek.png"
                            class="img-fluid"
                            alt="Dr. Kumar Abhishek">

                    </div>


                    <div class="editorial-member-content">

                        <h3>
                            Dr. Kumar Abhishek
                        </h3>

                        <div class="editorial-member-line"></div>

                        <p class="member-designation">
                            MBBS, MD (Pulmonary Medicine)
                        </p>

                        <p>
                            Senior Pulmonary Consultant
                        </p>

                        <p>
                            Formerly at Paras HMRI Hospital, Patna
                        </p>

                        <p>
                            Ramkrishna Chest Hospital, Patna
                        </p>

                        <p class="member-email">

                            <i class="fa fa-envelope"></i>

                            <a href="mailto:kumarabhishek@ramkrishnachesthosptal.in">
                                kumarabhishek@ramkrishnachesthosptal.in
                            </a>

                        </p>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================================
     JOURNAL PUBLISHER
     ========================================================= -->

<section class="journal-publisher-section">

    <div class="container">

        <div class="journal-publisher-box">

            <h2>
                Journal Publisher
            </h2>

            <p class="publisher-name">
                Zetline Publishers OPC Private Limited
            </p>

            <p>
                4th Floor, Block-A, Flat No.-401
            </p>

            <p>
                Royal Residency
            </p>

            <p>
                Opp. Government School Harnichak
            </p>

            <p>
                Anisabad, Patna, Bihar – 800002
            </p>

            <div class="journal-visit">

                <a href="https://respiratoryjournals.com/" onclick="return false;">
                    Visit Breath and Beyond Respiratory Journal
                </a>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     CONTACT SECTION
     ========================================================= -->

<section class="editorial-contact-section">

    <div class="container">

        <div class="row">


            <!-- =================================================
                 LEFT - CONTACT FORM
                 ================================================= -->

            <div class="col-lg-8 col-md-12 col-sm-12">

                <div class="editorial-contact-form">

                    <div class="hs_contact_head_text">

                        <h4 class="hs_contact_heading">
                            Get in touch with us
                        </h4>

                    </div>


                    <h4 class="hs_heading">
                        Leave a Message
                    </h4>


                    <div class="hs_comment_form">

                        <div class="row">


                            <!-- Full Name -->

                            <div class="col-lg-6 col-md-6 col-sm-12">

                                <div class="input-group">

                                    <span class="input-group-btn">

                                        <button
                                            class="btn btn-primary"
                                            type="button">

                                            <i class="fa fa-user"></i>

                                        </button>

                                    </span>

                                    <input
                                        id="uname"
                                        type="text"
                                        class="form-control"
                                        placeholder="Full Name">

                                </div>

                            </div>


                            <!-- Email -->

                            <div class="col-lg-6 col-md-6 col-sm-12">

                                <div class="input-group">

                                    <span class="input-group-btn">

                                        <button
                                            class="btn btn-primary"
                                            type="button">

                                            <i class="fa fa-envelope"></i>

                                        </button>

                                    </span>

                                    <input
                                        id="uemail"
                                        type="email"
                                        class="form-control"
                                        placeholder="Email">

                                </div>

                            </div>


                            <!-- Message -->

                            <div class="col-lg-12">

                                <div class="form-group">

                                    <textarea
                                        id="message"
                                        class="form-control"
                                        rows="8"
                                        placeholder="Your Message"></textarea>

                                </div>

                            </div>


                            <p id="err"></p>


                            <!-- Checkbox -->

                            <div class="form-group">

                                <div class="col-lg-8 col-md-8 col-sm-6">

                                    <div class="checkbox">

                                        <label>

                                            <input
                                                type="checkbox"
                                                id="hs_checkbox"
                                                class="css-checkbox lrg"
                                                checked="checked">

                                            <label
                                                for="hs_checkbox"
                                                name="checkbox69_lbl"
                                                class="css-label lrg hs_checkbox">

                                                Receive Your Comments By Email

                                            </label>

                                        </label>

                                    </div>

                                </div>


                                <!-- Send -->

                                <div class="col-lg-4 col-md-4 col-sm-6">

                                    <button
                                        id="em_sub"
                                        class="btn btn-primary pull-right"
                                        type="submit">

                                        Send

                                    </button>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 RIGHT - CONTACT DETAILS
                 ================================================= -->

            <div class="col-lg-4 col-md-12 col-sm-12 contact-column">

                <div class="editorial-contact-card">


                    <h4 class="hs_heading">
                        Contact
                    </h4>


                    <div class="hs_contact">

                        <ul>


                            <!-- ADDRESS -->

                            <li>

                                <i class="fa fa-map-marker"></i>

                                <p>
                                    New Bypass Main Road, 500 Yards
                                    East from Mithapur Bus Stand More
                                    (Sipara Pull), 200 Yards West from
                                    Ramkrishna Nagar, Bigrahpur,
                                    Patna - 800020, Bihar
                                </p>

                            </li>


                            <!-- PHONE -->

                            <li>

                                <i class="fa fa-phone"></i>

                                <div class="phone-numbers">

                                    <p>
                                        +91-7061387191
                                    </p>

                                    <p>
                                        +91-9204065612
                                    </p>

                                </div>

                            </li>


                        </ul>

                    </div>


                    <!-- SOCIAL -->

                    <div class="hs_contact_social">

                        <div class="hs_profile_social">

                            <ul>


                                <li>

                                    <a href="#">

                                        <i class="fa fa-facebook"></i>

                                    </a>

                                </li>


                                <li>

                                    <a href="#">

                                        <i class="fa fa-twitter"></i>

                                    </a>

                                </li>


                                <li>

                                    <a
                                        href="https://www.youtube.com/@ramkrishnachesthospital777/videos"
                                        target="_blank"
                                        rel="noopener noreferrer">

                                        <i class="fa fa-youtube"></i>

                                    </a>

                                </li>


                            </ul>

                        </div>

                    </div>


                </div>

            </div>


        </div>


        <div class="clearfix"></div>

    </div>

</section>



<?php

include 'footer.php';

?>