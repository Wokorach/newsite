
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University of the Sacred Heart Gulu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #063301, #063301);
            color: white;
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 50px;
            margin-right: 10px;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .logo-text span {
            font-size: 12px;
            font-weight: 300;
        }

        .top-nav {
            display: flex;
        }

        .top-nav a {
            color: white;
            text-decoration: none;
            padding: 5px 15px;
            font-size: 14px;
        }

        .main-nav {
            background: rgba(0, 0, 0, 0.2);
            padding: 10px 0;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .main-menu {
            display: flex;
            list-style: none;
        }

        .main-menu li {
            position: relative;
        }

        .main-menu a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: background 0.3s;
        }

        .main-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 200px;
            z-index: 100;
        }

        .dropdown-menu a {
            color: #333;
            padding: 12px 20px;
        }

        .dropdown-menu a:hover {
            background: #f0f0f0;
        }

        .main-menu li:hover .dropdown-menu {
            display: block;
        }

        .mobile-toggle {
            display: none;
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }

        .search-icon {
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        /* Hero Carousel */
        .carousel {
            position: relative;
            height: 500px;
            overflow: hidden;
        }

        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease;
            height: 100%;
        }

        .carousel-item {
            min-width: 100%;
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-caption {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            background: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            width: 90%;
        }

        .carousel-caption h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: white;
        }

        .carousel-caption p {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: white;
        }

        .btn {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #ff5252;
        }

        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 24px;
            padding: 15px;
            cursor: pointer;
            z-index: 100;
            border: none;
        }

        .carousel-control.prev {
            left: 20px;
        }

        .carousel-control.next {
            right: 20px;
        }
		 /* Hero Section */
        .hero {
           
            padding: 4rem 0;
            color: white;
            text-align: center;
            position: relative;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }
        

         .management-section {
            padding: 60px 80px 80px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 2.5rem;
            color: #1a2a6c;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #2b5876;
            margin: 10px auto;
            border-radius: 2px;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .team-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            padding: 2rem;
            background: linear-gradient(135deg, #1a2a6c, #2b5876);
            color: white;
            text-align: center;
        }
        
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            margin: 0 auto 1rem;
            display: block;
        }
        
        .card-name {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .card-position {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .card-content {
            padding: 1.5rem;
        }
        
        .education-section {
            margin-bottom: 1.5rem;
        }
        
        .education-section h4 {
            font-size: 1.1rem;
            color: #2b5876;
            margin-bottom: 0.8rem;
            padding-bottom: 5px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .education-item {
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
        }
        
        .education-item::before {
            content: "•";
            color: #2b5876;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 1rem;
        }
        
        .contact-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #e9ecef;
            border-radius: 50%;
            color: #1a2a6c;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .contact-link:hover {
            background: #1a2a6c;
            color: white;
            transform: translateY(-3px);
        }
        /* Course Search */
       

        /* Footer */
        footer {
            background: #063301;
            color: white;
            padding: 60px 20px 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-column h3 {
            font-size: 1.4rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: #ff6b6b;
        }

        .footer-column p {
            margin-bottom: 20px;
            color: #ccc;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-icons a:hover {
            background: #ff6b6b;
        }

        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #ccc;
            font-size: 14px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .main-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: #063301;
            }

            .main-menu.show {
                display: flex;
            }

            .mobile-toggle {
                display: block;
            }

            .dropdown-menu {
                position: static;
                width: 100%;
                box-shadow: none;
                margin-left: 20px;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .buttons-container {
                grid-template-columns: repeat(3, 1fr);
            }

            .carousel-caption h2 {
                font-size: 2rem;
            }

            .carousel-caption p {
                font-size: 1rem;
            }
        }

        @media (max-width: 768px) {
            .top-header {
                flex-direction: column;
                gap: 10px;
            }

            .buttons-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .carousel {
                height: 400px;
            }

            .carousel-caption {
                padding: 20px;
            }

            .carousel-caption h2 {
                font-size: 1.5rem;
            }

            .search-box {
                flex-direction: column;
                border-radius: 10px;
            }

            .search-box input,
            .search-box button {
                width: 100%;
                border-radius: 0;
                padding: 12px 20px;
            }
        }

        @media (max-width: 576px) {
            .logo-text h1 {
                font-size: 20px;
            }

            .buttons-container {
                grid-template-columns: 1fr;
            }

            .carousel {
                height: 300px;
            }

            .carousel-caption h2 {
                font-size: 1.2rem;
            }

            .section-title h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="top-header">
            <div class="logo">
                <img src="https://ush.ac.ug/assets/img/logo.png" alt="University Logo">
                <div class="logo-text">
                    <h1>University of the Sacred Heart Gulu</h1>
                    <span>Health of Mind, Heart and Body</span>
                </div>
            </div>
            <div class="top-nav">
			    <a href="https://ush.ac.ug/Newsite/ush-elibrary" target = "_blank"><i class="fas fa-book"></i> E-Library</a>
                <a href="https://docs.google.com/forms/d/e/1FAIpQLSezQRYX65WOzC56NelVfn7JmT3_TLMD6_I19XCjPILtT-W5Ng/viewform?vc=0&c=0&w=1&flr=0&pli=1" target="_blank"><i class="fas fa-user"></i> Apply</a>
                <a href="#"><i class="fas fa-envelope"></i> Contact</a>
            </div>
        </div>
        <div class="main-nav">
            <div class="nav-container">
                <button class="mobile-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <ul class="main-menu">
                    <li><a href="Newsite">Home</a></li>
                    <li>
                        <a href="#">About USHG <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="https://ush.ac.ug/Newsite/about-us">Who we are</a></li>
                            <li><a href="#">Campus</a></li>
                            <li><a href="#">Careers</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Governance <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="https://archdiocesegulu.org/" target = "-blank">Archdiocese of Gulu</a></li>
                            <li><a href="#">University Chancellor</a></li>
                            <li><a href="#">University Council</a></li>
                            <li><a href="#">University Senate</a></li>
                            <li><a href="#">University Management</a></li>
                            <li><a href="#">Our Strategic Plan</a></li>
                            <li><a href="#">Our Policies</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Academics <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="https://ush.ac.ug/Newsite/programs">Programs</a></li>
                            <li><a href="#">Courses</a></li>
                            <li><a href="#">Faculty</a></li>
                            <li><a href="#">Research</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Community Engagement <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Counselling Unit</a></li>
                            <li><a href="#">Computer Training</a></li>
                            <li><a href="#">Financial Literacy</a></li>
                        </ul>
                    </li>
                    <li><a href="#">Campus Life</a></li>
                    <li><a href="#">News & Events</a></li>
                </ul>
                <div class="search-icon">
                    <i class="fas fa-search"></i>
                </div>
            </div>
        </div>
    </header>
    <!-- Events and News -->
 <section class="hero">
        <div class="container hero-content">
            <h2>USHG Management Team</h2>
            <p>Meet the USHG Management Steering the University towards realising it's Vision and Mission</p>
        </div>
    </section>

    <!-- Management Team Section -->
    <section class="management-section">
        <div class="container">
            <h2 class="section-title">Management</h2>
            <div class="team-grid">
                <!-- Team Member 1 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="	https://ush.ac.ug/assets/img/jmok.png" alt="Rev. Fr. Dr. Jino O Mwaka, PhD" class="profile-img">
                        <h3 class="card-name">Rev. Fr. Dr. Jino O Mwaka</h3>
                        <p class="card-position">Vice Chancellor</p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">PhD. Kent State University,USA</div>
                            <div class="education-item">MBA. Walsh University, USA</div>
                            <div class="education-item">BTh. Urbaniana Pontifical University</div>
							<div class="education-item">BPh. Makerere University</div>
							<div class="education-item">Diploma in Practical Booking and Accounts, Cambridge TCJ</div>
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/Lamtoo.png" alt="Mr. Geoffrey Lamtoo" class="profile-img">
                        <h3 class="card-name">Mr. Geoffrey Lamtoo</h3>
                        <p class="card-position">Deputy Vice Chancellor</p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">M.Sc. London, UK</div>
                            <div class="education-item">PGD Geo-Information Systems, ITC Enschede, Netherlands</div>
                            <div class="education-item">BSc. Makerere University</div>
							<div class="education-item">Dip.Ed. Makerere University</div>
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/Management/jacinta.jpg" alt="Ms. Jacinta Laker" class="profile-img">
                        <h3 class="card-name">Ms. Jacinta Laker</h3>
                        <p class="card-position">Director for Administration </p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">MBA. John Carrol University, USA </div>
                            <div class="education-item">PGD-PPM. Gulu University</div>
                            <div class="education-item">BA. Dev. Studies Gulu University</div>
							<div class="education-item">Dip. Counselling Psychology Uganda Martyrs University</div>
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 4 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/Management/brojames.png" alt="Bro. James Omoya Aleyo" class="profile-img">
                        <h3 class="card-name">Bro. James Omoya Aleyo</h3>
                        <p class="card-position">Academic Registrar</p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">MA. Education Management - CUEA </div>
                            <div class="education-item">BA. Education CUEA</div>
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 5 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="	https://ush.ac.ug/assets/img/clients/Kalisto.jpg" alt="Rev. Fr. Prof. Callisto Locheng, A.J" class="profile-img">
                        <h3 class="card-name">Rev. Fr. Prof. Callisto Locheng, A.J</h3>
                        <p class="card-position">Dean Faculty of Arts and Social Sciences</p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">Ph.D. Missiology</div>
                            <div class="education-item">M.A. Missiology</div>
                            <div class="education-item">MA. Intemational Law and Relations- Justice & Peace</div>
							<div class="education-item">B.A. Theology</div>
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 6 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/clients/Otim.jpg" alt="Mr. Robinson Otim" class="profile-img">
                        <h3 class="card-name">Mr. Robinson Otim</h3>
                        <p class="card-position">Dean Faculty of Management Science </p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">MBA - Walsh University, USA </div>
                            <div class="education-item">BA Social Sciences Kyambogo University</div>
                         
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
				 <!-- Team Member 6 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/Management/profodora.png" alt="Prof. Odora" class="profile-img">
                        <h3 class="card-name">Prof. Ronald James Odora</h3>
                        <p class="card-position">Research Coordinator </p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">, PhD - Central University of Technology, Bloemfontein</div>
                            <div class="education-item">MEd - University of Manchester, United Kingdom</div>
                         
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
				 <!-- Team Member 6 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/Management/omo.jpg" alt="Mr. Ottober" class="profile-img">
                        <h3 class="card-name">Mr. Ottober Matthew Obol</h3>
                        <p class="card-position">Human Resource Officer</p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">Masters of Education- Uganda Martyrs University </div>
                            <div class="education-item">Bachelor of Education - Makerere University</div>
							<div class="education-item">Diploma in Education Secondary ITEK</div>
                         
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
				 <!-- Team Member 6 -->
                <div class="team-card">
                    <div class="card-header">
                        <img src="https://ush.ac.ug/assets/img/clients/bruno.jpg" alt="Mr. Robinson Otim" class="profile-img">
                        <h3 class="card-name">Mr. Boniface Bruno Onencan</h3>
                        <p class="card-position">Assistant Academic Registrar  </p>
                    </div>
                    <div class="card-content">
                        <div class="education-section">
                            <h4>Education</h4>
                            <div class="education-item">MA, Peace and Justice Studies - University of San Diego, USA </div>
                            <div class="education-item">BA. In Social and Philosophical Studies (Makerere University)</div>
                         
                        </div>
                        <div class="contact-info">
                            <a href="#" class="contact-link"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-phone"></i></a>
                            <a href="#" class="contact-link"><i class="fas fa-globe"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
<footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>About Us</h3>
                <p>The University of the Sacred Heart – Gulu 
                      is a university established to underscore, highlight, and 
                      provide for a continuous and ongoing investigation, critical academic and social reflection 
                      </p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="https://ush.ac.ug/Newsite/programs">Programs</a></li>
                    <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSezQRYX65WOzC56NelVfn7JmT3_TLMD6_I19XCjPILtT-W5Ng/viewform?vc=0&c=0&w=1&flr=0&pli=1" target="_blank"">Admissions</a></li>
                    <li><a href="#">Campus Tour</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> University of the Sacred Heart Gulu
P.O BOX 374
Next to St. Joseph's Catholic Cathedral
Gulu West Division, Gulu City, Uganda</li>
                    <li><i class="fas fa-phone"></i> +256 393 194887, +256 393 194886, +256 393 194928, +256 788 121609</li>
                    <li><i class="fas fa-envelope"></i> office@ush.ac.ug registrar@ush.ac.ug</li>
                    <li><i class="fas fa-clock"></i> Mon-Fri: 8:00 AM - 5:00 PM</li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter to get the latest news and updates.</p>
                <div class="search-box">
                    <input type="email" placeholder="Your Email Address">
                    <button>Subscribe</button>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 University of the Sacred Heart Gulu. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-toggle').addEventListener('click', function() {
            document.querySelector('.main-menu').classList.toggle('show');
        });

        // Carousel functionality
        const carousel = document.querySelector('.carousel-inner');
        const items = document.querySelectorAll('.carousel-item');
        const prevBtn = document.querySelector('.carousel-control.prev');
        const nextBtn = document.querySelector('.carousel-control.next');
        let currentIndex = 0;

        function updateCarousel() {
            carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
        }

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex + 1) % items.length;
            updateCarousel();
        });

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex - 1 + items.length) % items.length;
            updateCarousel();
        });

        // Auto slide every 5 seconds
        setInterval(function() {
            currentIndex = (currentIndex + 1) % items.length;
            updateCarousel();
        }, 5000);

        // Dropdown menu functionality for touch devices
        if (window.matchMedia("(max-width: 992px)").matches) {
            document.querySelectorAll('.main-menu > li').forEach(item => {
                item.addEventListener('click', function(e) {
                    if (e.target.tagName === 'A' && this.querySelector('.dropdown-menu')) {
                        e.preventDefault();
                        this.querySelector('.dropdown-menu').classList.toggle('show');
                    }
                });
            });
        }
    </script>
	<script>
        // Simple animation for card entrance
        document.addEventListener('DOMContentLoaded', function() {
            const teamCards = document.querySelectorAll('.team-card');
            
            teamCards.forEach((card, index) => {
                // Add a slight delay for each card to create a staggered effect
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>


