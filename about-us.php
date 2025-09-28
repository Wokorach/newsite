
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

        /* Course Search */
        .course-search {
            padding: 60px 20px;
            background: white;
            text-align: center;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: #8F1402;
        }

        .section-title h2 {
            font-size: 2.2rem;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        .search-box {
            max-width: 700px;
            margin: 0 auto;
            display: flex;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 50px;
            overflow: hidden;
        }

        .search-box input {
            flex: 1;
            padding: 15px 25px;
            border: none;
            background: #f5f5f5;
            font-size: 16px;
        }

        .search-box button {
            background: #063301;
            color: white;
            border: none;
            padding: 15px 30px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background: #063301;
        }

        /* About University */
        .about-university {
            padding: 60px 20px;
            background: #f0f4f8;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            align-items: center;
        }
        .history-content {
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            align-items: center;
			color: #063301;
            margin-bottom: 20px;
        }
		.history-content h2{
		margin-bottom: 20px;
            color: #CD1C18;	
		}
		.history-content p{
		margin-bottom: 20px;
            color: #555;	
		}
        .about-text h2 {
            color: #063301;
            margin-bottom: 20px;
        }

        .about-text p {
            margin-bottom: 20px;
            color: #555;
        }

        .about-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Button Links */
        .button-links {
            padding: 60px 20px;
            background: white;
        }

        .buttons-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .button-link {
            background: linear-gradient(135deg, #063301, #063301);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .button-link:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .button-link i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }

        .button-link h3 {
            font-size: 1.2rem;
        }

        /* Events and News */
        .events-news {
            padding: 60px 20px;
            background: #f0f4f8;
        }

        .events-news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .event-card, .news-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .event-image, .news-image {
            height: 200px;
            overflow: hidden;
        }

        .event-image img, .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .event-card:hover .event-image img,
        .news-card:hover .news-image img {
            transform: scale(1.05);
        }

        .event-details, .news-details {
            padding: 20px;
        }

        .event-date {
            color: #ff6b6b;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .event-title, .news-title {
            color: #063301;
            margin-bottom: 10px;
        }

        .event-desc, .news-desc {
            color: #666;
            margin-bottom: 15px;
        }

        .read-more {
            color: #063301;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }

        .read-more i {
            margin-left: 5px;
            transition: transform 0.3s;
        }

        .read-more:hover i {
            transform: translateX(5px);
        }

        /* Testimonials */
        .testimonials {
            padding: 60px 20px;
            background: white;
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: #f0f4f8;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            font-size: 5rem;
            color: rgba(26, 42, 108, 0.1);
            position: absolute;
            top: 10px;
            left: 20px;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            color: #555;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
        }

        .author-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            color: #063301;
            margin-bottom: 5px;
        }

        .author-info p {
            color: #666;
            font-size: 14px;
        }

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
			    <a href="#"><i class="fas fa-book"></i> E-Library</a>
                <a href="#"><i class="fas fa-user"></i> Student Portal</a>
                <a href="#"><i class="fas fa-envelope"></i> Contact</a>
            </div>
        </div>
        <div class="main-nav">
            <div class="nav-container">
                <button class="mobile-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <ul class="main-menu">
                    <li><a href="#">Home</a></li>
                    <li>
                        <a href="#">About <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Foundation</a></li>
                            <li><a href="#">Governance</a></li>
                            <li><a href="#">Campus</a></li>
                            <li><a href="#">Careers</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Academics <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Programs</a></li>
                            <li><a href="#">Courses</a></li>
                            <li><a href="#">Faculty</a></li>
                            <li><a href="#">Research</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Admissions <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Apply Now</a></li>
                            <li><a href="#">Requirements</a></li>
                            <li><a href="#">Tuition & Fees</a></li>
                            <li><a href="#">Scholarships</a></li>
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

    

    <!-- About University -->
    <section class="about-university">
        <div class="section-title">
            <h2>About Our University</h2>
            <p>Learn about who we are and what makes us a unique Institution.</p>
        </div>
        <div class="about-content">
            <div class="about-text">
                <h2>Health of Mind, Heart and Body for Integral Development</h2>
                <p>The University of the Sacred Heart – Gulu 
                      is a university established in the Archdiocese of Gulu. 
                      Its establishment is meant to underscore, highlight, and 
                      provide for a continuous and ongoing investigation, critical academic and social reflection 
                      into personal and societal need for healing, as well as intervention, particularly in post conflict situations so 
                      as to promote the common dignity and humanity shared by all people.</p>             
            </div>
            <div class="about-image">
                <img src="https://ush.ac.ug/assets/img/build1.png" alt="University Campus">
            </div>     
        </div>
		<div class="history-content">
		<h2>TOWARDS THE BIRTH OF A UNIVERSITY - A DECADE OF SERVICE AND HOPE</h2>
			<p>The founding of the University of the Sacred Heart Gulu (USHG) traces its
			origins to a moment of deep pastoral reflection and prophetic vision. Ten years ago, 
			amidst the echoes of post-war recovery in Northern Uganda, Most Rev. Dr. John Baptist Odama, 
			then Archbishop of Gulu, led the Archdiocese in an audacious and hope-filled journey to respond 
			to the wounds of a traumatized society.</p>

            <p>Inspired by the conviction that healing and integral human development must be at the core
			of higher education, the Archdiocese of Gulu became the cradle for this noble vision. 
			In close consultation with partners, educationists, religious leaders, and community voices,
			the foundation for USHG was laid-not merely as an institution of academic learning, but as a 
			beacon of healing, reconciliation, and transformation.</p>

             <h2>REVISITING CONTEXT AND PURPOSE</h2>

            <p>The early 2000s had left Northern Uganda ravaged by over two decades of conflict, with lasting 
			scars on individuals, families, and communities. It was in this aftermath-marked by deep psychological
			trauma, broken societal structures, and compromised human dignity-that the idea of a university rooted in healing began to take shape.</p>

            <p>Even beyond the region, Uganda and its neighboring countries-South Sudan, Congo, Rwanda-have all faced the devastations of conflict. 
			The call for peace, justice, and healing remains as urgent today as it was then. As the university marks a decade, 
			we affirm: healin is still needed, and education remains one of the most powerful tools in the service peace.</p>
			
			<h2>A DECADE OF PURPOSEFUL IMPACT</h2>

            <p>Since its founding in 2016, USHG has stayed true to its mission: to 
			contribute to personal and social healing, growth, and holistic development.

            Through its academic programs, outreach initiatives, and partnerships,
			USHG has become more than an institution, it is a movement for healing and transformation.</p>
			<p>With the motto. "Health of Mind, Heart and Body for Integral Development," 
			the university has centered the dignity of the human person in every endeavor.

            The foundational philosophy-drawn from John 10:10, "I have come that they may have life.
            and have it to the full"-remains the compass guiding all operations. At USHG, education is not
			limited to acquiring information; it is a process of formation, of shaping minds, healing hearts, and preparing hands to serve.</p>

            <h2>EDUCATION AS A HEALING MISSION</h2>

            <p>From its first days, USHG made deliberate choices to reflect its mission in action:<br>

            All students go through a Foundation Program that includes Christian ethics, trauma healing,
			peacebuilding, environmental stewardship, and digital literacy.<br>

            Community service is integral-students and staff learn with and from the community, 
			engaging in real-world challenges and contributing to social transformation.<br>

            Holistic program design ensures that every discipline-be it business, agriculture, psychology, 
			or theology-contributes to the building of a just, peaceful, and healthy society.<br>

            These choices have not only shaped a unique identity for USHG, but have also produced graduates 
			who are conscious change agents, committed to justice, healing, and responsible citizenship.</br>
			<h2>SHORT-TERM INTERVENTIONS, LONG-TERM TRANSFORMATION</h2>
		  <p>Through targeted outreach programs, individual and community wellbeing. 
		  USHG has made visible contributions to Whether through counseling services, youth empowerment projects, 
		  social enterprise incubation, or conflict mediation initiatives-the university has consistently shown
		  that education can be a tool for both relief and renewal.</br>
          Policy engagement have started to shape More significantly, USHG's research and national conversations on 
		  education, peacebuilding, and development-particularly within faith-based and post-conflict contexts. 
		  Its presence has amplified the voice of Northern Uganda on the national academic and social landscape</p>
		  
          <h2>INSTITUTIONAL GOVERNANCE & LEADERSHIP</h2>	
		  <p>The University of the Sacred Heart Gulu (USHG) operates under the guidance of a functional University Council,
		  whose members are appointed by the Board of Trustees of the Archdiocese of Gulu, in line with the University Statute,
		  Council members serve renewable four-year terms.</br>
		  The first substantive University Council was appointed in December 2015 succeeding the Interim Council
		  that led during the Letter of Interim Authority period (2013-2015). The second University Council served 
		  from November 2019 until May 15, 2024, and was followed by the third University Council instituted in May 2024,
		  which continues to provide stability and oversight for the University's development.</p>

          <p>Alongside the Council, the University Senate plays a central rale in academic governance. Comprising 17 members 
		  (59% male, 41% female), including two student representatives, the Senate is responsible for implementing academic policies,
		  reviewing curricula, and approving new programs. It meets at least three times a year in accordance with University policy.</p>

          <p>USHG also boasts a functional University Management structure made up of 19 members (53% male, 47% female), including the Vice 
		  Chancellor, Deputy Vice Chancellor, Directors, Deans, and Section Heads. This team is charged with overseeing daily operations,
		  mobilization, and administration. Regular consultations with both staff and students further reinforce an inclusive governance model.</p>		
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
                    <li><a href="#">Programs</a></li>
                    <li><a href="#">Admissions</a></li>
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
</body>
</html>


