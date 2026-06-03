<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Home - Bangladesh Psychiatric Care</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords"
        content="best psychiatrist in Dhaka, best psychologist in Bangladesh, mental health therapist near me, BD Psychiatric Care, psychiatric consultation Dhanmondi, top psychotherapist Dhaka, child psychiatrist BD, autism assessment Dhaka, IQ test WISC-V WAIS-IV, ADOS-2 test, addiction recovery center, drug rehab specialist, sex therapy Dhaka, marriage counselling, CBT therapy, speech therapy, occupational therapy, online psychiatrist appointment, emergency mental health help, depression treatment, anxiety counselling, bipolar disorder specialist, schizophrenia treatment, Dr. M S I Mullick, Prof. Dr. Jhunu Shamsun Nahar, Dr. Mohsin Ali Shah, monorog bisheshoggo, manoshik daktar, madokashokti niramoy, Shimanto Shambhar doctors">
    <meta content="One stop mental health service provider in bangladesh" name="description">

    <!-- Favicon -->
    <link href="img/bpc.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <link href="lib/twentytwenty/twentytwenty.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/m.css" rel="stylesheet">
    <style>
        /* Card container */
        .consultant-card {
            position: relative;
            height: 420px;
            /* FIXED height for all cards */
            width: 100%;
            /* full width in carousel */
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .consultant-card img {
            height: 250px;
            /* Fixed height for all images */
            width: 100%;
            object-fit: contain;
            /* Show full image without cropping */
            background: none;
            /* REMOVE any background */
            transition: transform 0.5s ease;
        }

        .consultant-card:hover img {
            transform: scale(1.05);
        }

        .consultant-card .p-3 {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .consultant-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .consultant-card:hover .consultant-overlay {
            opacity: 1;
        }

        .owl-carousel .owl-item {
            padding: 10px;
        }


        .carousel-item img {
            width: 100%;
            height: 80vh;
            object-fit: cover;
        }

        .carousel-caption {
            bottom: 20%;
        }

        .carousel-btn-group {
            display: flex;
            flex-direction: row;
            gap: 2rem;
            margin-left: 120px;
        }

        .carousel-caption .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 12px 30px;
            font-size: 16px;
            box-shadow: none;
        }

        .carousel-caption .btn-primary {
            background-color: #28a745;
            border: none;
        }

        .carousel-caption .btn-primary:hover {
            background-color: #218838;
        }

        .carousel-caption .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .carousel-caption .btn-secondary:hover {
            background-color: #545b62;
        }

        .client-ticker {
            overflow: hidden;
            position: relative;
            width: 100%;
            background: #fff;
            padding: 20px 0;
        }

        .client-track {
            display: flex;
            width: max-content;
            animation: scroll 30s linear infinite;
        }

        .client-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 180px;
            margin: 0 20px;
        }

        .client-logo img {
            max-height: 80px;
            max-width: 150px;
            filter: grayscale(0%);
            opacity: 0.8;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .client-logo img:hover {
            opacity: 1;
            transform: scale(1.05);
        }

        @keyframes scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }


        /* Achievements Section Styling */
        .achievement-section {
            background-color: #57b619;
            text-align: center;
            padding: 80px 20px;
        }

        .achievements {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
        }

        .achievement-item {
            text-align: center;
            min-width: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .odometer-plus {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 0.1em;
        }

        .odometer {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
        }

        .plus-sign {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            opacity: 0;
            margin-left: 4px;
            transition: opacity 0.5s;
            position: relative;
            top: -2px;
        }

        .achievement-item.animated .plus-sign {
            opacity: 1;
        }

        .achievement-label {
            font-size: 1.2rem;
            font-weight: 600;
            color: #fff;
            margin-top: 10px;
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.6s ease-out;
        }

        .achievement-label.animate-label {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {

            .odometer,
            .plus-sign {
                font-size: 2rem;
            }

            .achievement-label {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {

            .odometer,
            .plus-sign {
                font-size: 1.6rem;
            }

            .achievement-label {
                font-size: 0.9rem;
            }
        }

        .section-title-custom {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            /* space between title and lines */
        }

        .section-title-text {
            font-size: 1.1rem;
            text-transform: uppercase;
            color: #6dc24b;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .section-title-hyphen {
            display: inline-block;
            height: 4px;
            width: 40px;
            /* green line length */
            background: #6dc24b;
            border-radius: 2px;
            margin-left: 10px;
            /* gap between text and first hyphen */
            vertical-align: middle;
        }

        .section-title-hyphen-orange {
            width: 20px;
            /* orange line length */
            background: #cfa33f;
            margin-left: 6px;
            /* gap between hyphens */
        }

        /* Modern Carousel Arrows for Desktop */
        @media (min-width: 769px) {

            .carousel-control-prev-icon,
            .carousel-control-next-icon {
                display: none;
            }

            .carousel-control-prev,
            .carousel-control-next {
                background-color: #ffffff;
                width: 42px;
                height: 42px;
                border-radius: 50%;
                top: 50%;
                transform: translateY(-50%);
                opacity: 0.8;
                transition: opacity 0.3s ease, transform 0.3s ease;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            }

            .carousel-control-prev:hover,
            .carousel-control-next:hover {
                opacity: 1;
                transform: translateY(-50%) scale(1.1);
            }

            .carousel-control-prev::before,
            .carousel-control-next::before {
                font-family: 'Font Awesome 5 Free';
                font-weight: 900;
                font-size: 18px;
                color: #000;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }

            .carousel-control-prev::before {
                content: '\f104';
                /* Left Arrow */
            }

            .carousel-control-next::before {
                content: '\f105';
                /* Right Arrow */
            }
        }

        #header-carousel {
            position: relative;
        }

        /* hide the default arrows */
        #header-carousel .carousel-control-prev,
        #header-carousel .carousel-control-next {
            display: none;
        }

        /* square indicators */
        #header-carousel .carousel-indicators {
            position: absolute;
            bottom: 20px;
            right: 20px;
            left: auto;
            width: auto;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 6px;
        }

        #header-carousel .carousel-indicators button {
            width: 12px;
            height: 12px;
            border: none;
            border-radius: 2px;
            background-color: rgba(255, 255, 255, 0.5);
            transition: background-color 0.3s, transform 0.3s;
        }

        #header-carousel .carousel-indicators .active {
            background-color: #28a745;
            transform: scale(1.2);
            opacity: 1;
        }

        @media (max-width: 768px) {

            #header-carousel .carousel-item,
            #header-carousel .carousel-inner {
                height: 367px;
            }

            #header-carousel .carousel-item img {
                height: 367px;
                width: 390px;
                object-fit: cover;
                margin: 0 auto;
            }

            /* stack buttons nicely */
            #header-carousel .carousel-caption {
                bottom: 10%;
                left: 50%;
                transform: translateX(-50%);
                width: auto;
                text-align: center;
            }

            #header-carousel .carousel-btn-group {
                flex-direction: column;
                gap: 0.75rem;
                margin: 0 auto;
            }

            #header-carousel .carousel-btn-group .btn {
                width: 170px;
            }
        }

        /* Modal - Glossy White Book, No Borders */

        #detailsModal .modal-content,
        .flip-card-book,
        .flip-face.front,
        .flip-face.back {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 8px 32px 0 rgba(40, 60, 120, .13), 0 2px 4px 0 rgba(0, 0, 0, 0.05);
            border: none;
            /* Glossy shine effect: */
            position: relative;
            overflow: visible;
        }

        #detailsModal .modal-content::before,
        .flip-face.front::before,
        .flip-face.back::before {
            content: "";
            position: absolute;
            left: 8%;
            top: 0;
            width: 84%;
            height: 32px;
            border-radius: 18px 18px 64px 64px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.72), rgba(240, 240, 240, 0.10), rgba(255, 255, 255, 0.10));
            opacity: .72;
            pointer-events: none;
            z-index: 1;
        }

        /* Layout */
        #detailsModal .modal-dialog {
            max-width: 980px;
            width: 90vw;
            margin: 5vh auto;
        }

        .flip-modal-outer {
            width: 100%;
            height: 100%;
            padding: 36px 22px 36px 22px;
            display: flex;
            align-items: stretch;
            justify-content: center;
            background: transparent;
        }

        .flip-card-book {
            display: flex;
            flex-direction: row;
            width: 100%;
            min-height: 340px;
            position: relative;
            background: transparent;
        }

        .flip-face {
            display: flex;
            flex-direction: row;
            width: 100%;
            align-items: stretch;
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            border-radius: 28px;
            backface-visibility: hidden;
            transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
            background: transparent;
        }

        .flip-card-book .front {
            z-index: 2;
            transform: rotateY(0deg);
        }

        .flip-card-book .back {
            z-index: 1;
            transform: rotateY(180deg);
        }

        .flip-card-book.flipped .front {
            transform: rotateY(180deg);
            z-index: 1;
        }

        .flip-card-book.flipped .back {
            transform: rotateY(0deg);
            z-index: 2;
        }

        /* Book-style: Image | Divider | Info */
        .consultant-modal-row {
            display: flex;
            flex-direction: row;
            width: 100%;
            min-height: 280px;
            position: relative;
            background: transparent;
        }

        .consultant-modal-photo {
            flex: 0 0 260px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            background: transparent;
            border-radius: 0;
        }

        .consultant-modal-photo img {
            display: block;
            width: 100%;
            height: auto;
            min-height: 230px;
            max-height: 350px;
            object-fit: cover;
            border-radius: 0;
            box-shadow: none;
            background: none;
        }

        /* Book Spine Divider */
        .consultant-divider {
            width: 2.5px;
            min-width: 2.5px;
            max-width: 2.5px;
            background: linear-gradient(180deg, #fafafd 0%, #b7bcce 60%, #fafafd 100%);
            opacity: 0.34;
            margin: 30px 0;
            border-radius: 2px;
            box-shadow: 0 0 6px #d2d4e0;
        }

        /* Info Column */
        .consultant-modal-bio {
            flex: 1 1 0;
            padding: 28px 28px 28px 36px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            min-width: 0;
            font-size: 17px;
            color: #222;
            position: relative;
            background: transparent;
            z-index: 3;
        }

        /* Info List + Icons */
        .doctor-name {
            display: flex;
            align-items: center;
            font-size: 1.2em;
            font-weight: 700;
            margin-bottom: 12px;
            gap: 11px;
        }

        .doctor-info i {
            color: #18ac86;
            font-size: 1.27em;
            /* Make icon a bit larger */
            min-width: 27px;
            /* Enough for all Bootstrap icons */
            min-height: 1.4em;
            display: flex;
            align-items: center;
            /* Vertically center */
            justify-content: center;
            margin-top: 0;
            /* Remove manual adjustment */
            padding-top: 1px;
            /* Tiny nudge, if needed */
            flex-shrink: 0;
        }

        .doctor-info-list {
            margin-top: 4px;
        }

        .doctor-info {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
            font-size: 16px;
            gap: 10px;
            line-height: 1.5;
        }

        .doctor-info {
            display: flex;
            align-items: flex-start;
            /* Was flex-start, keep for multi-line */
            gap: 12px;
            /* More spacing for clarity */
            font-size: 16px;
            margin-bottom: 10px;
            line-height: 1.65;
            min-height: 32px;
            /* Ensures all rows align, even if short text */
        }

        .doctor-info span {
            display: block;
            word-break: break-word;
            white-space: pre-line;
            /* margin-top: 2px;   If you want to nudge text down a bit for icons */
        }

        /* Flip Icon Button */
        .consultant-modal-bio .flip-icon-btn {
            position: absolute;
            top: 6px;
            right: 2px;
            background: #20b57e;
            border: none;
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.18rem;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.10);
            transition: background .2s;
            outline: none;
            z-index: 20;
        }

        .consultant-modal-bio .flip-icon-btn:hover {
            background: #119e4e;
        }

        #modalDoctorBio {
            text-align: justify;
            font-size: 16px;
            line-height: 1.64;
            max-height: 320px;
            overflow-y: auto;
            margin-top: 12px;
            margin-bottom: 6px;
        }

        body.modal-open {
            overflow: hidden !important;
            padding-right: 0 !important;
            /* remove extra shift for scroll */
        }

        /* Optional: Make modal vertically scrollable if content is too tall */
        .modal-dialog {
            max-width: 700px;
            margin: 1.75rem auto;
        }

        .modal-content {
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 20px;
        }

        /* Overlay for card */
        .consultant-hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(22, 32, 54, 0.44);
            opacity: 0;
            pointer-events: none;
            z-index: 9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: opacity 0.23s cubic-bezier(.73, 0, .22, 1.15);
        }

        .consultant-card:hover .consultant-hover-overlay {
            opacity: 1;
            pointer-events: all;
        }

        .consultant-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.91rem;
            /* smaller text */
            font-weight: 600;
            border-radius: 15px;
            /* smaller pill shape */
            padding: 3px 13px 3px 9px;
            /* less padding, tighter button */
            min-width: 86px;
            /* less min width */
            min-height: 24px;
            /* less min height */
            box-shadow: 0 1.5px 7px rgba(30, 50, 70, 0.05);
            letter-spacing: .01em;
            opacity: 0;
            transform: translateY(10px) scale(.95);
            border: none;
            outline: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
            background: #fff;
            color: #16b39a;
            transition:
                background 0.15s, color 0.15s,
                box-shadow 0.18s cubic-bezier(.69, 0, .18, 1),
                transform 0.16s cubic-bezier(.69, 0, .18, 1),
                opacity 0.17s cubic-bezier(.69, 0, .18, 1);
        }

        .consultant-card:hover .consultant-btn {
            opacity: 1;
            transform: translateY(0) scale(1.01);
        }

        /* Fill Animation: Appointment (green left-to-right) */
        .consultant-btn.btn-appointment::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: #16b39a;
            z-index: 0;
            transition: width 0.33s cubic-bezier(.77, 0, .18, 1.08);
            border-radius: 15px;
        }

        .consultant-btn.btn-appointment:hover::before,
        .consultant-btn.btn-appointment:focus::before {
            width: 100%;
        }

        .consultant-btn.btn-appointment span,
        .consultant-btn.btn-appointment i {
            position: relative;
            z-index: 2;
            transition: color 0.14s;
        }

        .consultant-btn.btn-appointment:hover,
        .consultant-btn.btn-appointment:focus {
            color: #fff;
        }

        /* Video: right-to-left white fill, red text */
        .consultant-btn.btn-video {
            background: transparent;
            color: #fff;
            border: 1.5px solid #fff;
            font-weight: 600;
        }

        .consultant-btn.btn-video::before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: #fff;
            z-index: 0;
            transition: width 0.33s cubic-bezier(.77, 0, .18, 1.08);
            border-radius: 15px;
        }

        .consultant-btn.btn-video:hover::before,
        .consultant-btn.btn-video:focus::before {
            width: 100%;
        }

        .consultant-btn.btn-video span,
        .consultant-btn.btn-video i {
            position: relative;
            z-index: 2;
            transition: color 0.14s;
        }

        .consultant-btn.btn-video:hover,
        .consultant-btn.btn-video:focus {
            color: #b91c1c;
        }

        .consultant-btn.btn-video:hover span,
        .consultant-btn.btn-video:hover i,
        .consultant-btn.btn-video:focus span,
        .consultant-btn.btn-video:focus i {
            color: #b91c1c !important;
        }

        .consultant-btn.btn-video:hover,
        .consultant-btn.btn-video:focus {
            background: none;
            border-color: #fff;
            box-shadow: 0 4px 14px 0 rgba(185, 28, 28, 0.13);
        }

        .consultant-btn i {
            font-size: 1.08em;
            /* smaller icon */
            margin-right: 3px;
            transition: transform 0.14s cubic-bezier(.8, 0, .35, 1.6), color 0.14s;
        }

        .consultant-btn:hover i,
        .consultant-btn:focus i {
            transform: scale(1.15) rotate(-10deg);
        }

        .consultant-hover-overlay .consultant-btn:nth-child(1) {
            transition-delay: 0.07s;
        }

        .consultant-hover-overlay .consultant-btn:nth-child(2) {
            transition-delay: 0.15s;
        }

        @media (max-width: 650px) {
            .consultant-hover-overlay .consultant-btn {
                font-size: 0.83rem;
                padding: 3px 6px 3px 7px;
                min-width: 65px;
                min-height: 19px;
            }
        }



        /* RESPONSIVE */
        @media (max-width: 950px) {
            #detailsModal .modal-dialog {
                max-width: 99vw;
                width: 99vw;
            }

            .consultant-modal-photo {
                flex: 0 0 130px;
            }

            .consultant-modal-bio {
                padding: 13px 6vw 13px 6vw;
            }
        }

        @media (max-width: 700px) {
            .flip-modal-outer {
                padding: 8px 1vw;
            }

            .flip-card-book {
                min-height: 180px;
            }

            .consultant-modal-row {
                flex-direction: column;
            }

            .consultant-modal-photo,
            .flip-face.back .consultant-modal-photo {
                flex: 0 0 120px;
                width: 100%;
                height: 145px;
                border-radius: 0;
            }

            .consultant-divider {
                width: 98%;
                height: 1.5px;
                margin: 0 0 8px 0;
            }

            .consultant-modal-photo img {
                border-radius: 0;
            }

            .consultant-modal-bio {
                padding: 11px 6px 11px 6px;
            }
        }

        @media (max-width: 700px) {
            #detailsModal .modal-dialog {
                max-width: 99vw !important;
                width: 99vw !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            #detailsModal .modal-content {
                border-radius: 18px !important;
                width: 99vw !important;
                min-width: 0 !important;
                max-width: 99vw !important;
                margin: 0 auto !important;
                padding: 0 !important;
                box-sizing: border-box !important;
                overflow: visible !important;
            }

            .consultant-modal-row {
                flex-direction: column !important;
                align-items: center !important;
                justify-content: flex-start !important;
                width: 100% !important;
                min-height: 0 !important;
                padding: 0 !important;
                gap: 0 !important;
            }

            .consultant-modal-photo {
                width: 100% !important;
                max-width: 170px !important;
                margin: 16px auto 0 auto !important;
                height: auto !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: 0 !important;
            }

            .consultant-modal-photo img {
                width: 100% !important;
                max-width: 140px !important;
                height: auto !important;
                max-height: 140px !important;
                object-fit: contain !important;
                border-radius: 10px !important;
                box-shadow: 0 2px 8px rgba(40, 60, 90, 0.11) !important;
                background: #f6f9fb !important;
            }

            .consultant-modal-bio {
                padding: 12px 10px 22px 10px !important;
                width: 100% !important;
                font-size: 15px !important;
                min-width: 0 !important;
                background: transparent !important;
                border-radius: 0 0 18px 18px !important;
                overflow-y: visible !important;
                box-sizing: border-box !important;
            }

            .doctor-name,
            .doctor-info,
            #modalDoctorBio {
                font-size: 13px !important;
                line-height: 1.32 !important;
                margin-bottom: 5px !important;
                word-break: break-word !important;
            }

            #modalDoctorBio {
                max-height: 80px !important;
                overflow-y: auto !important;
                text-align: left !important;
            }

            .consultant-divider {
                display: none !important;
            }
        }

        /* Close Button */
        .modal-close-btn {
            position: absolute;
            top: 12px;
            right: 18px;
            z-index: 50;
            width: 38px;
            height: 38px;
            border: none;
            background: rgba(22, 40, 66, 0.12);
            border-radius: 50%;
            color: #24304A;
            font-size: 2.1rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.18s, box-shadow 0.18s, color 0.17s;
            box-shadow: 0 2px 8px rgba(35, 60, 100, 0.08);
        }

        .modal-close-btn:hover,
        .modal-close-btn:focus {
            background: #3cee8cff;
            color: #fff;
            box-shadow: 0 4px 18px rgba(18, 185, 171, 0.14);
        }

        /* Modal animation: fade + scale */
        #detailsModal .modal-dialog {
            opacity: 0;
            transform: scale(0.96) translateY(40px);
            transition:
                opacity .33s cubic-bezier(.77, 0, .17, 1.1),
                transform .33s cubic-bezier(.77, 0, .17, 1.1);
            will-change: opacity, transform;
        }

        #detailsModal.show .modal-dialog {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Close Button */
        .modal-close-btn {
            position: absolute;
            top: 12px;
            right: 18px;
            z-index: 50;
            width: 38px;
            height: 38px;
            border: none;
            background: rgba(22, 40, 66, 0.12);
            border-radius: 50%;
            color: #24304A;
            font-size: 2.1rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.18s, box-shadow 0.18s, color 0.17s;
            box-shadow: 0 2px 8px rgba(35, 60, 100, 0.08);
        }

        .modal-close-btn:hover,
        .modal-close-btn:focus {
            background: #07a59dff;
            color: #fff;
            box-shadow: 0 4px 18px rgba(238, 60, 68, 0.14);
        }

        /* Modal animation: fade + scale */
        #detailsModal .modal-dialog {
            opacity: 0;
            transform: scale(0.96) translateY(40px);
            transition:
                opacity .33s cubic-bezier(.77, 0, .17, 1.1),
                transform .33s cubic-bezier(.77, 0, .17, 1.1);
            will-change: opacity, transform;
        }

        #detailsModal.show .modal-dialog {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .carousel-navbar {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 0;
            flex-wrap: wrap;
        }

        .carousel-nav-dot {
            background: #e6f7f1;
            color: #16b39a;
            border: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.93rem;
            box-shadow: 0 1px 3px rgba(30, 180, 150, 0.07);
            cursor: pointer;
            transition: background .18s, color .14s, transform .13s;
            display: flex;
            align-items: center;
            justify-content: center;
            outline: none;
            padding: 0;
        }

        .carousel-nav-dot.active,
        .carousel-nav-dot:focus {
            background: #16b39a;
            color: #fff;
            transform: scale(1.12);
        }

        .carousel-nav-dot:hover:not(.active) {
            background: #c6f4e8;
            color: #0d8572;
        }

        @media (max-width: 600px) {
            .carousel-navbar {
                gap: 8px;
            }

            .carousel-nav-dot {
                width: 24px;
                height: 24px;
                font-size: .91rem;
            }
        }


        .carousel-navbar {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .carousel-nav-dot {
            background: #f5faf7;
            color: #16b39a;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            font-weight: 600;
            font-size: 1.08rem;
            box-shadow: 0 1.5px 5px rgba(30, 180, 150, 0.09);
            cursor: pointer;
            transition: background .18s, color .14s, transform .13s;
            display: flex;
            align-items: center;
            justify-content: center;
            outline: none;
        }

        .carousel-nav-dot.active,
        .carousel-nav-dot:focus {
            background: #16b39a;
            color: #fff;
            transform: scale(1.13);
        }

        .carousel-nav-dot:hover:not(.active) {
            background: #e3f9f3;
            color: #1ab39a;
        }

        @media (max-width: 700px) {
            .carousel-navbar {
                display: none !important;
            }
        }

        .carousel-mobile-nav {
            display: none;
        }

        .carousel-arrow-mobile {
            background: #16b39a;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.45rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(16, 180, 150, 0.07);
            cursor: pointer;
            margin: 0 12px;
            transition: background .18s, color .16s, transform .13s;
        }

        .carousel-arrow-mobile:active {
            background: #13a18b;
        }

        @media (max-width: 700px) {
            .carousel-mobile-nav {
                display: flex !important;
            }
        }

        @media (min-width: 701px) {
            .carousel-mobile-nav {
                display: none !important;
            }
        }

        .owl-nav,
        .owl-dots,
        .owl-dot-bar,
        .slider-mover,
        .slick-slider .slick-track {
            display: none !important;
        }


        /* Video Modal animation*/

        /* ========== VIDEO MODAL MODERN CAROUSEL ========== */

        .video-modal-modern {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 6px 40px 0 rgba(40, 60, 120, .15), 0 2px 4px 0 rgba(0, 0, 0, .06);
            position: relative;
            overflow: visible;
            animation: videoModalIn .42s cubic-bezier(.87, -0.01, .14, 1.05);
            border: none;
        }

        @keyframes videoModalIn {
            0% {
                transform: scale(.96) translateY(36px);
                opacity: 0;
            }

            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        .close-video-modal {
            position: absolute;
            top: 13px;
            right: 21px;
            z-index: 99;
            background: #f3f3f3;
            color: #333;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 2.0rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .22s;
            box-shadow: 0 1px 6px rgba(80, 80, 100, .10);
        }

        .close-video-modal:hover {
            background: #16b39a;
            color: #fff;
        }

        .video-modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1a2045;
            text-align: left;
            margin-bottom: 18px;
            letter-spacing: 0.01em;
            word-break: break-word;
        }

        .video-modal-carousel-row {
            min-height: 190px;
            position: relative;
            width: 100%;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-modal-videos {
            width: 100%;
            gap: 18px;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: stretch;
        }

        /* ---- VIDEO CARD ---- */
        .video-thumb-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f8fafd;
            border-radius: 14px;
            box-shadow: 0 2px 14px rgba(40, 60, 120, 0.11);
            cursor: pointer;
            padding: 10px 13px 14px 13px;
            width: 210px;
            min-width: 130px;
            max-width: 250px;
            margin: 0 8px;
            transition: box-shadow .23s, transform .16s, opacity .25s;
            position: relative;
            opacity: 0;
            animation: fadeInUp .5s cubic-bezier(.57, .01, .36, 1.1) forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(36px) scale(.97);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .video-thumb-card:hover {
            box-shadow: 0 5px 28px #16b39a3a;
            transform: translateY(-4px) scale(1.05);
        }

        .video-thumb-img {
            width: 100%;
            height: 108px;
            border-radius: 11px;
            object-fit: cover;
            box-shadow: 0 2px 8px #16b39a22;
            background: #eafbf7;
        }

        .video-thumb-title {
            font-size: 1.08rem;
            color: #222;
            text-align: center;
            margin-top: 10px;
            font-weight: 500;
            word-break: break-word;
            white-space: normal;
            letter-spacing: 0.01em;
        }

        .play-btn-yt {
            position: absolute;
            left: 50%;
            top: 58px;
            transform: translate(-50%, -50%);
            background: #16b39a;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            box-shadow: 0 2px 7px rgba(40, 60, 120, 0.17);
            opacity: .95;
            transition: background .2s;
            border: 2px solid #fff;
        }

        .video-thumb-card:hover .play-btn-yt {
            background: #e84e55;
        }

        /* ---- CAROUSEL NAV ---- */
        .video-carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 12px #16b39a22;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 22;
            font-size: 1.7rem;
            cursor: pointer;
            user-select: none;
            opacity: 0.93;
            transition: background .18s, opacity .18s;
        }

        .video-carousel-nav:hover {
            background: #16b39a;
            color: #fff;
            opacity: 1;
        }

        .video-carousel-nav-prev {
            left: -20px;
        }

        .video-carousel-nav-next {
            right: -20px;
        }

        /* ---- NO VIDEO ---- */
        .no-videos-message {
            width: 100%;
            min-height: 130px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #e84e55;
            font-size: 1.17rem;
            padding: 35px 0 25px 0;
            font-weight: 500;
            letter-spacing: 0.01em;
            opacity: 0.84;
            background: transparent;
        }

        .no-videos-message i {
            font-size: 3em;
            color: #e84e55;
            margin-bottom: 10px;
        }

        /* ---- VIDEO PLAYER ---- */
        .video-player-container {
            position: relative;
            margin: 0 auto;
            width: 96%;
            max-width: 920px;
            padding: 0 0 18px 0;
            border-radius: 17px;
            background: #f9fbfa;
            box-shadow: 0 2px 15px #16b39a1c;
            animation: fadeInUp .5s;
        }

        .video-responsive-modern {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #000;
        }

        .video-responsive-modern iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 12px;
        }

        .close-video-player {
            position: absolute;
            top: 10px;
            right: 15px;
            background: #e6f6f3;
            color: #18ac86;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-size: 1.5rem;
            z-index: 88;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .21s, color .18s;
            box-shadow: 0 1px 6px #16b39a15;
            opacity: 0.91;
        }

        .close-video-player:hover {
            background: #e84e55;
            color: #fff;
        }

        /* --------- RESPONSIVE --------- */

        /* Tablet */
        @media (max-width: 950px) {
            .video-thumb-card {
                width: 164px;
                min-width: 110px;
                max-width: 180px;
            }

            .video-thumb-img {
                height: 80px;
            }

            .video-modal-modern {
                border-radius: 15px;
            }

            .video-modal-title {
                font-size: 1.08rem;
            }
        }

        /* Mobile: 2 per row */
        @media (max-width: 700px) {
            .video-modal-modern {
                border-radius: 10px;
                max-width: 99vw;
            }

            .video-modal-carousel-row {
                min-height: 120px;
                padding: 0 2vw;
            }

            .video-modal-videos {
                gap: 2vw;
                /* Flexible spacing between cards */
            }

            .video-thumb-card {
                width: 44vw;
                /* 2 per row with gap */
                min-width: 130px;
                max-width: 49vw;
                margin: 0;
                padding: 10px 4px 14px 4px;
                font-size: 1.01rem;
                box-sizing: border-box;
            }

            .video-thumb-img {
                height: 25vw;
                min-height: 65px;
                max-height: 110px;
            }

            .video-thumb-title {
                font-size: 0.99rem;
            }

            .video-carousel-nav {
                width: 28px;
                height: 28px;
                font-size: 1.08rem;
            }
        }

        .consultant-carousel-arrows {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 60px;
            margin: 36px 0 24px 0;
            position: relative;
            z-index: 2;
        }

        .consultant-arrow {
            background: linear-gradient(135deg, rgba(22, 180, 180, 0.16) 0%, rgba(120, 255, 220, 0.29) 100%);
            backdrop-filter: blur(7px) saturate(1.6);
            border: none;
            border-radius: 34% 66% 70% 30%/40% 60% 38% 62%;
            /* unique glass blob shape */
            box-shadow: 0 2px 28px 0 rgba(34, 222, 204, 0.11), 0 1px 4px 0 rgba(0, 0, 0, .04), 0 0 0 4px rgba(22, 179, 154, 0.09) inset;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            cursor: pointer;
            transition:
                background .23s cubic-bezier(.63, .13, .47, 1.28),
                box-shadow .22s cubic-bezier(.63, .13, .47, 1.28),
                border-radius .45s cubic-bezier(.53, .11, .61, 1.6),
                transform .19s cubic-bezier(.57, .01, .36, 1.1);
            outline: none;
            overflow: hidden;
        }

        .consultant-arrow span svg {
            display: block;
            width: 34px;
            height: 34px;
            color: #14c8a1;
            transition: color .18s, transform .23s cubic-bezier(.5, .17, .44, 1.4);
            filter: drop-shadow(0 0 4px #12f8b5a8);
        }

        .consultant-arrow:hover,
        .consultant-arrow:focus {
            background: linear-gradient(120deg, #13b5a3 0%, #18f3e3 100%);
            box-shadow:
                0 2px 38px 0 rgba(14, 245, 204, 0.23),
                0 1.5px 7px 0 rgba(0, 0, 0, .06),
                0 0 0 7px rgba(23, 214, 180, 0.15) inset;
            border-radius: 66% 34% 28% 72%/41% 59% 61% 39%;
            /* morph shape */
            transform: scale(1.09) rotate(-4deg);
        }

        .consultant-arrow:hover span svg,
        .consultant-arrow:focus span svg {
            color: #fff;
            filter: drop-shadow(0 0 12px #23fdbf) brightness(1.2);
            transform: scale(1.14) rotate(-14deg);
        }

        .consultant-arrow:active {
            transform: scale(.96) rotate(1deg);
            background: linear-gradient(100deg, #16c5b7 0%, #16e8d0 100%);
            box-shadow: 0 0 0 3px #10c3ac77 inset;
        }

        .consultant-arrow[disabled] {
            background: rgba(222, 241, 240, 0.45);
            color: #bbdad3;
            cursor: not-allowed;
            box-shadow: none;
            filter: grayscale(0.9) brightness(1.11);
        }

        .consultant-arrow[disabled] span svg {
            color: #c0d4d2;
            filter: none;
        }

        /* Subtle glass border with glowing gradient ring */
        .consultant-arrow::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            box-shadow:
                0 0 0 0px #00f5c7cc,
                0 0 0 4px rgba(34, 222, 204, 0.09),
                0 0 18px 6px rgba(10, 238, 192, 0.13);
            opacity: 0.22;
            transition: box-shadow .4s cubic-bezier(.57, .01, .36, 1.1);
        }

        .consultant-arrow:hover::after,
        .consultant-arrow:focus::after {
            box-shadow:
                0 0 0 5px #10f5dbb0,
                0 0 0 12px rgba(25, 236, 210, 0.13),
                0 0 44px 18px #0ceec425;
            opacity: .45;
        }

        /* Subtle pulse effect */
        @keyframes arrowPulse {
            0% {
                box-shadow: 0 0 0 0 #13b5a340;
            }

            60% {
                box-shadow: 0 0 0 12px #16e8d020;
            }

            100% {
                box-shadow: 0 0 0 0 #13b5a340;
            }
        }

        .consultant-arrow:not([disabled]):hover,
        .consultant-arrow:not([disabled]):focus {
            animation: arrowPulse 1.5s infinite;
        }

        @media (max-width: 800px) {
            .consultant-arrow {
                width: 48px;
                height: 48px;
            }

            .consultant-arrow span svg {
                width: 24px;
                height: 24px;
            }

            .consultant-carousel-arrows {
                gap: 24px;
                margin: 18px 0 12px 0;
            }
        }
    </style>


</head>

<body>
    <?php include 'topbar.php'; ?>
    <?php include 'navbar.php'; ?>

    <?php
    // Profile page base (your required pattern)
    $PROFILE_BASE = 'doctor-profile.php?doctor=';
    ?>


    <!-- Carousel Start -->
    <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/Slider/slider-9.jpg" class="w-100" alt="Slide 1">
                <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                    <div class="carousel-btn-group d-flex">
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary">Appointment</a>
                        <a href="contact.html" class="btn btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/Slider/slider-7.jpg" class="w-100" alt="Slide 1">
                <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                    <div class="carousel-btn-group d-flex">
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary">Appointment</a>
                        <a href="contact.html" class="btn btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/Slider/slider-2v2.jpg" class="w-100" alt="Slide 3" loading="lazy">
                <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                    <div class="carousel-btn-group d-flex">
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary">Appointment</a>
                        <a href="contact.html" class="btn btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/Slider/web bannerV-002.jpg" class="w-100" alt="Slide 4" loading="lazy">
                <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                    <div class="carousel-btn-group d-flex">
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary">Appointment</a>
                        <a href="contact.html" class="btn btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/Slider/cgms.png" class="w-100" alt="Slide 3" loading="lazy">
                <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                    <div class="carousel-btn-group d-flex">
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary">Appointment</a>
                        <a href="contact.html" class="btn btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- square indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active"
                aria-current="true"></button>
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="3"></button>
        </div>
    </div>

    <!-- Banner Start -->
    <div class="container-fluid banner mb-5">
        <div class="container">
            <div class="row gx-0">
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.3s">
                    <div class="bg-dark d-flex flex-column p-4" style="height: 280px;">
                        <h3 class="text-white mb-3">Complete Psychiatric Solutions</h3>
                        <!--24/7 Support, Make Appointment, The Best Medical Test & Laboratory Solution, Experience Doctors-->
                        <p class="text-white">We brings one stop complete psychiatric solutions to any mental health
                            needs.
                            We established a Master of Art treatment, and management of Psychiatric disorders,
                            Psychological difficulties and Psycho-social problems.</p>

                    </div>

                </div>
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.1s">
                    <div class="bg-primary d-flex flex-column p-4" style="height: 280px;">
                        <h3 class="text-white mb-3">Opening Hours</h3>

                        </div-->
                        <div class="d-flex justify-content-between text-white mb-3">
                            <p class="mb-0 text-white">Come in for access to comprehensive mental health care. Except
                                public holidays
                                bangladesh Psychiatric Care open from 9.00 am to 10pm every day. To book an appointment
                                with your doctor in your own time visit online appointment system or <a
                                    class="text-white border-bottom"
                                    href="https://bpc.physicianbd.com/downloads.php">download</a> BFree app from the app
                                store.</p>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.6s">
                    <div class="bg-secondary d-flex flex-column p-4" style="height: 280px;">
                        <h3 class="text-white mb-3">Emergency Help</h3>
                        <p class="text-white">To ensure regular treatment trained psychiatrists, psychologists and
                            social workers
                            provides emergency home visit, online first aid services and online councelling. Careline:
                        </p>
                        <h2 class="text-white mb-0">09677604604</h2>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Start -->


    <!-- About Start -->
    <div class="container-fluid my-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title mb-4">
                        <h5 class="position-relative d-inline-block text-primary text-uppercase">About Us</h5>
                        <h1 class="display-5 mb-0">Get Improved Mental Health Care Services</h1>
                        <!--The World's Best Clinic That You Can Trust-->
                    </div>
                    <h4 class="text-body fst-italic mb-4">The first ever consultation center in Bangladesh that brings
                        one stop complete psychiatric solutions to any mental health needs.</h4>
                    <p class="mb-4 text-body">BPCL has started its journey in April, 2021 with a vision to provide
                        quality care for quality life.
                        Mental health is an integral part of human wellbeing along with physical and spiritual health.
                        Our consultants provides online & face to face Psychiatric Consultations for any kind of mental
                        health disorders.
                        We have renowned, internationally certified and experienced psychiatrist and psychologist to
                        conduct psychotherapy sessions.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.3s">
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Best Psychiatrists</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Professional Staff</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.6s">
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Scientific &
                                Confidential</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Non-Judgemental</h5>
                        </div>
                    </div>
                    <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                        class="btn btn-primary py-3 px-5 mt-4 wow zoomIn" data-wow-delay="0.6s">Make Appointment</a>
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s"
                            src="img/about4.jpeg" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
    <!-- Appointment Start -->
    <div class="container-fluid bg-primary bg-appointment my-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 my-5">
                    <div class="py-5">
                        <h1 class="display-5 text-white mb-4">Get easy access of all features using BFree Mobile App
                        </h1><!--Get easy access of all features using Bfree Application-->
                        <p class="text-white mb-0">Book an appointment with your favorite psychiatrist/psychologist from
                            the app now more easily.
                            Download the BFree app today to access all mental health services and information at home
                            from anywhere in the world</p>
                        <a href="https://bpc.physicianbd.com/downloads.php"> <img src="img/playstore_.png"
                                alt="bfree apps" width="350" height="120"></a>
                        <a href="https://bpc.physicianbd.com/downloads.php"> <img style=”float: right; 8px 3px 0px 7px;”
                                src="img/bfreeapp.png" alt="bfree apps" width="80" height="120"></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--div class="appointment-form h-100 d-flex flex-column justify-content-center text-center p-5 wow zoomIn" data-wow-delay="0.6s"-->
                    <h1 class="text-white mb-4"></h1>

                    <img class="img-fluid py-5" src="img/ui2.png" alt="">

                    <!--/div-->
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->
    <!-- Service Start -->
    <div class="container-fluid my-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5 mb-5">
                <div class="col-lg-5 wow zoomIn" data-wow-delay="0.3s" style="min-height: 200px;">
                    <!--div class="twentytwenty-container position-relative h-100 rounded overflow-hidden"-->
                    <div class="img-fluid">
                        <!--img class="position-absolute w-100 h-100" src="img/after.jpeg" style="object-fit: cover;"-->
                        <img class="img-fluid" src="img/about2.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-title mb-5">
                        <h5 class="position-relative d-inline-block text-primary text-uppercase">Our Services</h5>
                        <h1 class="display-5 mb-0">We Offer The Best Quality Mental Health Services</h1>
                    </div>
                    <div class="row g-5">
                        <div class="col-md-6 service-item wow zoomIn" data-wow-delay="0.6s">
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Adult Psychiatry</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Child And Adolescent
                                Psychiatry</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Sexual Dysfunction</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Substance/ Addiction
                                Problem</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Intellectual
                                Disabilities & Autism</h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Personality Disorder
                            </h5>
                            <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Marital Discords</h5>
                            <div class="position-relative bg-light rounded-bottom text-center p-4">
                                <h5 class="m-0">Consultation</h5>
                            </div>
                        </div>
                        <div class="col-md-6 service-item wow zoomIn" data-wow-delay="0.9s">
                            <div class="rounded-top overflow-hidden">
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>CBT</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Creative Art
                                    Therapy</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Motivational
                                    counselling</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Couple Therapy</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Sex Therapy</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Speech Therapy</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Occupational
                                    Therapy</h5>
                            </div>
                            <div class="position-relative bg-light rounded-bottom text-center p-4">
                                <h5 class="m-0">Psychotherapy</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="col-lg-7">
                    <div class="row g-5">
                        <div class="col-md-6 service-item wow zoomIn" data-wow-delay="0.3s">
                            <div class="rounded-top overflow-hidden">
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Relaxation therapy
                                </h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Anger management
                                </h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Positive Parenting
                                </h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>DBT for Suicidal
                                    Attempt</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Adolescent Mental
                                    Health Dev</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Social & Study
                                    Skill Training</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Managing Screen
                                    Time</h5>
                            </div>
                            <div class="position-relative bg-light rounded-bottom text-center p-4">
                                <h5 class="m-0">Group Therapy</h5>
                            </div>
                        </div>
                        <div class="col-md-6 service-item wow zoomIn" data-wow-delay="0.6s">
                            <div class="rounded-top overflow-hidden">
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Neuro-psychological
                                    assessment</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>IQ Test
                                    (Intelligence Assessment)</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>WISC-V</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>WAIS-IV</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Personality
                                    Assessment Inventory</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>ADOS-2 Test (Autism
                                    diagnosis)</h5>
                                <h5 class="mb-3"><i class="fa fa-check-circle text-primary me-3"></i>Embassy report</h5>
                            </div>
                            <div class="position-relative bg-light rounded-bottom text-center p-4">
                                <h5 class="m-0">Psychometric Test
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 service-item wow zoomIn" data-wow-delay="0.9s">
                    <div
                        class="position-relative bg-primary rounded h-100 d-flex flex-column align-items-center justify-content-center text-center p-4">
                        <h3 class="text-white mb-3">Make Appointment</h3>
                        <p class="text-white mb-3">Book an appointment with your favorite psychiatrist/psychologist from
                            the Bfree app or Call our call center from 9.00 am to 10.00 pm </p>
                        <h2 class="text-white mb-0">09604604604 01872863002</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Psychiatrists -->
    <?php
    // Appointment URL builder + fallback
    $APPOINTMENT_BASE = 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment';
    $DEFAULT_APPOINTMENT_URL = ''; // set your old common link here to use as a fallback, or leave '' to hide/disable
    
    // ✅ Profile page URL pattern (as you want)
    $PROFILE_BASE = 'doctor-profile.php?doctor=';

    // Extract DR code from appointment URL like ...?P80_DOCTOR_NO=DR250030076
    function bpcl_extract_doctor_code(string $url): string
    {
        $url = trim($url);
        if ($url === '')
            return '';
        if (preg_match('/[?&]P80_DOCTOR_NO=([^&\s]+)/', $url, $m)) {
            return trim($m[1]);
        }
        return '';
    }

    $consultants = [
        [
            'name' => 'Prof. Dr. M S I Mullick',
            'img' => 'img/psychiatrists/1.png',
            'bmdc' => 'A30070',
            'qual' => 'MBBS, FCPS (Psychiatry), PhD, FRCPsych (London), DCAP (London), FAPA (USA), DFAACAP (USA)',
            'designation' => 'General, Child & Adolescent Psychiatrist',
            'specialty' => 'General, Child & Adolescent psychiatrist',
            'hours' => 'Sunday & Tuesday 2:30 pm – 6:00 pm',
            'bio' => 'Prof. Dr. Mohammad S I Mullick is one of the leading authorities in both General Psychiatry and Child & Adolescent Psychiatry in Bangladesh, as well as in the international circle. He founded the first ever-formal child and adolescent mental health service in Bangladesh and played a key role in establishing a postgraduate course of this subject. Prof Mullick believes in the principle of value based clinical practice through evidence-based medicine. Prof Mullick has a highly decorated academic career. He was awarded FRCPsych and MRCPsych from Royal College of Psychiatrists, UK in 2011 and 2004 respectively. He obtained PhD from University of Dhaka. Earlier, he got his Diploma in Child and Adolescent Psychiatry from Institute of Psychiatry, King’s College London and Institute of Child Health, University of London in 1997. Mullick obtained FCPS in psychiatry in 1983 from the Bangladesh College of Physicians and Surgeons. He is also a Fellow of American Psychiatric Association (FAPA) and Distinguished Fellow of American Academy of Child and Adolescent Psychiatry (DFAACAP). Mullick received cutting-edge professional training through extensive rotation in highly reputed psychiatric hospitals and institutions both from home and abroad. He has more than 100 published articles in the field of general and child psychiatry that has substantial impact. Prof. Mullick strives to contribute to mental health through quality teaching, training, research and services.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030139'
        ],
        [
            'name' => 'Professor Dr. M A Salam',
            'img' => 'img/psychiatrists/salam.png',
            'bmdc' => '',
            'qual' => 'MBBS, MCPS (Psychiatry), DPM',
            'designation' => 'Professor (Ex), Psychiatric Department, Bangladesh Medical University, Dhaka.    Chairman, Bangladesh Psychiatric Care Ltd.',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Sunday & Wednesday 10.00 AM - 1.00 PM',
            'bio' => 'Professor Dr. M A Salam is the former Professor of Psychiatry & Unit Chief of Department of Psychiatry at Bangladesh Medical University. He obtained MBBS from SSMC & MCPS (Psych) from Bangladesh College of Physicians & Surgeons & DPM from Dhaka University.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030076',
            'videos' => [
                ['title' => 'Bipolar Disorder', 'url' => 'https://www.youtube.com/watch?v=aT9DhnGUJXw'],
                ['title' => 'Depressive Disorder', 'url' => 'https://www.youtube.com/watch?v=tKaQjUs8ixM'],
                ['title' => 'Misconceptions About Mental Problems', 'url' => 'https://www.youtube.com/watch?v=rZCw2072h0Q'],
                ['title' => 'Hysteria', 'url' => 'https://www.youtube.com/watch?v=n2e-CVO56DU'],
            ],
        ],
        [
            'name' => 'Prof. Dr. Jhunu Shamsun Nahar',
            'img' => 'img/psychiatrists/jhunu.png',
            'bmdc' => 'A12583',
            'qual' => 'MBBS, FCPS (Psych) International Fellow of American Psychiatric Association (USA)',
            'designation' => 'Ex-Chairman, Department of Psychiatry, Bangladesh Medical University, Dhaka',
            'specialty' => 'Adult Psychiatry & Psychotherapy',
            'hours' => 'Sunday, Tuesday & Thursday 3:30 pm to 4:30 pm',
            'bio' => 'Prof. Dr. Jhunu Shamsun Nahar is a distinguished psychiatrist and psychotherapist with over three decades of experience in the field of mental health, both in clinical practice and academic leadership. She currently holds the position of Professor of Psychiatry and Psychotherapy at Bangladesh Medical University (BMU), Dhaka, and previously served as the Chair of the Department of Psychiatry. Dr. Jhunu completed her MBBS with distinction from Sofia Medical Academy, Bulgaria, in 1983 and earned her FCPS in Psychiatry from the Bangladesh College of Physicians and Surgeons in 1991. She has received specialized training in Cognitive Behavioral Therapy (CBT), Dialectical Behavior Therapy (DBT), Eye Movement Desensitization and Reprocessing (EMDR), mindfulness, anger management, stress management, and psychological first aid through programs conducted in Pakistan, Italy, the USA, Denmark, and Bangladesh. Prof. Jhunu is a respected academician, serving as a thesis supervisor and examiner for MD, M.Phil., and FCPS candidates, with 63 research publications in national and international journals. She has organized and conducted numerous psychotherapy trainings, including focused sessions on couple therapy, group therapy, and relaxation techniques. She is the President of the Association of Therapeutic Counselors Bangladesh (ATCB), and an active member of BACAMH and BAP. She is also recognized internationally as an International Fellow of the American Psychiatric Association (IFAP). Through her lifelong dedication to teaching, research, and psychotherapy, Prof. Dr. Jhunu Shamsun Nahar continues to shape the mental health landscape of Bangladesh with compassion, clinical excellence, and academic rigor.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030082',
            'videos' => [
                ['title' => 'Self Harm', 'url' => 'https://www.youtube.com/watch?v=8KV2KfThtlo'],
                ['title' => 'Marriage Life', 'url' => 'https://www.youtube.com/watch?v=yOHIuG7BTCI'],
                ['title' => 'Mindfulness', 'url' => 'https://www.youtube.com/watch?v=QI-cXd75Mfg'],
                ['title' => 'About Self Harm', 'url' => 'https://www.youtube.com/watch?v=kLGCc4RIJXY'],
            ],
        ],
        [
            'name' => 'Prof. Dr. Md. Mohsin Ali Shah',
            'img' => 'img/psychiatrists/mohsin.png',
            'bmdc' => '',
            'qual' => 'MBBS, M.Phil. (Psychiatry), MD (Psychiatry)',
            'designation' => 'Professor & Unit Head, Ex-Chairman, Department of Psychiatry,Bangladesh Medical University, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday 3:00 pm to 7:00 pm',
            'bio' => 'Professor Dr. Md. Mohsin Ali Shah is the Professor of Psychiatry and Unit Chief in the Department of Psychiatry of Bangladesh Medical University (Bangladesh Medical University). He passed SSC and HSC from Rajshahi Cadet College. Obtained MBBS graduation from Rajshahi Medical College and obtained Postgraduate Degrees namely M. Phil and MD in psychiatry from Bangladesh Medical University (Bangladesh Medical University). He has expertise in sleep disorder, headache and suicide.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030141',
            'videos' => [
                ['title' => 'Headache', 'url' => 'https://youtu.be/MUSBX72zzGA'],
                ['title' => 'Migraine Headache', 'url' => 'https://youtu.be/f8qsPHzMIWo'],
                ['title' => 'Tension type Headache', 'url' => 'https://youtu.be/7JJkq4esz08'],
                ['title' => 'Schizophrenia (Part-1)', 'url' => 'https://youtu.be/ZDhhKK39otg'],
                ['title' => 'Schizophrenia (Part-2)', 'url' => 'https://youtu.be/ZLic8lNoR5c'],
                ['title' => 'Sleep Disorder', 'url' => 'https://youtu.be/Oqf1ZmyTNWw'],
                ['title' => 'Parasomnia', 'url' => 'https://youtu.be/Gnz_cOPKI8s'],
            ],
        ],
        [
            'name' => 'Prof. Dr. Md. Shah Alam',
            'img' => 'img/psychiatrists/4.png',
            'bmdc' => '',
            'qual' => 'MBBS , FCPS (Psychiatry)',
            'designation' => 'Professor & Head,   Department of Psychiatry (Ex),              National Institute of Mental Health,Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Sunday & Tuesday 1:00 pm to 3:00 pm',
            'bio' => "Professor Dr. Md. Shah Alam is now working as an honorary professor in the department of Psychiatry, Popular Medical College and Hospital, Dhanmondi, Dhaka. He graduated from Sher E Bangla Medical College Barishal in November’1980 (6th Batch, SBMC). He Completed his FCPS (Psychiatry) In January, 1989 from Bangladesh College of Physicians and Surgeons (BCPS). He has worked in different faculties of different academic institutions. He was the Senior Consultant in Narayanganj 200 beded Hospital up to 1991. Then he joined Chattagram Medical College as Assistant Professor and later was promoted to Associate Professor and Head there until 2001. He has also worked as Associate Professor and Head of Psychiatry in Dhaka Medical college. Later he joined as Professor and Head of Psychiatry in Faridpur Medical College and Chattagram Medical College. Finally, he retired from Government job in January, 2015 from National Institute of Mental Health (NIMH), Dhaka; where he was Head of Psychotherapy and Clinical Psychology. Then he joined Popular Medical College as Professor and Head of Psychiatry. After successful completion of 35 years of service, he is now an honorary faculty of Popular Medical College. Participated in lots of national and international seminars and symposia. Interested in cross cultural variation of presentation and management of psychiatric cases. Devoted to psychotherapy, behavioral and occupational methods of management in psychiatry. Adult psychiatry, organic and neuro- psychiatry are also his focus of interest. Skilled in managing substance abuse and related disorders and personality disorders.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030140',
        ],
        [
            'name' => 'Dr. Raisul Islam Parag',
            'img' => 'img/psychiatrists/parag.png',
            'bmdc' => '',
            'qual' => 'MBBS (Dhaka Medical College), MD (Psychiatry)',
            'designation' => 'Registrar, Department of Psychiatry, Dhaka Medical College Hospital',
            'specialty' => 'Adult Psychiatry & Sexual Medicine',
            'hours' => 'Thursday 3:00 pm to 10:00 pm',
            'bio' => "Dr. Md. Raisul Islam Parag is working as Registrar in the department of psychiatry of Dhaka Medical College Hospital. He has passed SSC from Dhanmondi Govt. Boys' High School & HSC from Notre Dame College, Dhaka. Obtained MBBS graduation from Dhaka Medical College and completed post graduation degree (MD in psychiatry) from Bangladesh Medical University. He has expertise in sexual medicine and stress management.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030100',
            'videos' => [
                ['title' => 'Panic Disorder and Panic Attack', 'url' => 'https://youtu.be/V-jfhkLFSA0'],
                ['title' => 'Pre-Mature Ejaculation', 'url' => 'https://youtu.be/QuHTBLfCnNA'],
            ]
        ],
        [
            'name' => 'Dr. A. S. M. Morshed',
            'img' => 'img/psychiatrists/morshed.png',
            'bmdc' => 'A44959',
            'qual' => 'MBBS, MD (Psychiatry)',
            'designation' => 'Associate Professor, Head of Psychiatry Department, Dr. Sirajul Islam Medical College, Dhaka',
            'specialty' => 'Adult Psychiatry & Sexual Medicine',
            'hours' => 'Sun - Sat 8.00 PM - 10.00 PM',
            'bio' => "Dr. A. S. M. Morshed is working as Associate Professor & Head of Department of Psychiatry of Dr. Sirajul Islam Medical College & Hospital. Rather, he is Associate Consultant of Asgar Ali Hospital. Dr. Morshed passed MBBS from Rajshahi University and MD (Psychiatry) from Bangladesh Medical University in 2017. He has been awarded WPA Fellow in 2017 (Germany) and JSPN Fellow in 2020 (Japan). He received scholarship from International Society of Sexual Medicine (ISSM) for the course for Sexual Medicine held under European Society in Sexual Medicine (ESSM) in 2019 (Budapest, Hungary). He has also been awarded a scholarship on Leadership & Professional Skills Development of Young Psychiatrists in 2018 (Jakarta, Indonesia) and the 1st REBAMP Conference in 2019 (Tainan, Taiwan). He has got several awards like WPA Best Presentation Award (2017), Best Poster Award (2019). He has several research works and publications. Dr. A. S. M. Morshed is the First and Current MD & CEO of Bangladesh Psychiatric Care Ltd.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030079',
        ],
        [
            'name' => 'Dr. Towhidul Islam',
            'img' => 'img/psychiatrists/towhid.png',
            'bmdc' => 'A43566',
            'qual' => 'MBBS, BCS (Health), MD (Psychiatry)',
            'designation' => 'Assistant Professor & Consultant,Department of Psychiatry,Sir Salimullah Medical College',
            'specialty' => 'Adult Psychiatry, Sexual Medicine & Psychotherapy',
            'hours' => 'Saturday, Tuesday & Friday 5:00 pm to 9:00 pm',
            'bio' => "Dr. Towhidul Islam obtained his post graduation, MD in Psychiatry from Bangladesh Medical University in 2017. After passing MBBS, he joined Bangladesh Civil Service, currently working as Assistant Professor & Consultant in the Department of Psychiatry, Sir Salimullah Medical College Mitford Hospital. Dr. Towhid was awarded a bursary by International Society of Sexual Medicine (ISSM) to attend European School of Sexual Medicine held in Budapest, Hungary, organized by European Society of Sexual Medicine in 2019. He was also awarded a scholarship by Young Psychiatrist Network to attend leadership and professional skill training in Athens, Greece, in 2018. Apart from treating other psychiatric disorders, he has keen interest in treating sexual disorders such as premature ejaculation, Erectile Dysfunctions and Hypoactive sexual desire disorders.",
            'videos' => [
                ['title' => 'মানসিক স্বাস্থ্য সংকটে প্রবীণরা', 'url' => 'https://youtu.be/R7tPpULCHlo'],
                ['title' => 'Medication in Psychiatric Disorders', 'url' => 'https://youtu.be/25ySJxlav-U'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030080',
        ],
        [
            'name' => 'Dr. Md. Rahanul Islam',
            'img' => 'img/psychiatrists/Rahanul_islam.png',
            'bmdc' => '',
            'qual' => 'MBBS, BCS (Health), MD (Psychiatry), International Certified Addiction Professional & Master Trainer',
            'designation' => 'Resident Psychiatrist in Central Drug Addiction Centre, Tejgaon, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday, Monday & Wednesday 7:00 pm to 10:00 pm',
            'bio' => "Dr. Md. Rahanul Islam graduated from Rajshahi Medical College on 2004 and joined health cadre of Bangladesh civil service on 2006. His journey with Psychiatry begins on 2009 as Clinical Assistant at the Pabna Mental Hospital, Pabna. Then he got his MD in Psychiatry on January 2016 from Bangladesh Medical University. In addition, he completed various national and international trainings. At present he is working as Resident Psychiatrist in Central Drug Addiction Centre, Tejgaon, Dhaka and involved with different ongoing research projects.",
            'videos' => [
                ['title' => 'Stress Management', 'url' => 'https://youtu.be/Acu4PgkWb_g'],
                ['title' => 'Social Skill Training', 'url' => 'https://youtu.be/RoMFNSwA1tg'],
                ['title' => 'Mindfulness', 'url' => 'https://youtu.be/uTUY4gvbOoA'],
                ['title' => 'How To Stay Focus', 'url' => 'https://youtu.be/Jo4_fTTvZoU'],
                ['title' => 'সমস্যা যখন হাত কাটা', 'url' => 'https://youtu.be/was7e0lnDC8'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030142',
        ],
        [
            'name' => 'Major( Dr) Md. Kamrul Hassan',
            'img' => 'img/psychiatrists/90.png',
            'bmdc' => 'A25101',
            'qual' => 'MBBS,FCPS',
            'designation' => 'Classified Specialist & Head of the Psychiatry Department, BGB Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry & Psychotherapy',
            'hours' => 'Sunday & Tuesday 1:00 pm to 3:00 pm',
            'bio' => 'Asst Prof Major( Dr) Md. Kamrul Hassan, Psychiatrist, is now working as a classified specialist of Psychiatry & Head of the Psychiatry Depertment  BGB Hospital, Dhaka,Bangladesh . After completion of MBBS from Dinajpur Medical College in 2009 & his internship in 2010, he joined & commissioned  in BD Army in 12 January 2011.He completed his post-graduation (FCPS) in Psychiatry in 2019 from Bangladesh College of Physicians and Surgeons (BCPS).He has a huge experience in the Psychiatric ground for about 12 years.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250036228',
        ],
        [
            'name' => 'Prof. Dr. Avra Das Bhowmik',
            'img' => 'img/psychiatrists/avra.png',
            'bmdc' => 'A27984',
            'qual' => 'MBBS, FCPS (Psychiatry)',
            'designation' => 'Ex. Director-cum-Professor, Department of Psychiatry, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry, Headache, Drug Addiction & Epilipsy',
            'hours' => 'Monday 4:00 pm to 9:00 pm',
            'bio' => 'OSD DG (Health) Ex. Director-cum-Professor, Department of Psychiatry National Institute of Mental Health & Hospital, Dhaka',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030143',
        ],
        [
            'name' => 'Dr. Hafizur Rahman',
            'img' => 'img/psychiatrists/7.png',
            'bmdc' => '',
            'qual' => 'MBBS, FCPS (Psychiatry)',
            'designation' => 'Associate Professor, Department of Psychiatry Bangladesh Medical University',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday & Tuesday 8:00 pm to 10:00 pm',
            'bio' => "Dr. Md. Hafizur Rahman Chowdhury completed MBBS from Sir Salimullah Medical College, Dhaka. He also accomplished FCPS (Psychiatry) from Bangladesh Medical University. He has more than 28 years experience in Psychiatry at different levels in Sir Salimullah Medical College and Mitford Hospital, National Institute of Mental Health, IPGMR and Bangladesh Medical University. Currently he is working as Associate Professor, Department of Psychiatry, Bangladesh Medical University (Bangladesh Medical University). Dr. Chowdhury can manage and provide evidence based treatment to Adult, Child & Adolescent and Geriatric Psychiatric patients. He is also skilled in Counseling, Individual Psychotherapy and Cognitive behaviour therapy.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030093',
        ],
        [
            'name' => 'Dr. Md. Shamsul Ahsan Maksud',
            'img' => 'img/psychiatrists/10.png',
            'bmdc' => 'A30070',
            'qual' => 'MBBS, M Phil (Psychiatry), FCPS (Psychiatry)',
            'designation' => 'Associate Professor,Bangladesh Medical University',
            'specialty' => 'Adult Psychiatry & Sexual Medicine',
            'hours' => 'Sunday & Tuesday 2:30 pm to 6:00 pm',
            'bio' => "Dr. Mohammad Shamsul Ahsan is a Psychiatrist, Sexual Medicine Specialist and Addiction Psychiatrist. He completed his MBBS from Chittagong Medical College in january 1999. He completed MPhil in Psychiatry in 2006 from Bangladesh Medical University (Bangladesh Medical University), FCPS in Psychiatry in 2010. Then he went to Oxford Summer School in 2011 to learn Sexual Medicine in June 2011. He attended Oxford Winter School in Milan in 2011. He took training from Ptof Kevan Wylie, then President World Association of Psychiatrist (WAS) at Porterbrook Clinic, Sheffield, UK. He took the fellowship exam on sexual Medicine in 2012 at Amsterdam, The Netherlands, December 2012. He obtained FECSM for the first time in Bangladesh. He also obtained a fellowship in sexology in 2014 conducted by European Federation of Sexology. He is currently President Elect, South Asian Society for Sexual Medicine (SASSM) since 2019. He is working as an Associate professor of Psychiatry, and Co-ordinator, Substance De-Addiction Clinic, Bangladesh Medical University. Dr Maksud is a National trainer in Addiction Counselling, Department of Narcotics Control, Bangladesh, he passed ICAP-I in 2016.",
            'videos' => [
                ['title' => 'Sex Headache', 'url' => 'https://youtu.be/ef5gdmvms6w'],
                ['title' => 'Transgender', 'url' => 'https://youtu.be/5jnQwXclhRk'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030073',
        ],
        [
            'name' => 'Dr. Panchanan Acharjee',
            'img' => 'img/psychiatrists/Dr_Panchanan_Acharjee.png',
            'bmdc' => 'A46533',
            'qual' => 'MBBS, BCS (Health), MD (Psychiatry)',
            'designation' => 'Associate Professor & Head, Department of Psychiatry, Chittagong Medical College & Hospital',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Friday 5:00 pm to 8:00 pm',
            'bio' => "Dr. Panchanan Acharjee is a psychiatrist working now in Chittagong Medical College & Hospital, Chattogram as an Associate Professor & Head of the Department of Psychiatry. He obtained his MBBS degree from Sylhet M.A.G. Osmani Medical College, Sylhet and completed internship there. Later, he did post-graduate training on Neurology, Nephrology and Medicine from the respective departments in Chittagong Medical College & Hospital. After 5 years of hardship, he obtained MD (Psychiatry) degree from Bangladesh Medical University (Bangladesh Medical University), Dhaka. He usually tries to serve his patients in best way with combination of evidence-based practice and bio-psycho-social approach. He tries his level best to remain non-judgmental and to ensure empathy to his patients. He continuously contributing to the scientific community with regular research activities, review activities in different reputed journals. He has several national and international publications.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030104',
        ],
        [
            'name' => 'Dr. Muntasir Maruf',
            'img' => 'img/psychiatrists/Dr._Maruf.png',
            'bmdc' => 'A40949',
            'qual' => 'MBBS, BCS (Health), FCPS (Psychiatry)',
            'designation' => 'Associate Professor (Psychiatry), National Institute of Mental Health, Dhaka',
            'specialty' => 'Addiction, Sexual dysfunctions',
            'hours' => 'Sunday, Tuesday, Thursday 6:00 pm to 9:00 pm',
            'bio' => "Associate Professor of Psychiatry at the Department of Community and Social Psychiatry in National Institute of Mental Health, Dhaka. Graduation (MBBS) from Dhaka Medical College in 2004. Post-graduate fellowship (FCPS) in Psychiatry in 2013. ICAP I – Treatment (International Certified Addiction Professional - Treatment) by Global Centre for Credentialing and Certification in 2022. Young Psychiatrists Fellowship Award of World Psychiatric Association, Asian Federation of Psychiatric Associations and World Association of Social Psychiatry, International Society for Sexual Medicine and ASEAN Federation for Psychiatry and Mental Health. Young Researcher Award of Global Research and Development Services. 15 articles as principal author and 31 as co-author in various national and international scientific journals. Presentation of scientific papers in national and international conferences held in Bangladesh, India, Srilanka, Thailand, China and Philippines.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030145',
        ],
        [
            'name' => 'Dr. S M Atikur Rahman',
            'img' => 'img/psychiatrists/Atikur_Rohman.png',
            'bmdc' => 'A35103',
            'qual' => 'MBBS, MD (Psychiatry)',
            'designation' => 'Assistant Professor, Department of Psychiatry, Bangladesh Medical University, Dhaka',
            'specialty' => 'Addiction & Family Issues Psychotherapy',
            'hours' => 'Saturday – Wednesday 2:00 pm to 4:00 pm',
            'bio' => "Assistant Professor, Bangladesh Medical University. MBBS, M.Phil (Psych). Assistant Professor, Department of Psychiatry, Bangladesh Medical University, Dhaka.",
            'videos' => [
                ['title' => 'Couple Care', 'url' => 'https://youtu.be/q2J9vb0J6XY'],
                ['title' => 'Relationship', 'url' => 'https://youtu.be/c-SJkUkSLy0'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030117',
        ],
        [
            'name' => 'Dr. Md. Mahbub Hasan Bappi',
            'img' => 'img/psychiatrists/MahbubHasanBappi.png',
            'bmdc' => 'A50831',
            'qual' => 'MBBS, BCS (Health), MD (Psychiatry)',
            'designation' => 'Psychiatrist, National Institute of Mental Health, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday – Thursday 7:00 pm to 9:00 pm',
            'bio' => 'Dr. Md. Mahbub Hasan Bappi is a Psychiatrist working in National Institute of Mental Health, Dhaka. He obtained MBBS graduation from Rajshahi Medical College and MD in Psychiatry from Bangladesh Medical University (Bangladesh Medical University). He has keen interest in Depression disorder & suicide.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030131',
        ],
        [
            'name' => 'Dr. Shahana Parveen',
            'img' => 'img/psychiatrists/87.png',
            'bmdc' => 'A29773',
            'qual' => 'MBBS, MD (Psychiatry)',
            'designation' => 'Associate Professor, Department of Psychiatry, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Friday 4:00 pm to 8:00 pm',
            'bio' => 'Associate Professor, Department of Psychiatry National Institute of Mental Health & Hospital, Dhaka',
            'videos' => [
                ['title' => 'Othello Syndrome', 'url' => 'https://youtu.be/vA3m3IrvrQ0'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030102',
        ],
        [
            'name' => 'Dr. Saifun Nahar',
            'img' => 'img/psychiatrists/13.png',
            'bmdc' => 'A37551',
            'qual' => 'MBBS, MD (Psychiatry)',
            'designation' => 'Associate Professor, Department of Psychiatry, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry & Drug Addiction',
            'hours' => 'Sunday & Friday 4:00 pm to 8:00 pm',
            'bio' => 'Associate Professor, Department of Psychiatry National Institute of Mental Health & Hospital, Dhaka',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030101',
        ],
        [
            'name' => 'Dr. Samina Haque',
            'img' => 'img/psychiatrists/s-removebg-preview.png',
            'bmdc' => '',
            'qual' => 'MBBS, MD (Children and Adolescent Psychiatry)',
            'designation' => '',
            'specialty' => 'Child & Adolescent Psychiatry',
            'hours' => 'Everyday 11:00 am to 2:00 pm & 7:00 pm to 10:00 pm',
            'bio' => 'Dr. Samina Haque is a Child & Adolescent psychiatrist currently working as consultant in Bangladesh Psychiatric Care. She obtained MD in child and adolescent psychiatry from Bangladesh Medical University. She passed MBBS from University of Dhaka. She has a special interest in managing emotional and behavioral problems of children, addictive behaviors such as mobile and gaming addiction among adolescents. Dr. Samina also consults children with diagnosed or suspected Autism spectrum Disorders.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030110',
        ],
        [
            'name' => 'Dr. Afroza Rahman Lopa',
            'img' => 'img/psychiatrists/Lopa.png',
            'bmdc' => '',
            'qual' => 'MBBS, BCS(Health), MD (Psychiatry)',
            'designation' => 'Consultant,National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry, Sexual Medicine & Psychotherapy',
            'hours' => 'Saturday – Thursday 4:00 pm to 7:00 pm',
            'bio' => 'Dr. Afroza Rahman Lopa is a Psychiatrist of National Institute of Mental Health. She completed her MBBS for Birdem (Ibrahim Medical College) in 2011. Then she joined Bangladesh Civil Service (BCS) in 2014. Later on, in 2016 she started to do MD (Psychiatry) course under Bangladesh Medical University. She completed MD (Psychiatry) in 2021 (January). She Joined as a Psychiatrist in National Institute of Mental Health on March, 2021.',
            'videos' => [
                ['title' => 'Headache Due to Mental Illness', 'url' => 'https://youtu.be/8in9Oox2zx4'],
                ['title' => 'Yaba Addiction', 'url' => 'https://youtu.be/mewarILk_0g'],
                ['title' => 'Othello Syndrome', 'url' => 'https://youtu.be/m2hfWiQsZpY'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030147',
        ],
        [
            'name' => 'Dr. Rubina Hossain',
            'img' => 'img/psychiatrists/Rubina.png',
            'bmdc' => 'A77875',
            'qual' => 'MBBS, FCPS (Psychiatry)',
            'designation' => 'Assistant Professor, US Bangla Medical College & Hospital',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday, Monday, Wednesday 6:00 pm to 8:30 pm',
            'bio' => 'Dr. Rubina Hossain is a hardworking and enthusiastic psychiatrist rendering her time and skill in the betterment of mentally ill patients. She has a keen interest in developing and expanding psychiatric services in the country. Being an active member of the Scientific Committee of Bangladesh Association of Psychiatrists (BAP), she has organized and moderated international conferences on Psychiatry, national and international webinars. She is also the Assistant Editor of the Official Journal of National Institute of Mental Health, Archives of NIMH and has active participation in research activities and has several publications. She completed her graduation from Bangladesh Medical College, Dhaka and took 4 years of training from National Institute of Mental Health and completed FCPS in Psychiatry.',
            'videos' => [
                ['title' => 'Gaming/Pornographic Addiction (Part-1)', 'url' => 'https://youtu.be/wda0Y8r0nQQ'],
                ['title' => 'Gaming/Pornographic Addiction (Part-2)', 'url' => 'https://youtu.be/U_ECarNrqhM'],
                ['title' => 'Personality Disorder', 'url' => 'https://youtu.be/Ju0dlPVaJsw'],
                ['title' => 'Pathological Jealousy', 'url' => 'https://youtu.be/t0BLMLIjegs'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030086',
        ],
        [
            'name' => 'Dr. Sadia Afrin',
            'img' => 'img/psychiatrists/Sadia_Afrin.jpg',
            'bmdc' => 'A59608',
            'qual' => 'MBBS, MD (Psychiatry)',
            'designation' => 'Assistant Professor, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Child and Adolescent Psychiatry',
            'hours' => 'Saturday, Monday, Wednesday 5:00 pm to 9:00 pm; Friday 10:00 am to 2:00 pm',
            'bio' => "Dr. Sadia Afrin is a renowned Child and Adolescent Psychiatrist working as Assistant Professor, Child and Adolescent Psychiatry Department of National Institute of Mental Health & Hospital. She has been awarded the President's Gold Medal by getting the highest marks in MD Course in 2022.",
            'videos' => [
                ['title' => 'Attention Deficit Hyperactivity Disorder (ADHD)', 'url' => 'https://youtu.be/4rtW42ec9P0'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030152',
        ],
        [
            'name' => 'Dr. Jebun Nahar',
            'img' => 'img/psychiatrists/jebun.png',
            'bmdc' => 'A-61698',
            'qual' => 'MBBS(DMC), BCS(Health), MD(BMU)',
            'designation' => 'Assistant Professor,Child, Adlescent & Family Psychiatry, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Child and Adolescent Psychiatry',
            'hours' => 'Saturday, Monday, Wednesday 5:00 pm to 9:00 pm; Friday 10:00 am to 2:00 pm',
            'bio' => 'Dr. Jebun Nahar is a renowned Child, Adlescent & Family Psychiatrist working as Assistant Professor, Child and Adolescent Psychiatry Department of National Institute of Mental Health & Hospital.',
            'videos' => [
                ['title' => 'Attention Deficit Hyperactivity Disorder (ADHD)', 'url' => 'https://youtu.be/4rtW42ec9P0'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030118',
        ],
        [
            'name' => 'Dr. Sifat E Syed',
            'img' => 'img/psychiatrists/Sifat-E-Syed2.png',
            'bmdc' => 'A46354',
            'qual' => 'MBBS, FCPS (Psychiatry), FCPS (Child & Adolescent Psychiatry)',
            'designation' => 'Assistant Professor, Department of Psychiatry, Bangladesh Medical University',
            'specialty' => 'Child Psychiatry',
            'hours' => 'Saturday 3:00 pm to 7:00 pm',
            'bio' => 'Dr. Sifat E Syed is a dedicated specialist in Child and Adolescent Psychiatry, currently serving as an Assistant Professor at the Department of Psychiatry, Bangladesh Medical University (BMU). With over a decade of clinical experience in child psychiatry, she has been actively involved in teaching, curriculum development, and managing the specialized outpatient mental health clinic for children and adolescents. She has played a vital role in the MD Child and Adolescent Psychiatry program at BMU as a faculty member and Phase A Manager, contributing significantly to academic coordination and examination processes. Dr. Sifat is also deeply engaged in mental health awareness and advocacy, conducting sessions in educational institutions and working as a master trainer for the WHO mhGAP program and as a regular resource person for UNICEF on adolescent mental health. Internationally, she represents Bangladesh as the national correspondent for IACAPAP and serves as an advisor for CAMSAN. Her academic accomplishments include an FCPS in Psychiatry, ongoing specialization in Child and Adolescent Psychiatry, and prestigious recognitions such as the Donald J. Cohen Fellowship (Canada, 2016), the JSPN Fellowship (Japan, 2015), and the Prof. Hidayetul Islam Gold Medal (2019). As a researcher, Dr. Sifat has authored and co-authored numerous publications in both national and international journals, focusing on behavioral disorders, parental mental health, and adolescent well-being. She has also held key organizational roles, including Treasurer and Academic Secretary of the Bangladesh Association for Child and Adolescent Mental Health (BACAMH), and Scientific Affairs Secretary of the Bangladesh Association of Psychiatrists (BAP). Dr. Sifat E Syed continues to be a passionate advocate for advancing child mental health through evidence-based clinical practice, research, and professional collaboration..',
            'videos' => [
                ['title' => 'Device Addiction', 'url' => 'https://youtu.be/-UQ8Yew3Oo8'],
                ['title' => 'Internet Addiction', 'url' => 'https://youtu.be/B-RbRLRxtyY'],
                ['title' => 'Sleep Disorder', 'url' => 'https://youtu.be/CuRyxc5Dmgc'],
                ['title' => 'Attention Deficit Hyperactivity Disorder', 'url' => 'https://youtu.be/DMbbm1n3msI'],
                ['title' => 'Hysteria', 'url' => 'https://youtu.be/NxJCDl7n5ow'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030094',
        ],
        [
            'name' => 'Dr. Md. Abdullah Al Mamun',
            'img' => 'img/psychiatrists/AbdullaAlMamun.png',
            'bmdc' => '',
            'qual' => 'MBBS, BCS(Health), MD (Psychiatry)',
            'designation' => 'Assistant Professor , National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry, Sexual Medicine & Psychotherapy',
            'hours' => 'Saturday – Wednesday 4:00 pm to 7:00 pm',
            'bio' => 'Dr. Md. Abdullah Al Mamun is currently working as registrar in National Institute of Mental Health, Dhaka. He passed MBBS from Rajshahi Medical College. He obtained MD in Psychiatry from National Institute of Mental Health.',
            'videos' => [
                ['title' => 'Psychiatric Medicine & Side Effects', 'url' => 'https://youtu.be/yc6lQba1t0U'],
                ['title' => 'Depression', 'url' => 'https://youtu.be/LghlQu_mNnc'],
                ['title' => 'Divorce', 'url' => 'https://youtu.be/JjWyDjcouss'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030191',
        ],
        [
            'name' => 'DR. (LT COL) S M ASHEK UDDIN BHUIYAN',
            'img' => 'img/psychiatrists/ashek.png',
            'bmdc' => 'A44696',
            'qual' => 'MBBS, FCPS (Psychiatry)',
            'designation' => 'Therapist & Classified Psychiatrist, Department of Psychiatry, Combined Military Hospital (CMH), Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday, Tuesday & Friday 5:00 pm to 9:00 pm',
            'bio' => 'Prominent Psychiatrist DR. (LT COL) S M ASHEK UDDIN BHUIYAN MBBS, FCPS (Psychiatry), Therapist & Classified Psychiatrist, Department of Psychiatry, Combined Military Hospital (CMH), Dhaka consults at Bangladesh Psychiatric Care Ltd.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030228',
        ],
        [
            'name' => 'Dr. Taiyeb Ibna Zahangir',
            'img' => 'img/psychiatrists/Taiyeb.png',
            'bmdc' => '',
            'qual' => 'MBBS (DMC), BCS(Health), MD (Psychiatry), MACP (USA)',
            'designation' => 'Assistant Professor, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Friday 10:00 am to 4:00 pm',
            'bio' => 'Dr. Taiyeb Ibna Zahangir is a Psychiatrist in Dhaka. He obtained Bachelor of Medicine, Bachelor of Surgery (MBBS) from Dhaka Medical College. His qualification is MBBS, BCS (Health), MD (Psychiatry), MACP (USA). He is a Consultant of Psychiatry at National Institute of Mental Health & Hospital. He regularly provides treatment to his patients at Bangladesh Psychiatric Care.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030122',
        ],
        [
            'name' => 'Dr. Md. Tayabur Rahman',
            'img' => 'img/psychiatrists/Tayabur_Rahman.png',
            'bmdc' => '',
            'qual' => 'MBBS, BCS (Health), MD (Psychiatry)',
            'designation' => 'Assistant Professor, National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Adult Psychiatry',
            'hours' => 'Saturday – Thursday 4:00 pm to 6:00 pm',
            'bio' => 'Dr. Tayabur Rahman is a young Psychiatrist working as a Registrar at National Institute of Mental Health & Hospital, Dhaka. After graduating from Dhaka Medical College, he got his MD in Psychiatry from Bangladesh Medical University. He has unique experience as a UN peacekeeper in Haiti. Habitual speaker, cultural enthusiast Dr. Rahman has been involved in different academic and extracurricular activities throughout his career. He is a potential mental health educator on various online and offline platform. Multitasker Dr. Rahman has keen interest in different Anxiety disorders, Psychosexual Health and Neuropsychiatry.',
            'videos' => [
                ['title' => 'Panic Attack', 'url' => 'https://youtu.be/yT8dWh-I0ls'],
                ['title' => 'Self Harm', 'url' => 'https://youtu.be/O1yjytHEP7o'],
            ],
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030153',
        ],
        [
            'name' => 'Dr. Mohtasham Hasan',
            'img' => 'img/psychiatrists/Mohtasham.png',
            'bmdc' => 'A-52731',
            'qual' => 'MBBS, BCS (Health), MD (Child & Adolescent Psychiatry)',
            'designation' => 'National Institute of Mental Health & Hospital, Dhaka',
            'specialty' => 'Child & Adolescent Psychiatry',
            'hours' => 'Saturday, Sunday, Monday, Wednesday & Thursday 6:00 pm to 9:00 pm',
            'bio' => 'National Institute of Mental Health & Hospital, Dhaka.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030130',
        ],
        [
            'name' => 'Dr. Mushfique Mahmud',
            'img' => 'img/psychiatrists/Mush.jpg',
            'bmdc' => 'A-52731',
            'qual' => 'MBBS, MCPH(Psychiatry),Consultant (Psychiatrist)',
            'designation' => 'WHO',
            'specialty' => 'Psychiatry',
            'hours' => 'Sunday, Monday, Wednesday & Thursday 6:00 pm to 9:00 pm',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250036621',
        ],
        [
            'name' => 'Dr. Noor Ahmed Giasuddin Sadi',
            'img' => 'img/psychiatrists/Sadi.png',
            'bmdc' => '',
            'qual' => 'MBBS, M Phil (Psychiatry), M Sc (Mental Health Policy & Services)',
            'designation' => 'Associate Prof. and Head, Psychiatry, Dhaka Medical College',
            'specialty' => 'Psychiatry',
            'hours' => 'Sunday and Tuesday  2:30 pm to 5:00 pm',
            'bio' => "Dr. Noor Ahmed Giasuddin Sadi, worked at the Department of Psychiatry of Dhaka Medical College and Bangladesh Medical University (BMU) for five years after passing MBBS in 2001 from Dhaka Medical College. He Completed M. Phil (Psychiatry) from BMU in 2006. He underwent training course for Young Psychiatrists in Japan in 2008 under PRCP fellowship. He worked in Mental Hospital, Pabna as Resident MO and consultant for 2 years during 2008-2010. He passed MSc in Mental Health Policy and Services in 2013 from New university of Lisbon, Portugal with a full scholarship from WHO.In 2014 he received 1 year long training (GCSRT) on Medical Epidemiology from Harvard Medical School. He delivered scientific presentations in international seminars in Japan, South Korea, Taiwan, Portugal and Bangladesh during 2008-2022.He has more than fifteen scientific publications in national and international journals. Since 2010 he has been involved in teaching Psychiatry to medical Students.
            Currently he is Associate Professor and Head of Psychiatry Department of Dhaka Medical College & Hospital.",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037659',
        ],
        [
            'name' => 'Prof. Dr. Md. Faruk Hossain',
            'img' => 'img/psychiatrists/faruk.png',
            'bmdc' => 'A-33803',
            'qual' => 'MBBS, MCPS (Psychiatry), FCPS (Psychiatry),Registered PSysician, GMC, UK',
            'designation' => 'Professor and Head of Psychiatry, Enam Medical College,Savar,Dhaka',
            'specialty' => 'Psychiatry',
            'hours' => 'Monday and Wednesday 5:00 pm to 8:00 pm',
            'bio' => "
Prof Dr Md Faruk Hossain is a leading Bangladeshi psychiatrist and academic, currently serving as Professor and Head of the Department of Psychiatry at Enam Medical College since 2024. He completed his MBBS in 2001 from Mymensingh Medical College and began his career with the National Heart Foundation in 2002 as a Research Assistant. After gaining GMC registration in the United Kingdom in 2006, he worked for icddr,b as a Project Research Physician for some time. Then he advanced his career through four years of postgraduate training in psychiatry at NIMH and BMU. He also completed a course on Psychotherapy and Counselling from the Department of Psychiatry, BMU.
He earned the MCPS in 2011 and the FCPS in 2016, solidifying his standing as a specialist in mental health. His academic appointments include key roles at Khwaja Yunus Ali Medical College (2012–2018) and Enam Medical College, where he joined as Associate Professor in 2018.
Prof Hossain has contributed nationally as a working group member for BAP guidelines on the management of Schizophrenia, Bipolar Disorders, Anxiety Disorders and Depressive Disorders, and remains active in professional associations and psychiatric education across Bangladesh.
",
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037925',
        ],
        [
            'name' => 'Dr. Murin Hossain',
            'img' => 'img/psychiatrists/murin.png',
            'bmdc' => '',
            'qual' => 'MBBS, BCS(Health), MD(Child & Adolescent Psychiatry)',
            'designation' => 'Psychiatrist',
            'specialty' => 'Psychiatry',
            'hours' => 'Thursday and Friday 3:00 pm to 9:00 pm',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037927',
        ],
    ];
    ?>

    <!-- Consultants Carousel Section -->
    <div class="container py-5">
        <div class="section-title mb-5">
            <h5 class="position-relative d-inline-block text-primary text-uppercase">Expert Panel</h5>
            <h1 class="display-5 mb-0">Meet Our Expert & Veteran Psychiatrists</h1>
            <p class="lead consultants-desc mb-4" style="max-width:100%;width:100%;">
                We aim to provide world class mental health services by a team of experienced and globally recognized
                <b>35+ Psychiatrists</b>. Our consultants provide <b>Online &amp; (face to face)</b> Psychiatric
                Consultations for any kind of mental health disorders.
            </p>
        </div>

        <!-- Carousel Wrapper -->
        <div class="consultant-carousel-wrapper"
            style="position:relative; display:flex; align-items:center; justify-content:center;">

            <!-- Left Arrow Button -->
            <button class="consultant-arrow prev" aria-label="Previous" type="button" style="z-index: 2;">
                <!-- SVG ... -->
            </button>

            <!-- Owl Carousel -->
            <div class="owl-carousel consultant-carousel">
                <?php foreach ($consultants as $c): ?>
                    <?php
                    // Appointment link
                    $applink = '';
                    if (!empty($c['appointment'])) {
                        $applink = trim((string) $c['appointment']);
                    } elseif (!empty($c['doctor_no'])) {
                        $applink = $APPOINTMENT_BASE . '?P80_DOCTOR_NO=' . rawurlencode($c['doctor_no']);
                    } elseif (!empty($DEFAULT_APPOINTMENT_URL)) {
                        $applink = trim((string) $DEFAULT_APPOINTMENT_URL);
                    }

                    // Profile link -> doctor-profile.php?doctor=DRxxxx
                    $doctorCode = '';
                    if ($applink !== '')
                        $doctorCode = bpcl_extract_doctor_code($applink);
                    if ($doctorCode === '' && !empty($c['doctor_no']))
                        $doctorCode = trim((string) $c['doctor_no']);

                    $profileUrl = ($doctorCode !== '') ? ($PROFILE_BASE . rawurlencode($doctorCode)) : '';
                    ?>

                    <!-- ✅ Clean card: removed all old modal/eye related data-* -->
                    <div class="consultant-card rounded shadow-sm position-relative text-center">

                        <img src="<?= htmlspecialchars($c['img']) ?>" class="consultant-img"
                            alt="<?= htmlspecialchars($c['name']) ?>" loading="lazy">

                        <div class="p-3">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($c['name']) ?></h6>
                            <p class="small text-muted mb-1"><?= htmlspecialchars($c['qual']) ?></p>
                            <p class="text-secondary small mb-0"><?= htmlspecialchars($c['designation']) ?></p>
                        </div>

                        <!-- Overlay for hover buttons -->
                        <div class="consultant-hover-overlay">

                            <!-- ✅ New: View Profile button -->
                            <?php if ($profileUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($profileUrl, ENT_QUOTES) ?>" class="consultant-btn btn-profile"
                                    title="View Profile">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-profile disabled" style="pointer-events:none;opacity:.55"
                                    title="Profile not available">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </span>
                            <?php endif; ?>

                            <!-- Appointment -->
                            <?php if ($applink !== ''): ?>
                                <a href="<?= htmlspecialchars($applink, ENT_QUOTES) ?>" class="consultant-btn btn-appointment"
                                    target="_blank" rel="noopener">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-appointment disabled" style="pointer-events:none;opacity:.5"
                                    title="Link coming soon">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </span>
                            <?php endif; ?>

                            <!-- Watch Video -->
                            <a href="#" class="consultant-btn btn-video"
                                data-videos='<?= htmlspecialchars(json_encode($c["videos"] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT)); ?>'
                                data-name="<?= htmlspecialchars($c['name']) ?>" data-bs-toggle="modal"
                                data-bs-target="#videoModal">
                                <i class="bi bi-play-circle"></i>
                                <span>Watch Video</span>
                            </a>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right Arrow Button -->
            <button class="consultant-arrow next" aria-label="Next" type="button" style="z-index: 2;">
                <!-- SVG ... -->
            </button>

        </div>
        <!-- END Carousel Wrapper -->

        <!-- Mobile Nav and other navs ... -->
    </div>


    <!-- Psychologists -->
    <?php

    $psychologists = [
        [
            'name' => 'Professor Dr. Mahmudur Rahman',
            'img' => 'img/psychologists/Mahmudur Rohman.jpg',
            'qual' => 'BSc (Psychology), MSc (Psychology), PhD (Development of psychology), post Doctoral training (clinical psychology), certificate (Hypnotherapy)',
            'designation' => 'Professor (Retd), Department of Clinical Psychology, Dhaka University, Dhaka',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030123'
        ],
        [
            'name' => 'Dr. Md. Shahanur Hossain',
            'img' => 'img/psychologists/Shanur Hossain-01.png',
            'qual' => 'MS, M.Phil & PhD (Clinical Psychology), Clinical Neuropsychologist.',
            'designation' => 'Associate professor & Chairman, Department of Clinical Psychology, University of Dhaka. Overseas Honorary Associate, Halliday Quinn Ltd. UK.',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030121'
        ],
        [
            'name' => 'Dr. Shelina Fatema Binte Shahid',
            'img' => 'img/psychologists/Shelina.png',
            'qual' => 'BSc (Psychology), MSc (Psychology), M.Phil. (Clinical Psychology), Ph.D. (Clinical Psychology)',
            'designation' => 'Assistant Professor (Clinical psychologist), Department of Psychiatry (BMU)',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030124'
        ],
        [
            'name' => 'Dr. Md. Zahir Uddin',
            'img' => 'img/psychologists/zahir.png',
            'qual' => 'BSc (Psychology), MSc (Clinical Psychology), MPhil (Clinical Psychology), PhD',
            'designation' => 'Assistant Professor, Department of Psychotherapy, National Institute of Mental Health, Dhaka',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030125'
        ],
        [
            'name' => 'Hazera Khatun',
            'img' => 'img/psychologists/Hajera_Khatun.png',
            'qual' => 'B.Sc. Hon (Psychology, DU), M.S.C (Clinical Psychology), MPhil (Clinical Psychology, DU)',
            'designation' => '',
            'bio' => 'Ms. Hazera Khatun is a seasoned Clinical Psychologist with extensive experience in psychotherapy, counseling, supervision, and mental health advocacy across both institutional and community settings. With an M.Phil. in Clinical Psychology from the University of Dhaka, she is currently practicing psychotherapy at CREA in Adabor, Dhaka, and also serves as a psychologist at Dhaka Residential Model College. In addition, she is a guest lecturer in the Masters in Rehabilitation Science (MRS) program at CRP-Savar. Ms. Hazera is skilled in multiple therapeutic approaches including Cognitive Behavioral Therapy (CBT), Dialectical Behavior Therapy (DBT), Systemic Family Therapy (SFT), child and adolescent therapy, and psychodrama. Over the years, she has held significant roles at institutions like Nasirullah Psychotherapy Unit, Brain and Life Hospital, Life and Light Hospital, BRCT, and Dhaka University’s Student Counseling Center, providing a wide range of psychotherapeutic interventions including individual, group, couple, and family therapy. She is also actively engaged in research, training, and supervision, having provided clinical supervision to MS students and conducted workshops on family therapy, anger and stress management, and other psychological topics. Her training includes certifications in psychodrama, trauma therapy, music and drama therapy, and psychosocial care for disaster victims. She has presented her research at several national and international conferences and has co-authored peer-reviewed publications in psychological journals. A general member of the Bangladesh Clinical Psychology Society since 2009, Ms. Hazera continues to contribute to the advancement of mental health care in Bangladesh with dedication and multidisciplinary expertise.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030092"
        ],
        [
            'name' => 'Mst. Selina Parvin',
            'img' => 'img/psychologists/Selina parvin.png',
            'qual' => 'MSC (Clinical Psychology), M.Phil. (Clinical Psychology)',
            'designation' => 'Clinical Psychologist, Dhaka University',
            'bio' => 'Mst. Selina Parvin is a highly experienced Clinical Psychologist with over two decades of dedicated practice in the field of mental health, particularly in psychotherapy, child psychology, and family therapy. She is currently serving as a Clinical Psychologist at the Nasirullah Psychotherapy Unit, Department of Clinical Psychology, University of Dhaka, where she has been providing individual, couple, and family therapy since 2013. She also works as a Mentor at the Children’s Precision Neuro-Health Center of NeuroGen, where she supervises and trains professionals, conducts psychological assessments, and provides behavioral therapy for children and parents. Additionally, she is a Consultant Clinical Psychologist at Therapy Station, an autism rehabilitation center, focusing on assessment and intervention for neurodevelopmental disorders. Selina Parvin has a longstanding role as a panel psychologist for the Canadian and Australian embassies and also offers psychotherapy in private practice, including CBT, DBT, and systemic family therapy. She provides clinical supervision to trainee psychologists to support their professional growth. Her previous roles include serving as Clinical Psychologist at Beautiful Mind (Uttara) and as a student counselor at the University of Dhaka. She has extensive training in areas such as dialectical behavior therapy, systemic and family therapy, special education, and drug dependency. Her research on the psychological management of autistic children reflects her strong commitment to neurodevelopmental care. Academically, she holds an M.Phil. and MS in Clinical Psychology from the University of Dhaka and a B.Sc. in Psychology from National University. A general member of the Bangladesh Clinical Psychology Society (BCPS) since 2008, Selina Parvin continues to make a meaningful impact through her therapeutic work, clinical supervision, and advocacy for inclusive mental health services in Bangladesh.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030095"
        ],
        [
            'name' => 'Husnay Ara Begum',
            'img' => 'img/psychologists/Hosneara.png',
            'qual' => 'BSc (Psychology), M.Sc. (Clinical Psychology), M Phil (Clinical Psychology)',
            'designation' => 'Mindfulness practitioner, Family and couple therapist, Clinical Psychologist, Dhaka University, Dhaka',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030126"
        ],
        [
            'name' => 'Mst. Swampa',
            'img' => 'img/psychologists/9.png',
            'qual' => 'MS in Clinical Psychology (DU), M.Phil in Clinical Psychology (DU)',
            'designation' => 'Clinical Psychologist, Dhaka University',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030128"
        ],
        [
            'name' => 'Liza Akter',
            'img' => 'img/psychologists/Liza Akter.png',
            'qual' => 'B.S. (Honors), Psychology (DU), M.S & MPhil, Department of Clinical Psychology, University of Dhaka',
            'designation' => 'Clinical Psychologist, Dhaka University',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030137"
        ],
        [
            'name' => 'Fatema Tuz Zohra',
            'img' => 'img/psychologists/Fatematuz_Johora.png',
            'qual' => 'BSc (Psychology), M.Sc (Psychology), M.S (Clinical Psychology), M.Phil. Researcher (Part-1)',
            'designation' => 'Clinical Psychologist, Bangladesh Psychiatric Care Limited',
            'bio' => 'Fatema-Tuz-Zohora is a skilled Clinical Psychologist and psychotherapist with extensive experience in counseling, mental health intervention, teaching, and academic leadership. She holds a Master’s degree in Clinical Psychology from the University of Dhaka and is currently pursuing her M.Phil. from the same department. Fatema currently serves as a Consultant and Psychotherapist at Bangladesh Psychiatric Care Ltd., while also providing part-time counseling services to students and staff at Central Women’s University and the Nasirullah Psychotherapy Unit (NPU), University of Dhaka. Previously, she contributed to USAID’s mental health project through icddr,b by offering virtual support to COVID-19 patients and healthcare providers across 10 districts. Her clinical experience spans over three years at prominent institutions including NIMH, DMCH, and Sir Salimullah Medical College, focusing on adult, adolescent, and child mental health issues. Fatema has also served in key academic and administrative positions such as Assistant Professor and Coordinator at UODA and Head of the Psychology Department at CODA, where she was also involved in research, student guidance, and curriculum management. She has received comprehensive training in CBT, DBT, systemic family therapy, couple therapy, suicide crisis intervention, and psycho-sexual dysfunction, and has facilitated workshops on stress management, anger control, and social skill development. She has also actively participated in national conferences organized by the Bangladesh Clinical Psychology Society. With strong competencies in assessment, psychotherapy, psychometric testing, and training facilitation, Fatema-Tuz-Zohora continues to contribute meaningfully to the mental health landscape in both clinical and academic settings in Bangladesh.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030096"
        ],
        [
            'name' => 'Rozina Begum GMBPsS',
            'img' => 'img/psychologists/83.png',
            'qual' => 'MS in Clinical Psychology (DU), M.Sc. in Psychology (NU), B.Sc (Hons) in Psychology (NU), ICAP-I (GCCC), Psychotherapy (BMU)',
            'designation' => 'Psychologist & International Addiction Professional, Member - British Psychological Society',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030129"
        ],
        [
            'name' => 'Md. Abu Zahid Hasan',
            'img' => 'img/psychologists/neel1.png',
            'qual' => 'BSc (Psychology), MSc (Clinical Psychology), Art Therapy (ICPEM), Addiction Professional (ICAP), Psychologist & Psychotherapist',
            'designation' => 'Assistant Clinical Psychologist',
            'bio' => 'Md. Abu Zahid Hasan is a dynamic mental health professional with multidisciplinary expertise as an Assistant Clinical Psychologist, Art Therapist, and Addiction Specialist. He holds an M.Sc. in Clinical Psychology from the University of Dhaka and has completed a diploma in Art Therapy from the Indian Council for Professional Education Mission (ICPEM), India. Currently, he serves in multiple roles including Consultant Psychologist at BRB Hospital, Clinical Psychologist at Bangladesh Psychiatric Care Ltd., Psychological Consultant at Uttara University, and Trainer in Workplace Wellbeing Management at UCEP Bangladesh. He also works extensively in the field of addiction recovery as a specialist at Hills Treatment Center and has prior experience as a program officer and clinical psychologist at Nasirullah Psychotherapy Unit, University of Dhaka. Notably recognized as the first formally trained Art Therapist in Bangladesh, Zahid Hasan is also the country’s first online newspaper writer focused on art therapy. His pioneering contributions include winning second prize in the Tarek Masud Short Film Contest and receiving a research fellowship from the Bangladesh Film Archive. With over a decade of experience, he combines psychological science with creativity and technology to promote mental health in innovative ways. Known for his dedication and motivational approach, he continues to shape the mental health landscape through therapy, training, counseling, and advocacy across diverse populations.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030097"
        ],
        [
            'name' => 'Nasima Akter',
            'img' => 'img/psychologists/Nasima.png',
            'qual' => 'BSc (Psychology), MSc (Psychology), MSS (Specialized Clinical Social Work), Diploma (Counseling)',
            'designation' => 'Child Psychologist and Psycho Social Counselor, Student Councilor, Sunnydale School',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030115"
        ],
        [
            'name' => 'Md. Abul Bashar',
            'img' => 'img/psychologists/abul.png',
            'qual' => 'BSc (Psychology), M.Sc (Clinical Psychology), Diploma in Sports Psychology, Sports Psychologist (BKSP)',
            'designation' => 'Counselor / Consultant Psychologist, Barisal Cadet College / Insight Psychosocial Care and Research',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030112"
        ],
        [
            'name' => 'Rahima Begum Shuma',
            'img' => 'img/psychologists/shuma.png',
            'qual' => 'BSS (Psychology), M.Sc (Psychology)',
            'designation' => 'Psychologist',
            'bio' => 'Rahima Begum is a compassionate and experienced Child Psychologist with over 12 years of expertise in child development, behavioral management, and mental health counseling. Currently working at Akij Foundation School and College since 2013, she provides psychological support to children, parents, and teachers, with a particular focus on inclusive education for students with special needs. She also served as a Child Psychologist at Bangladesh Psychiatric Care Ltd. (2023–2024), where she offered therapy and psychological assessments for children with emotional and behavioral challenges. Rahima holds a Master’s and Bachelor’s degree in Psychology from Eden Mohila College under National University. She has completed numerous certifications and trainings in Cognitive Behavioral Therapy (CBT), Creative Therapy, Neuro-Linguistic Programming (NLP), Autism and ADHD management, Play Therapy, Suicide Assessment, Psychological Assessment, Parenting Skills, and Inclusive Education through institutions such as Dhaka Shishu Hospital, University of Dhaka, and DEEP India. In addition to her clinical work, she conducts parent counseling, teacher training sessions, crisis intervention support, and awareness programs on mental health in school environments. Her dedication to children’s well-being is also reflected through her participation in psychometric assessments, behavior modification programs, and workshops on stress management, screen time regulation, and resilience building. She is a member of the Bangladesh Psychological Association (BPA) and Bangladesh Clinical Psychology Society (BCPS). Alongside her psychological work, Rahima is proficient in database design and graphics development for educational materials, and brings a creative, empathetic, and collaborative approach to enhancing child mental health and inclusive education in Bangladesh.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030098"
        ],
        [
            'name' => 'Abdullah Ziad',
            'img' => 'img/psychologists/Abdullah Ziad.png',
            'qual' => 'M.S & M. Phil (part-2) in Clinical Psychology, DU, MS & BS in Psychology, DU',
            'designation' => 'Asst. Clinical Psychologist, Dhaka University',
            'bio' => 'Abdullah Ziad is a dedicated mental health professional with specialized expertise in Cognitive Behavioral Therapy (CBT), Dialectical Behavior Therapy (DBT), and Applied Behavior Analysis (ABA), working extensively with children, adolescents, adults, and geriatric populations. He holds a Master of Science (MS) in Clinical Psychology from the University of Dhaka, where he is currently pursuing his M.Phil. in Clinical Psychology. Abdullah brings a rich background in clinical assessment, psychotherapy, and evidence-based interventions, complemented by his experience in psychometric testing using tools such as WISC-IV, WAIS-III, WIIPSI-III, PAI, and others. He is currently serving as a Child Psychologist at Shishu Bikash Kendra, 250 Bed General Hospital, Moulvibazar, and as a Clinical Psychologist at several renowned addiction treatment and rehabilitation centers in Sylhet and Moulvibazar. His prior clinical roles include trainee positions at Dhaka Medical College Hospital, BMU, NIMH, and the University of Dhaka’s Student Counseling and Guidance Office. He has also served as a Psychologist at HCMP-BRAC and began his research career as a Field Research Assistant at BRAC Institute of Educational Development. Fluent in Bangla and English with working knowledge of Arabic and Hindi, Abdullah Ziad is known for his ability to plan and lead impactful therapeutic sessions and psycho-education programs focused on anger, stress, crisis, addiction, and child behavior. His commitment to mental health service delivery, data analysis, and cross-cultural sensitivity makes him a valuable contributor to the psychological well-being landscape in Bangladesh.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030151"
        ],
        [
            'name' => 'Kanij Fatima Ritu',
            'img' => 'img/psychologists/Kaniz.png',
            'qual' => 'B.Sc & M.Sc (Psychology), M.Phil (Psychology), MSC (Clinical Social Work)',
            'designation' => 'Clinical Psychologist, Dhaka University',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030113"
        ],
        [
            'name' => 'Israt Jahan (Bithi)',
            'img' => 'img/psychologists/20.png',
            'qual' => 'M.S & M. Phil (part one) in Clinical Psychology DU, B. Sc in Psychology in DU',
            'designation' => 'Consultant Psychologist',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030132"
        ],
        [
            'name' => 'Tanwita Ghosh',
            'img' => 'img/psychologists/Tonnita Ghose.png',
            'qual' => 'MSC (Psychology), Psychotherapy (BMU), N.D.T (BMU), A.P (UTC)',
            'designation' => 'Psychologist, Psychotherapist & Addiction Professional',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030114"
        ],
        [
            'name' => 'Shayok Lohani',
            'img' => 'img/psychologists/loha.png',
            'qual' => 'MSS (SW, DU), M.Phil. (SW-Research DU)',
            'designation' => 'Psychotherapist',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030116"
        ],
        [
            'name' => 'Zeenat Shams',
            'img' => 'img/psychologists/Zee.jpeg',
            'qual' => 'M. Sc. Clinical Psychology (DU)',
            'designation' => 'Assistant Clinical psychologist',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030192"
        ],
        [
            'name' => 'Mushtary Begum',
            'img' => 'img/psychologists/mus.jpeg',
            'qual' => 'B.Sc. (Psychology), M.Sc. (Psychology)',
            'designation' => '',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030837"
        ],
        [
            'name' => 'Md. Badirujjaman Sumon',
            'img' => 'img/psychologists/Sumon.png',
            'qual' => 'MS in Clinical Psychology (DU), B.Sc in Psychology (JnU)',
            'designation' => 'Asst. Clinical Psychologist, Child Psychologist, Mugda Medical College Hospital, Dhaka',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030136"
        ],
        [
            'name' => 'Mahjareen Binta Gaffar',
            'img' => 'img/psychologists/gaffar.png',
            'qual' => 'M.Phil & M.S (Clinical Psychology) B. S (Psychology),University of Dhaka',
            'designation' => 'Clinical Psychologist, BPCL',
            'bio' => 'Mahjareen Binta Gaffar is a dedicated mental health professional with strong expertise in psychological assessment, including administering and interpreting intelligence tests and personality inventories. As a collaborative team member, Mahjareen works effectively with psychiatrists, and other mental health professionals. She is trained in CBT-based assessment and intervention, risk management, anger and stress management, social skills development, parenting support, group therapy, and child and adolescent mental health. She has completed advanced training in areas such as child psychometric testing, emotional intelligence, neuropsychological rehabilitation, mindfulness, and community mental health.',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037728"
        ],
        [
            'name' => 'Hasanuzzaman Al Bannah',
            'img' => 'img/psychologists/banna.png',
            'qual' => 'M.S in Clinical Psychology (DU), B.Sc in Psychology Rajshahi University',
            'designation' => 'Clinical Psychologist, BPCL',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030229"
        ],
        [
            'name' => 'Mahamud Hasan Rahat',
            'img' => 'img/psychologists/rahat.png',
            'qual' => 'M.Sc (Clinical and Counseling Psychology, JnU), B.Sc in Psychology,JnU',
            'designation' => 'Assistant Clinical Psychologist, BPCL',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037928"
        ],
        [
            'name' => 'Mobasshira Joarder',
            'img' => 'img/psychologists/mobassira.png',
            'qual' => 'M.S. in Counseling Psychology (DU), B.S. in Psychology(DU)',
            'designation' => 'Assistant Counseling Psychologist, BPCL',
            'bio' => '',
            'appointment' => "http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250037266"
        ],
    ];
    ?>

    <!-- Psychologists Carousel Section -->
    <div class="container py-5">
        <div class="section-title mb-5">
            <h5 class="position-relative d-inline-block text-primary text-uppercase">Expert Panel</h5>
            <h1 class="display-5 mb-0">Meet Our Psychologists</h1>
            <p class="lead consultants-desc mb-4" style="max-width:100%;width:100%;">
                Our experienced psychologists provide evidence-based assessments and therapy for a wide range of mental
                health needs.
            </p>
        </div>

        <div class="consultant-carousel-wrapper"
            style="position:relative; display:flex; align-items:center; justify-content:center;">

            <button class="consultant-arrow prev" aria-label="Previous" type="button" style="z-index:2;">
                <!-- SVG ... -->
            </button>

            <div class="owl-carousel consultant-carousel">
                <?php foreach ($psychologists as $c): ?>
                    <?php
                    // Appointment link
                    $applink = trim((string) ($c['appointment'] ?? ''));
                    if ($applink === '' && !empty($DEFAULT_APPOINTMENT_URL)) {
                        $applink = trim((string) $DEFAULT_APPOINTMENT_URL);
                    }

                    // Profile link -> doctor-profile.php?doctor=DRxxxx
                    $doctorCode = '';
                    if ($applink !== '')
                        $doctorCode = bpcl_extract_doctor_code($applink);
                    if ($doctorCode === '' && !empty($c['doctor_no']))
                        $doctorCode = trim((string) $c['doctor_no']);

                    $profileUrl = ($doctorCode !== '') ? ($PROFILE_BASE . rawurlencode($doctorCode)) : '';
                    ?>

                    <!-- ✅ Clean card: removed all old modal/eye related data-* -->
                    <div class="consultant-card rounded shadow-sm position-relative text-center">

                        <img src="<?= htmlspecialchars($c['img']) ?>" class="consultant-img"
                            alt="<?= htmlspecialchars($c['name']) ?>" loading="lazy">

                        <div class="p-3">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($c['name']) ?></h6>
                            <p class="small text-muted mb-1"><?= htmlspecialchars($c['qual']) ?></p>
                            <p class="text-secondary small mb-0"><?= htmlspecialchars($c['designation']) ?></p>
                        </div>

                        <div class="consultant-hover-overlay">

                            <!-- ✅ View Profile -->
                            <?php if ($profileUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($profileUrl, ENT_QUOTES) ?>" class="consultant-btn btn-profile"
                                    title="View Profile">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-profile disabled" style="pointer-events:none;opacity:.55"
                                    title="Profile not available">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </span>
                            <?php endif; ?>

                            <!-- Appointment -->
                            <?php if ($applink !== ''): ?>
                                <a href="<?= htmlspecialchars($applink, ENT_QUOTES) ?>" class="consultant-btn btn-appointment"
                                    target="_blank" rel="noopener">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-appointment disabled" style="pointer-events:none;opacity:.5"
                                    title="Link coming soon">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </span>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="consultant-arrow next" aria-label="Next" type="button" style="z-index:2;">
                <!-- SVG ... -->
            </button>
        </div>
    </div>

    <?php
    // Optional global fallback (old common link). Leave empty to hide button when per-person link missing.
    if (!isset($DEFAULT_APPOINTMENT_URL)) {
        $DEFAULT_APPOINTMENT_URL = '';
    }



    $speech_occupational_therapists = [
        [
            'name' => 'Tahmina Akter',
            'img' => 'img/psychologists/152A4154.png',
            'qual' => 'B.Sc. in Occupational Therapy, Pediatric Occupational Therapist MPH(UGM, Indonesia), WHO Fellow, BOT (University of Dhaka), BHPI, CRP, BOTA Reg: A 378/2020',
            'designation' => 'Occupational Therapist, Dhaka University',
            'bio' => 'Tahmina Akter is a passionate Occupational Therapist and public health professional, committed to enhancing the quality of life for people with disabilities through rehabilitation, early intervention, and inclusive support strategies. She holds a B.Sc. in Occupational Therapy from Bangladesh Health Professions Institute (BHPI), University of Dhaka, and is currently pursuing her Master’s in Public Health at Universitas Gadjah Mada, Indonesia. With experience across a wide range of clinical and educational settings, Tahmina has worked at organizations such as Kiddie Rocks, Protyasha Neurogy and Autism Centre, and the Bangladesh Therapy & Rehabilitation Foundation (BTRF), where she served as Early Intervention Program Coordinator. Her hands-on expertise includes working in spinal cord injury units, adult neurology units, and autism-based special schools. She has also gained international exposure through advanced placements in Yakkum Rehabilitation Center, Indonesia. Tahmina has actively contributed to implementation research, including studies on HIV counseling fidelity and disability-inclusive development. She has presented at global conferences such as the Asia Pacific Conference on Public Health and the Indonesia Tuberculosis Research Meeting. Her training portfolio includes workshops on sensory integration, augmentative and alternative communication (AAC), applied behavior analysis (ABA), and inclusive education. A registered professional with the Bangladesh Occupational Therapy Association (BOTA), she is fluent in Bangla and English and has a working knowledge of Hindi and Urdu. With strong initiative, adaptability, and cross-disciplinary collaboration skills, Tahmina Akter remains deeply committed to disability advocacy, public health research, and inclusive rehabilitation practices in Bangladesh and beyond.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030103'
        ],
        [
            'name' => 'Md. Shihab Uddin Waresi',
            'img' => 'img/psychologists/Md. Shihab Uddin Waresi.png',
            'qual' => 'BSc. (Hons) in Speech and Language Therapy',
            'designation' => 'Speech & Language Therapist, Bangladesh Health Professions Institute (BHPI)',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030109'
        ],
        [
            'name' => 'Md. Abdullah Al Mamun',
            'img' => 'img/psychologists/152A4105.png',
            'qual' => 'BSc. (Hons) in Audiology & Speech Language Pathology',
            'designation' => 'Speech & Language Therapist, Proyash Institution of Special Education & Research (PISER), Affiliated by (BUP)',
            'bio' => 'Md. Abdullah Al Mamun is a dedicated Audiologist and Speech & Language Therapist with specialized expertise in communication disorders, currently pursuing his Master’s in Public Health from Bangladesh University of Health Sciences (BUHS). He completed his B.Sc. (Hons) in Audiology and Speech Language Pathology from Proyash Institution of Special Education & Research (affiliated with BUP) in 2019. Mamun brings practical clinical experience from leading healthcare institutions, including internships at Bangladesh Medical University (BMU), Combined Military Hospital (CMH), National Institute of ENT, and the Society for Assistance to Hearing Impaired Children (SAHIC), where he also later served as In-Charge and Head of the Speech Therapy Department in Chattogram. He currently works at Little Wonders Play and Learn Center (Gulshan branch) and at Ibn Sina Diagnostic and Consultation Centre in Mirpur, Dhaka. His expertise spans a wide range of audiological assessments such as PTA, Tympanometry, ABR, OAE, and cochlear implant switching, along with therapeutic interventions including voice therapy, audio-verbal therapy (AVT), and interventions for children with Autism Spectrum Disorder (ASD). His academic thesis focused on non-verbal communication and space usage in children with autism, reflecting his commitment to inclusive communication strategies. Fluent in both English and Bangla, he is proficient in Microsoft Office, data handling, and clinical software systems. Md. Abdullah Al Mamun combines clinical skill with strong leadership, having led university-level social clubs and initiatives to support children with special needs, and is committed to advancing rehabilitative care in Bangladesh.',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030099'
        ],
        [
            'name' => 'Farhana Nasrin Mouly',
            'img' => 'img/psychologists/Mouly.png',
            'qual' => 'BSc in Occupational Therapy (DU, CRP), Advanced sensory certification (ICDDRB), Trained in ASD, ADHD, CP, Downs syndrome, behavioral issue, vocational and writing skills',
            'designation' => 'Occupational Therapist, CRP',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030107'
        ],
        [
            'name' => 'Md. Aminul Haque',
            'img' => 'img/psychologists/Md. Aminul Haque.png',
            'qual' => 'BSc. in Occupational Therapy (BHPI), Centre for the Rehabilitation of the Paralysed (CRP)',
            'designation' => 'Sr. Occupational Therapist',
            'bio' => '',
            'appointment' => 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030111'
        ],
    ];
    ?>

    <!-- Speech & Occupational Therapist Panel Section -->
    <div class="container py-5">
        <div class="section-title mb-5">
            <h5 class="position-relative d-inline-block text-primary text-uppercase">Expert Panel</h5>
            <h1 class="display-5 mb-0">Our Expert Speech & Occupational Therapist</h1>
            <p class="lead consultants-desc mb-4" style="max-width:100%;width:100%;">
                A group of Expert Speech & Occupational Therapists are tagged with the team for comprehensive management
                of Speech & Occupational Therapy.
            </p>
        </div>

        <div class="consultant-carousel-wrapper"
            style="position:relative; display:flex; align-items:center; justify-content:center;">
            <button class="consultant-arrow prev" aria-label="Previous" type="button" style="z-index:2;">
                <!-- SVG ... -->
            </button>

            <div class="owl-carousel consultant-carousel">
                <?php foreach ($speech_occupational_therapists as $c): ?>
                    <?php
                    // Appointment link
                    $applink = trim((string) ($c['appointment'] ?? ''));
                    if ($applink === '' && !empty($DEFAULT_APPOINTMENT_URL)) {
                        $applink = trim((string) $DEFAULT_APPOINTMENT_URL);
                    }

                    // Profile link -> doctor-profile.php?doctor=DRxxxx
                    $doctorCode = '';
                    if ($applink !== '')
                        $doctorCode = bpcl_extract_doctor_code($applink);
                    if ($doctorCode === '' && !empty($c['doctor_no']))
                        $doctorCode = trim((string) $c['doctor_no']);

                    $profileUrl = ($doctorCode !== '') ? ($PROFILE_BASE . rawurlencode($doctorCode)) : '';
                    ?>

                    <!-- ✅ Clean card: removed all old modal/eye related data-* -->
                    <div class="consultant-card rounded shadow-sm position-relative text-center">

                        <img src="<?= htmlspecialchars($c['img']) ?>" class="consultant-img"
                            alt="<?= htmlspecialchars($c['name']) ?>" loading="lazy">

                        <div class="p-3">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($c['name']) ?></h6>
                            <p class="small text-muted mb-1"><?= htmlspecialchars($c['qual']) ?></p>
                            <p class="text-secondary small mb-0"><?= htmlspecialchars($c['designation']) ?></p>
                        </div>

                        <div class="consultant-hover-overlay">

                            <!-- ✅ View Profile -->
                            <?php if ($profileUrl !== ''): ?>
                                <a href="<?= htmlspecialchars($profileUrl, ENT_QUOTES) ?>" class="consultant-btn btn-profile"
                                    title="View Profile">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-profile disabled" style="pointer-events:none;opacity:.55"
                                    title="Profile not available">
                                    <i class="bi bi-person-badge"></i>
                                    <span>View Profile</span>
                                </span>
                            <?php endif; ?>

                            <!-- Appointment -->
                            <?php if ($applink !== ''): ?>
                                <a href="<?= htmlspecialchars($applink, ENT_QUOTES) ?>" class="consultant-btn btn-appointment"
                                    target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </a>
                            <?php else: ?>
                                <span class="consultant-btn btn-appointment disabled" style="pointer-events:none;opacity:.5"
                                    title="Link coming soon">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Appointment</span>
                                </span>
                            <?php endif; ?>

                            <!-- Watch Video (kept, even if empty array) -->
                            <a href="#" class="consultant-btn btn-video"
                                data-videos='<?= htmlspecialchars(json_encode($c["videos"] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT)); ?>'
                                data-name="<?= htmlspecialchars($c['name']) ?>" data-bs-toggle="modal"
                                data-bs-target="#videoModal">
                                <i class="bi bi-play-circle"></i>
                                <span>Watch Video</span>
                            </a>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="consultant-arrow next" aria-label="Next" type="button" style="z-index:2;">
                <!-- SVG ... -->
            </button>
        </div>
    </div>



    <!-- VIDEO MODAL (modern) -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content video-modal-modern">
                <button type="button" class="close-video-modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body px-2 px-md-5 pb-3 pt-3 position-relative">
                    <div id="videoModalTitle" class="video-modal-title mb-3"></div>
                    <div
                        class="video-modal-carousel-row d-flex align-items-center justify-content-center position-relative mb-3">
                        <div class="video-carousel-nav video-carousel-nav-prev" style="display:none;">
                            <i class="bi bi-chevron-left"></i>
                        </div>
                        <div
                            class="video-modal-videos d-flex flex-row justify-content-center align-items-stretch w-100">
                        </div>
                        <div class="video-carousel-nav video-carousel-nav-next" style="display:none;">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </div>
                    <div id="videoPlayerContainer" class="video-player-container mt-2 d-none">
                        <button type="button" class="close-video-player"><i class="bi bi-chevron-down"></i></button>
                        <div class="video-responsive-modern">
                            <iframe id="videoPlayerFrame" src="" frameborder="0" allowfullscreen
                                allow="autoplay"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Only for mobile, will be hidden on desktop by CSS -->
    <div class="carousel-mobile-nav d-flex justify-content-between align-items-center mt-2 mb-1">
        <button class="carousel-arrow-mobile carousel-arrow-prev" aria-label="Previous">&#8592;</button>
        <button class="carousel-arrow-mobile carousel-arrow-next" aria-label="Next">&#8594;</button>
    </div>

    <!-- Corporate Mental Health Start -->
    <div class="container-fluid bg-offer my-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-9 wow zoomIn" data-wow-delay="0.6s">
                    <div class="offer-text text-center rounded p-5">
                        <h1 class="display-5 text-white">Corporate Mental Health Services</h1>
                        <p class="text-white mb-4"> BPCL has developed Employee Assistance Programme solution that
                            fits
                            all corporate requirements.
                            Our team of health care professionals, have proven experience in different areas of
                            psychiatry and provided extensive training
                            to the employees of different renowned companies, educational institutions, NGOs in the
                            country.
                            We also offer bespoke services based on the specific needs of company. The service is
                            available completely confidential and non-judgmental
                            that provides assistance, guidance and access to trained professionals.</p>
                        <a href="contact.html" class="btn btn-dark py-3 px-5 me-3">Contact Us</a>
                        <a href="corporate_programme.html" class="btn btn-light py-3 px-5">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Corporate Mental Health End -->


    <!-- Corporate Clients Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h5 class="position-relative d-inline-block text-primary text-uppercase">Our Clients</h5>
                <h1 class="display-6 mb-0">Trusted By These Brands</h1>
            </div>
            <div class="client-ticker">
                <div class="client-track">
                    <div class="client-logo"><img src="img/clients/hfc.png" alt="Client 1"></div>
                    <div class="client-logo"><img src="img/clients/abl.png" alt="Client 2"></div>
                    <div class="client-logo"><img src="img/clients/dbl.png" alt="Client 3"></div>
                    <div class="client-logo"><img src="img/clients/Onnorkom.png" alt="Client 4"></div>
                    <div class="client-logo"><img src="img/clients/chuti.png" alt="Client 5"></div>
                    <div class="client-logo"><img src="img/clients/be.png" alt="Client 6"></div>
                    <div class="client-logo"><img src="img/clients/ac.png" alt="Client 7"></div>
                    <div class="client-logo"><img src="img/clients/mon.png" alt="Client 8"></div>
                    <div class="client-logo"><img src="img/clients/muk.png" alt="Client 9"></div>
                    <div class="client-logo"><img src="img/clients/anw.png" alt="Client 10"></div>
                    <!-- Duplicate for seamless loop -->
                    <div class="client-logo"><img src="img/clients/hfc.png" alt="Client 1"></div>
                    <div class="client-logo"><img src="img/clients/abl.png" alt="Client 2"></div>
                    <div class="client-logo"><img src="img/clients/dbl.png" alt="Client 3"></div>
                    <div class="client-logo"><img src="img/clients/Onnorkom.png" alt="Client 4"></div>
                    <div class="client-logo"><img src="img/clients/chuti.png" alt="Client 5"></div>
                    <div class="client-logo"><img src="img/clients/be.png" alt="Client 6"></div>
                    <div class="client-logo"><img src="img/clients/ac.png" alt="Client 7"></div>
                    <div class="client-logo"><img src="img/clients/mon.png" alt="Client 8"></div>
                    <div class="client-logo"><img src="img/clients/muk.png" alt="Client 9"></div>
                    <div class="client-logo"><img src="img/clients/anw.png" alt="Client 10"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Corporate Clients End -->
    <!-- Achievements Section -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>

    <!-- Achievements Section -->
    <!-- Achievements Section Start -->
    <div class="container py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="section-title text-center mb-4">
            <h5 class="position-relative d-inline-block text-primary text-uppercase">Our Achievements</h5>
            <h1 class="display-6 mb-0">Achievements That Make Us Proud</h1>
        </div>
    </div>
    <div class="container-fluid achievement-section py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="achievements mt-2">
                <div class="achievement-item">
                    <div class="odometer-plus">
                        <span class="odometer" data-count="30000">0</span><span class="plus-sign">+</span>
                    </div>
                    <div class="achievement-label">Patients Served</div>
                </div>
                <div class="achievement-item">
                    <div class="odometer-plus">
                        <span class="odometer" data-count="55500">0</span><span class="plus-sign">+</span>
                    </div>
                    <div class="achievement-label">Consultations</div>
                </div>
                <div class="achievement-item">
                    <div class="odometer-plus">
                        <span class="odometer" data-count="40000">0</span><span class="plus-sign">+</span>
                    </div>
                    <div class="achievement-label">Psychotherapy Sessions</div>
                </div>
                <div class="achievement-item">
                    <div class="odometer-plus">
                        <span class="odometer" data-count="1200">0</span><span class="plus-sign">+</span>
                    </div>
                    <div class="achievement-label">Psychometric Tests</div>
                </div>
                <div class="achievement-item">
                    <div class="odometer-plus">
                        <span class="odometer" data-count="30">0</span><span class="plus-sign">+</span>
                    </div>
                    <div class="achievement-label">Workshop & Training</div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team Start -->
    <div class="container-fluid my-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.1s">
                    <div class="section-title bg-light rounded h-100 p-5">
                        <h5 class="position-relative d-inline-block text-primary text-uppercase">Symptoms</h5>
                        <h1 class="display-6 mb-4">Signs of Mental Health Issues</h1>
                        <a href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment"
                            class="btn btn-primary py-3 px-5">Appointment</a>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Behavior-problems.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Behavior problems</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Speech-delay-unsmushed.jpg"
                                alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Speech delay</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.1s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Relationship-problems.jpg"
                                alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Relationship problems</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Arrogant-Child-unsmushed.jpg"
                                alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Arrogant Child</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/internet.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Internet Addiction</h4><!--and Facebook/Gaming-->
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Stress-at-work.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Stress at work</h4>
                            <p class="text-primary mb-0"><a href="Stress_at_work.html">Read More</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Depression.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Depression</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/Mental_Retardation.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Mental Retardation</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/4.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Substance Use Addiction</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/behaviroal.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Anger Management</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="team-item">
                        <div class="position-relative rounded-top" style="z-index: 1;">
                            <img class="img-fluid rounded-top w-100" src="img/Symptoms/sleep-unsmushed.jpg" alt="">

                        </div>
                        <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                            <h4 class="mb-2">Sleep Problems</h4>
                            <p class="text-primary mb-0">Read More</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Team End -->
    <!-- Testimonial Start -->
    <div class="container-fluid bg-primary bg-testimonial my-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="owl-carousel testimonial-carousel rounded p-5 wow zoomIn" data-wow-delay="0.6s">
                        <div class="testimonial-item text-center text-white">
                            <img class="img-fluid mx-auto rounded mb-4" src="img/Tapas.jpg" alt="">
                            <p class="fs-5">The environment was nice. Service was prompt.</p>
                            <hr class="mx-auto w-25">
                            <h4 class="text-white mb-0">Tapash Sarkar</h4>
                        </div>
                        <div class="testimonial-item text-center text-white">
                            <img class="img-fluid mx-auto rounded mb-4" src="img/unnamed.png" alt="">
                            <p class="fs-5">Very good psychiatric care centre.</p>
                            <hr class="mx-auto w-25">
                            <h4 class="text-white mb-0">Abdur Rahman</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
    <!--News -->
    <section class="home-blog bg-sand">
        <div class="container">
            <!-- section title -->
            <div class="row justify-content-md-center">
                <div class="col-xl-5 col-lg-6 col-md-8">
                    <div class="section-title text-center title-ex1">
                        <h2>News & Events</h2>
                        <p>&nbsp;</p>
                    </div>
                </div>
            </div>
            <!-- section title ends -->
            <div class="row ">
                <div class="col-md-6">
                    <div class="media blog-media">
                        <a href="https://bdpsychiatriccare.com/newsportal/index.php"><img class="d-flex"
                                src="img/news/JCIkeddos.jpg" alt="Generic placeholder image"></a>
                        <div class="circle">
                            <h5 class="day">06</h5>
                            <span class="month">Nov 23</span>
                        </div>
                        <div class="media-body">
                            <a href="">
                                <h5 class="mt-0">Workshop for JCI Bangladesh Members</h5>
                            </a>
                            BPCL has successfully conducted a Workshop to develop positive mental health for JCI
                            Bangladesh Members at Kiddos Fun.

                            <a href="https://bdpsychiatriccare.com/newsportal/index.php" class="post-link">Read
                                More</a>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="media blog-media">
                        <a href="https://bdpsychiatriccare.com/newsportal/index.php"><img class="d-flex"
                                src="img/news/HandicapInternationalTrainingTeknuf.jpeg"
                                alt="Generic placeholder image"></a>
                        <div class="circle">
                            <h5 class="day">11</h5>
                            <span class="month">Dec 22</span>
                        </div>
                        <div class="media-body">
                            <a href="">
                                <h5 class="mt-0">Training to Handicap International</h5>
                            </a>
                            BPCL provided training on “Recreational and Creative Therapy to Enhance Social Cohesion”
                            to
                            Handicap International
                            <a href="https://bdpsychiatriccare.com/newsportal/index.php" class="post-link">Read
                                More</a>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="media blog-media">
                        <a href="https://bdpsychiatriccare.com/newsportal/index.php"><img class="d-flex"
                                src="img/news/Transcom.jpg" alt="Generic placeholder image"></a>
                        <div class="circle">
                            <h5 class="day">27</h5>
                            <span class="month">July 23</span>
                        </div>
                        <div class="media-body">
                            <a href="">
                                <h5 class="mt-0">Workshop at Transcom Beverages Limited</h5>
                            </a>
                            BPCL conducted a daylong Workshop to Develop positive mental health on July 27, 2023 for
                            employees of Transcom Beverages Limited.
                            <a href="https://bdpsychiatriccare.com/newsportal/index.php" class="post-link">Read
                                More</a>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="media blog-media">
                        <a href="https://bdpsychiatriccare.com/newsportal/index.php"><img class="d-flex"
                                src="img/news/wordbridge.jpg" alt="Generic placeholder image"></a>
                        <div class="circle">
                            <h5 class="day">14</h5>
                            <span class="month">Sep 23</span>
                        </div>
                        <div class="media-body">
                            <a href="">
                                <h5 class="mt-0">Workshop at Wordbridge School</h5>
                            </a>
                            Workshop on Mental Health & Psychosocial Orientation for Students & Teachers of
                            Wordbridge
                            School
                            <a href="https://bdpsychiatriccare.com/newsportal/index.php" class="post-link">Read
                                More</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-md-center">

                <a href="https://bdpsychiatriccare.com/newsportal/index.php" class="post-link">More News</a>
            </div>
        </div>
    </section>
    <!-- News End-->

    <!-- Newsletter Start -->
    <div class="container-fluid position-relative pt-5 wow fadeInUp" data-wow-delay="0.1s" style="z-index: 1;">
        <div class="container">
            <div class="bg-primary p-5">
                <form class="mx-auto" style="max-width: 600px;">
                    <div class="input-group">
                        <input type="text" class="form-control border-white p-3" placeholder="Your Email">
                        <button class="btn btn-dark px-4">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Newsletter End -->
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light py-5 wow fadeInUp" data-wow-delay="0.3s" style="margin-top: -75px;">
        <div class="container pt-5">
            <div class="row g-5 pt-4">
                <div class="col-lg-3 col-md-4">
                    <h3 class="text-white mb-4">Important Links</h3>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="about.html"><i
                                class="bi bi-arrow-right text-primary me-2"></i>About Us</a>
                        <a class="text-light mb-2" href="privacy-policy.html"><i
                                class="bi bi-arrow-right text-primary me-2"></i>Privacy Policy</a>
                        <a class="text-light mb-2" href="terms-condition.html"><i
                                class="bi bi-arrow-right text-primary me-2"></i>Terms & conditions</a>
                        <a class="text-light mb-2" href="Cancellation_and_Refund_Policy.html"><i
                                class="bi bi-arrow-right text-primary me-2"></i>Cancellation and Refund Policy</a>
                        <a class="text-light mb-2" href="contact.html"><i
                                class="bi bi-arrow-right text-primary me-2"></i>Contact Us</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <h3 class="text-white mb-4">Get In Touch</h3>
                    <p class="mb-2"><i class="bi bi-geo-alt text-primary me-2"></i>Shimanto Shambhar Shopping
                        Complex
                        (6th Floor), Dhanmondi Road# 2, Dhaka-1205</p>
                    <p class="mb-2"><i class="bi bi-envelope-open text-primary me-2"></i>contact@bdpsychiatriccare.com
                    </p>
                    <p class="mb-0"><i class="bi bi-telephone text-primary me-2"></i>09677604604, 01872863002</p>

                </div>
                <div class="col-lg-3 col-md-4">
                    <h3 class="text-white mb-4">Follow Us</h3>

                    <div class="fb-page" data-href="https://www.facebook.com/bdpsychiatric.care" data-tabs="timeline"
                        data-width="400" data-height="150" data-small-header="false" data-adapt-container-width="true"
                        data-hide-cover="false" data-show-facepile="true">
                        <a class="btn btn-lg btn-primary btn-lg-square rounded me-2"
                            href="youtube.com/BangladeshPsychiatricCare"><i class="fab fa-youtube fw-normal"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded me-2"
                            href="fb.com/bdpsychiatric.care/"><i class="fab fa-facebook-f fw-normal"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded me-2"
                            href="linkedin.com/company/bangladesh-psychiatric-care-ltd"><i
                                class="fab fa-linkedin-in fw-normal"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded"
                            href="instagram.com/bangladeshpsychiatriccare/"><i
                                class="fab fa-instagram fw-normal"></i></a>
                        <div class="fb-page" data-href="https://www.facebook.com/bdpsychiatric.care"
                            data-tabs="timeline" data-width="400" data-height="150" data-small-header="false"
                            data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                            <blockquote cite="https://www.facebook.com/bdpsychiatric.care"
                                class="fb-xfbml-parse-ignore"><a
                                    href="https://www.facebook.com/bdpsychiatric.care">Bangladesh Psychiatric Care
                                    Ltd.</a></blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid text-light py-4" style="background: #051225;">
        <div class="container">
            <div class="row g-0">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="mb-0">&copy; <a class="text-white border-bottom" href="#">Bangladesh Psychiatric
                                Care</a>. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- Only load jQuery ONCE, first! -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Then load Bootstrap and OwlCarousel -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <script>
        $(function () {
            // ========== CONSULTANT CAROUSEL LOGIC ==========
            $(".consultant-carousel").each(function () {
                var $carousel = $(this);
                var pauseTimeout;
                // Init carousel
                $carousel.owlCarousel({
                    loop: true,
                    margin: 15,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    smartSpeed: 800,
                    dots: false,
                    nav: false,
                    responsive: {
                        0: { items: 1 },
                        576: { items: 2 },
                        992: { items: 3 },
                        1200: { items: 4 }
                    }
                });


                // Navigation arrows (prev/next)
                var $wrapper = $carousel.closest('.consultant-carousel-wrapper');
                $wrapper.find('.consultant-arrow.prev').on('click', function () {
                    $carousel.trigger('prev.owl.carousel');
                    $carousel.trigger('stop.owl.autoplay');
                    clearTimeout(pauseTimeout);
                    pauseTimeout = setTimeout(function () { $carousel.trigger('play.owl.autoplay'); }, 6000);
                });
                $wrapper.find('.consultant-arrow.next').on('click', function () {
                    $carousel.trigger('next.owl.carousel');
                    $carousel.trigger('stop.owl.autoplay');
                    clearTimeout(pauseTimeout);
                    pauseTimeout = setTimeout(function () { $carousel.trigger('play.owl.autoplay'); }, 6000);
                });
            });

            // ========== VIDEO MODAL CAROUSEL LOGIC ==========
            let videoIdx = 0, videoData = [], videoPerView = 3, videoInterval, videoPaused = false, manualPause = false, resumeTimeout;
            function getVideoPerView() {
                if (window.innerWidth <= 400) return 1;
                if (window.innerWidth <= 700) return 2;
                if (window.innerWidth <= 950) return 2;
                return 3;
            }
            function updateVideoCarousel() {
                videoPerView = getVideoPerView();
                const $videos = $('.video-modal-videos');
                $videos.find('.video-thumb-card').css('opacity', 0);
                setTimeout(() => { $videos.find('.video-thumb-card').css('opacity', 1); }, 60);
                let show = videoData.length > 0 ? Math.min(videoPerView, videoData.length) : 0;
                let start = videoIdx;
                let end = start + show;
                $videos.empty();
                for (let i = start; i < end; i++) {
                    let v = videoData[i];
                    if (v) {
                        let ytID = v.url ? v.url.match(/(?:v=|\.be\/)([A-Za-z0-9_\-]+)/) : null;
                        let thumb = ytID ? `https://img.youtube.com/vi/${ytID[1]}/mqdefault.jpg` : (v.thumb || 'https://placehold.co/150x100?text=No+Preview');
                        let card = `
                  <div class="video-thumb-card" data-ytid="${ytID ? ytID[1] : ''}" data-title="${v.title || ''}">
                    <img src="${thumb}" class="video-thumb-img" alt="${v.title || ''}">
                    <button class="play-btn-yt"><i class="bi bi-play-fill"></i></button>
                    <div class="video-thumb-title">${v.title || 'Video'}</div>
                  </div>
                `;
                        $videos.append(card);
                    } else {
                        $videos.append(`<div class="video-thumb-card" style="background:transparent;box-shadow:none;pointer-events:none;opacity:0"></div>`);
                    }
                }
                if (videoData.length <= videoPerView) {
                    $('.video-carousel-nav').hide();
                } else {
                    $('.video-carousel-nav').show();
                    $('.video-carousel-nav-prev').toggle(videoIdx > 0);
                    $('.video-carousel-nav-next').toggle(videoIdx < videoData.length - videoPerView);
                }
            }
            function pauseVideoAuto() {
                manualPause = true;
                clearTimeout(resumeTimeout);
                resumeTimeout = setTimeout(function () { manualPause = false; }, 6000);
            }
            $(window).on('resize', function () {
                let oldPer = videoPerView;
                videoPerView = getVideoPerView();
                if (oldPer !== videoPerView) {
                    videoIdx = 0;
                    updateVideoCarousel();
                }
            });
            $(document).on('click', '.video-carousel-nav-prev', function () {
                if (videoIdx > 0) {
                    videoIdx--;
                    updateVideoCarousel();
                    pauseVideoAuto();
                }
            });
            $(document).on('click', '.video-carousel-nav-next', function () {
                if (videoIdx < videoData.length - videoPerView) {
                    videoIdx++;
                    updateVideoCarousel();
                    pauseVideoAuto();
                }
            });
            $(document)
                .on('mouseenter', '.video-modal-carousel-row, .video-carousel-nav', function () { videoPaused = true; })
                .on('mouseleave', '.video-modal-carousel-row, .video-carousel-nav', function () { videoPaused = false; });

            // Play video in player
            $(document).on('click', '.video-thumb-card, .play-btn-yt', function (e) {
                e.preventDefault();
                e.stopPropagation();
                let $card = $(this).hasClass('video-thumb-card') ? $(this) : $(this).closest('.video-thumb-card');
                let ytid = $card.data('ytid');
                let $playerFrame = $('#videoPlayerFrame');
                let $playerContainer = $('#videoPlayerContainer');
                if (ytid) {
                    let embed = `https://www.youtube.com/embed/${ytid}?autoplay=1&rel=0&showinfo=0`;
                    $playerFrame.attr('src', embed);
                    $playerContainer.removeClass('d-none');
                    setTimeout(function () {
                        $playerContainer[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 100);
                }
            });
            $(document).on('click', '.close-video-player', function () {
                $('#videoPlayerFrame').attr('src', '');
                $('#videoPlayerContainer').addClass('d-none');
            });

            // Open video modal and populate
            $('.btn-video').on('click', function (e) {
                e.preventDefault();
                videoData = $(this).data('videos') || [];
                videoIdx = 0;
                videoPerView = getVideoPerView();
                let $title = $('#videoModalTitle');
                let name = $(this).data('name') || 'Consultant Videos';
                let $playerContainer = $('#videoPlayerContainer');
                let $playerFrame = $('#videoPlayerFrame');
                $playerContainer.addClass('d-none');
                $playerFrame.attr('src', '');
                $title.text(name + " - Videos");
                clearInterval(videoInterval);

                if (videoData.length === 0) {
                    $('.video-modal-videos').html(`<div class="no-videos-message text-center"><i class="bi bi-camera-video-off"></i> No Video is available right now</div>`);
                    $('.video-carousel-nav').hide();
                } else {
                    updateVideoCarousel();
                    $('.video-carousel-nav').toggle(videoData.length > videoPerView);
                    // Auto move
                    if (videoData.length > videoPerView) {
                        videoInterval = setInterval(function () {
                            if (!videoPaused && !manualPause) {
                                if (videoIdx < videoData.length - videoPerView) {
                                    videoIdx++;
                                } else {
                                    videoIdx = 0;
                                }
                                updateVideoCarousel();
                            }
                        }, 5000);
                    }
                }
                $('#videoModal').modal('show');
            });
            // Cleanup on modal close
            $('#videoModal').on('hidden.bs.modal', function () {
                $('#videoPlayerFrame').attr('src', '');
                $('#videoPlayerContainer').addClass('d-none');
                clearInterval(videoInterval);
            });
        });
    </script>



    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- 111223 Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
        var chatbox = document.getElementById('fb-customer-chat');
        chatbox.setAttribute("page_id", "110461211262116");
        chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <!-- Your SDK code -->
    <script>
        window.fbAsyncInit = function () {
            FB.init({
                xfbml: true,
                version: 'v18.0'
            });
        };

        (function (d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = 'https://connect.facebook.net/en_GB/sdk/xfbml.customerchat.js';
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));
    </script>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="lib/twentytwenty/jquery.event.move.js"></script>
    <script src="lib/twentytwenty/jquery.twentytwenty.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- 111223 Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
        $('.client-carousel').owlCarousel({
            loop: true, // Infinite loop
            margin: 30, // Space between items
            autoplay: true, // Start auto sliding
            autoplayTimeout: 1, // Minimal delay for smooth ticker
            autoplaySpeed: 4000, // Smooth sliding speed
            slideTransition: 'linear', // Linear animation
            autoplayHoverPause: false, // Never pause on hover
            dots: false, // No navigation dots
            nav: false, // No arrows
            responsive: {
                0: { items: 2 },
                576: { items: 3 },
                768: { items: 4 },
                992: { items: 5 },
                1200: { items: 6 }
            }
        });


    </script>
    <!-- Include Odometer CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const counters = document.querySelectorAll('.odometer');
            const labels = document.querySelectorAll('.achievement-label');
            const achievementItems = document.querySelectorAll('.achievement-item');
            function animateCounters() {
                counters.forEach(counter => {
                    const count = counter.getAttribute('data-count');
                    counter.innerHTML = count;
                });
                labels.forEach(label => {
                    label.classList.add('animate-label');
                });
                achievementItems.forEach(item => {
                    item.classList.add('animated');
                });
            }
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                    } else {
                        counters.forEach(counter => counter.innerHTML = 0);
                        labels.forEach(label => label.classList.remove('animate-label'));
                        achievementItems.forEach(item => item.classList.remove('animated'));
                    }
                });
            }, {
                root: null,
                threshold: 0.2
            });
            observer.observe(document.querySelector('.achievements'));
        });
    </script>



    <script>
        $(document).ready(function () {
            $(".consultant-carousel").owlCarousel({
                loop: true,
                margin: 15,
                autoplay: true,
                autoplayTimeout: 5000,
                smartSpeed: 800,
                responsive: {
                    0: { items: 1 },
                    576: { items: 2 },
                    992: { items: 3 },
                    1200: { items: 4 }
                }
            });
        });
    </script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- 111223 Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
        var chatbox = document.getElementById('fb-customer-chat');
        chatbox.setAttribute("page_id", "110461211262116");
        chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <!-- Your SDK code -->
    <script>
        window.fbAsyncInit = function () {
            FB.init({
                xfbml: true,
                version: 'v18.0'
            });
        };

        (function (d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = 'https://connect.facebook.net/en_GB/sdk/xfbml.customerchat.js';
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));
    </script>

</body>

</html>