
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Academic Programs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        
        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') no-repeat center center/cover;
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
            margin: 0 auto 1.5rem;
        }
        
        /* Programs Section */
        .programs-section {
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
        
        .programs-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .program-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease;
        }
        
        .program-header {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            border-left: 5px solid #1a2a6c;
        }
        
        .program-header:hover {
            background-color: #f1f4f8;
        }
        
        .program-title {
            font-size: 1.3rem;
            color: #1a2a6c;
            font-weight: 600;
        }
        
        .expand-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e9ecef;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .expand-btn:hover {
            background: #dae0e5;
        }
        
        .expand-btn i {
            font-size: 1.2rem;
            color: #1a2a6c;
            transition: transform 0.3s ease;
        }
        
        .program-details {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease;
        }
        
        .program-details-content {
            padding: 0 1.5rem 1.5rem;
        }
        
        .detail-section {
            margin-bottom: 1.5rem;
        }
        
        .detail-section h4 {
            font-size: 1.1rem;
            color: #2b5876;
            margin-bottom: 0.8rem;
            padding-bottom: 5px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .detail-section ul {
            list-style-type: none;
        }
        
        .detail-section li {
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
            position: relative;
        }
        
        .detail-section li::before {
            content: "•";
            color: #2b5876;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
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
                            <li><a href="#">Programs</a></li>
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

    <!-- Programs Section -->
    <section class="programs-section">
        <div class="container">
            <h2 class="section-title">Our Academic Programs</h2>
			
            <div class="programs-list">
                <!-- Program 1 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Post Graduate Diploma in Strategic Management and Leadership</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>The Post Graduate Diploma in Strategic Management and Leadership (PGDSML) program at the University of the
								Sacred Heart Gulu (USHG) is a comprehensive postgraduate program designed for individuals aiming to enhance
								their management insights and leadership abilities. Tailored to meet the challenges of the modern, rapidly
								changing business environment, the program equips participants with essential skills to effectively manage
								resources in diverse sectors, including business, government, profit, and non-profit organizations.<br> 
								In today's dynamic landscape, strategic leadership is indispensable for organizational survival.
								Leaders must possess the vision and adaptability to navigate complexities and implement forward-thinking strategies,
								ensuring both profitability and sustainability. In Uganda and globally, there's a growing demand for strategic
								leaders and managers across various sectors such as business, education, healthcare, and technology.<br>
								The PGDSML program addresses this need by preparing graduates to engage with internal and external stakeholders, 
								overcome implementation challenges, and comprehend the interconnected and global nature of the modern business 
								environment. With a focus on strategic and critical thinking, the program empowers graduates to identify opportunities,
								create effective strategies, and adeptly manage teams and organizations. By nurturing these skills, the program not only
								enhances organizational survival but also fosters global trade and engagement, positioning graduates as competent leaders
								capable of steering organizations toward their strategic goals.</p>
                                <p><strong>Duration:</strong> 1 year</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    <li>A degree or a recognized relevent professional qualification from an accredited degree-awarding institution or its equivalents.</li>
                             
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Upon completion of the PGDSML program, graduates from the University of the Sacred Heart Gulu (USHG) are
								not only equipped to assume leadership roles but also possess the capabilities to excel in diverse 
								organizational scenarios. With a keen understanding of strategic management, they can optimize labor,
								processes, and resources in both profit and non-profit settings, demonstrating their ability to contribute 
								significantly to the success of any organization they are a part of.</p>
                                <ul>
                                    <li>Business Analyst</li>
                                    <li>Marketing Manager</li>
                                    <li>Financial Advisor</li>
                                    <li>Operations Manager</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Strategic Management</li>
                                    <li>Financial analysis and budgeting</li>
                                    <li>Marketing strategies and consumer behavior</li>
                                    <li>Business ethics and corporate responsibility</li>
                                    <li>Data analysis and decision-making</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Program 2 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Postgraduate Diploma in Business Intelligence and Data Analytics</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>Postgraduate Diploma in Business Intelligence and Data Analytics is a discipline that uses digital tools 
								and strategies to analyze business data. The Post Graduate Diploma in Business Intelligence and Data Analytics
								(PGD BIA) program of the University of the Sacred Heart Gulu (USHG) is a post-graduate level program designed
								to promote the critical & analytical understanding of data fluidity and its applications in daily business decisions.
								The program provides the foundational knowledge, skills, and tools to support data-driven decision-making.
								through business intelligence tools and applications used to collect and interpret data from various sources.
								The program enhances knowledge and skills in management reporting and performance management, data analytics 
								and information strategy & governance, data warehousing, and understanding how they can use them to make better
								business decisions.<br>
                                The program is mainly suited for people who are excited to find patterns, work with large amounts of data, and
								use it to derive the change in their company, organization, or community. Students pursuing the Post Graduate 
								Diploma in Business Intelligence and Data Analytics program at the University of the Sacred Heart Gulu shall be
								oriented towards an adaptable and flexible mindset focused on achieving sustainable results. collaborating and 
								working in teams and gaining openness to innovation, particularly to new patterns and trends which are shaping
								today’s business, digital, and technological environment.</p>
                                <p><strong>Duration:</strong> 1 year</p>
                                <p><strong></strong> </p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    <li>A degree or a recognized relevent professional qualification from an accredited degree-awarding institution or its equivalents.</li>
                                    
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Business Intell graduates have a 97% employment rate with an average starting salary of $75,000. Career opportunities include:</p>
                                <ul>
                                    <li>Financial analysis and budgeting</li>
                                    <li>Marketing strategies and consumer behavior</li>
                                    <li>Business ethics and corporate responsibility</li>
                                    <li>Data analysis and decision-making</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Statistical Analysis</li>
                                    <li>Data Driven Decisioning</li>
                                    <li>Data Mining</li>
                                    <li>Database management systems</li>
                                    <li>Financial Analysis</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Program 3 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Bachelor of Agrisystems Management</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>The Bachelor of Agri-systems Management (BSM) of the University of the Sacred Heart Gulu is a management-based
								undergraduate program that prepares professionals to manage agricultural systems and the agricultural value chain
								within and across the public and private sectors.<br>
                                The program employs a multidisciplinary system approach to instill and emphasize a combination of technical, practical, 
								theoretical, analytical, economic, business, and management knowledge and skills needed to effectively and productively
								manage the agricultural value chain right from the farm level to the global context.</p>
                                <p><strong>Duration:</strong> 3 years</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
								<li>Passed the Uganda Certificate of Education (UCE) (or its equivalent) with at least five (5)
									credits including English and Mathematics obtained at the same sitting. 
									Attained the Uganda Certificate of Advanced Education (UACE) or its equivalent, 
									with at least two principal passes in Economics, Geography, Chemistry, Biology, CRE, 
									Agriculture, Entrepreneurship, Physics, Food & Nutrition, Engineering, and Metalwork, 
									and Mathematics obtained at the same sitting.  </li>
                                    <li>Admission may be granted if a candidate possesses a National Diploma or its equivalent of at least a Second 
									Class standing or equivalent in agriculture, business, education, animal husbandry, veterinary, crop husbandry,
									environment, or other related disciplines, from recognized institutions.</li>
                                    <li>Admission may be granted under the mature age entry scheme after passing the appropriate Mature Age 
									Entry Examination set and approved by the Senate of the University of the Sacred Heart Gulu.</li>
                                    
                                   
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Graduates of this program will be able to analyze problems and derive solutions related to food production,
								food safety and security, agricultural logistics and product flow, Agro- processing, marketing, 
								finance, climate change, Agri-sustainability, rural innovation, market linkages, knowledge management, 
								political economy, globalization and the integration of agricultural networks to derive sustainable solutions 
								for increased efficiency and profitability in the agricultural sub-sector.</p>
                                <ul>
                                    <li>Agronomist</li>
                                    <li>Agricultural Crop Specialist</li>
                                    <li>Market Researcher</li>
                                    
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Theories of personality and development</li>
                                    <li>Research methods and statistics</li>
                                    <li>Abnormal psychology</li>
                                    <li>Cognitive processes</li>
                                    <li>Social and cultural influences on behavior</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                                <!-- Program 3 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Bachelor of Commerce</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>Our Psychology program explores human behavior and mental processes through scientific study. Students gain understanding of cognitive, emotional, and social processes.</p>
                                <p><strong>Duration:</strong> 3 years</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    
                                   <li>Two Principal passes in any subjects obtained at the same sitting at UACE and at least five passes at UCE  </li>
                                    <li>or a Credit Diploma</li>
                                    <li>or a degree from a recognized institution.</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Psychology graduates have diverse career opportunities with an 89% employment rate. Potential career paths include:</p>
                                <ul>
                                    <li>Counselor</li>
                                    <li>Human Resources Specialist</li>
                                    <li>Market Researcher</li>
                                    <li>Social Services</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Theories of personality and development</li>
                                    <li>Research methods and statistics</li>
                                    <li>Abnormal psychology</li>
                                    <li>Cognitive processes</li>
                                    <li>Social and cultural influences on behavior</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Program 4 -->
                                <!-- Program 3 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Bachelor of Counselling Psychology</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>Our Psychology program explores human behavior and mental processes through scientific study. Students gain understanding of cognitive, emotional, and social processes.</p>
                                <p><strong>Duration:</strong> 3 years</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    <li>Two Principal passes in any subjects obtained at the same sitting at UACE and at least five passes at UCE  </li>
                                    <li>or a Credit Diploma</li>
                                    <li>or a degree from a recognized institution.</li>
                                   
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Psychology graduates have diverse career opportunities with an 89% employment rate. Potential career paths include:</p>
                                <ul>
                                    <li>Counselor</li>
                                    <li>Human Resources Specialist</li>
                                    <li>Market Researcher</li>
                                    <li>Social Services</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Theories of personality and development</li>
                                    <li>Research methods and statistics</li>
                                    <li>Abnormal psychology</li>
                                    <li>Cognitive processes</li>
                                    <li>Social and cultural influences on behavior</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
				                <!-- Program 3 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Bachelor of Applied Information Technology</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>Our Psychology program explores human behavior and mental processes through scientific study. Students gain understanding of cognitive, emotional, and social processes.</p>
                                <p><strong>Duration:</strong> 3 years</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    <li>Two Principal passes in any subjects obtained at the same sitting at UACE and at least five passes at UCE  </li>
                                    <li>or a Credit Diploma</li>
                                    <li>or a degree from a recognized institution.</li>
                                   
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Psychology graduates have diverse career opportunities with an 89% employment rate. Potential career paths include:</p>
                                <ul>
                                    <li>Counselor</li>
                                    <li>Human Resources Specialist</li>
                                    <li>Market Researcher</li>
                                    <li>Social Services</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Theories of personality and development</li>
                                    <li>Research methods and statistics</li>
                                    <li>Abnormal psychology</li>
                                    <li>Cognitive processes</li>
                                    <li>Social and cultural influences on behavior</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                                <!-- Program 3 -->
                <div class="program-item">
                    <div class="program-header">
                        <h3 class="program-title">Bachelor of Information Systems</h3>
                        <button class="expand-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="program-details">
                        <div class="program-details-content">
                            <div class="detail-section">
                                <h4>Course Information</h4>
                                <p>Our Psychology program explores human behavior and mental processes through scientific study. Students gain understanding of cognitive, emotional, and social processes.</p>
                                <p><strong>Duration:</strong> 3 years</p>
                                <p><strong></strong></p>
                            </div>
                            <div class="detail-section">
                                <h4>Entry Requirements</h4>
                                <ul>
                                    <li>Two Principal passes in any subjects obtained at the same sitting at UACE and at least five passes at UCE  </li>
                                    <li>or a Credit Diploma</li>
                                    <li>or a degree from a recognized institution.</li>
                                   
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>Employability</h4>
                                <p>Psychology graduates have diverse career opportunities with an 89% employment rate. Potential career paths include:</p>
                                <ul>
                                    <li>Counselor</li>
                                    <li>Human Resources Specialist</li>
                                    <li>Market Researcher</li>
                                    <li>Social Services</li>
                                </ul>
                            </div>
                            <div class="detail-section">
                                <h4>What You'll Learn</h4>
                                <ul>
                                    <li>Theories of personality and development</li>
                                    <li>Research methods and statistics</li>
                                    <li>Abnormal psychology</li>
                                    <li>Cognitive processes</li>
                                    <li>Social and cultural influences on behavior</li>
                                </ul>
                            </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            const programHeaders = document.querySelectorAll('.program-header');
            
            programHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const programItem = this.parentElement;
                    const programDetails = programItem.querySelector('.program-details');
                    const expandBtn = this.querySelector('.expand-btn i');
                    
                    // Toggle the active class on the program item
                    programItem.classList.toggle('active');
                    
                    // Toggle the expand button icon
                    if (programItem.classList.contains('active')) {
                        expandBtn.classList.remove('fa-plus');
                        expandBtn.classList.add('fa-minus');
                        programDetails.style.maxHeight = programDetails.scrollHeight + 'px';
                    } else {
                        expandBtn.classList.remove('fa-minus');
                        expandBtn.classList.add('fa-plus');
                        programDetails.style.maxHeight = '0';
                    }
                    
                    // Close other open program details
                    document.querySelectorAll('.program-item').forEach(item => {
                        if (item !== programItem && item.classList.contains('active')) {
                            item.classList.remove('active');
                            item.querySelector('.program-details').style.maxHeight = '0';
                            item.querySelector('.expand-btn i').classList.remove('fa-minus');
                            item.querySelector('.expand-btn i').classList.add('fa-plus');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>


