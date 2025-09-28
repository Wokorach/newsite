
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University E-Library</title>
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
        
        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') no-repeat center center/cover;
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
        
        /* Search Bar */
        .search-bar {
            display: flex;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 30px 0 0 30px;
            font-size: 1rem;
        }
        
        .search-btn {
            padding: 0 25px;
            background: #ffc107;
            color: #333;
            border: none;
            border-radius: 0 30px 30px 0;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background: #e0a800;
        }
        
        /* Quick Links */
        .quick-links {
            background: white;
            padding: 2rem;
            margin: 2rem auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .quick-links h3 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #1a2a6c;
        }
        
        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .link-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
        
        .link-icon {
            width: 60px;
            height: 60px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: #1a2a6c;
            font-size: 1.5rem;
        }
        
        .link-card h4 {
            margin-bottom: 10px;
            color: #2b5876;
        }
        
        .link-card a {
            color: #1a2a6c;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .link-card a:hover {
            color: #ffc107;
            text-decoration: underline;
        }
        
        /* Databases Section */
        .databases-section {
            padding: 60px 60px 60px;;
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
        
        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 2rem;
        }
        
        .category-btn {
            padding: 10px 20px;
            background: #e9ecef;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .category-btn:hover, .category-btn.active {
            background: #1a2a6c;
            color: white;
        }
        
        .databases-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .database-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .database-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            padding: 1.5rem;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        .card-title {
            font-size: 1.3rem;
            color: #1a2a6c;
            margin-bottom: 5px;
        }
        
        .card-category {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .card-content {
            padding: 1.5rem;
            flex: 1;
        }
        
        .card-description {
            color: #495057;
            margin-bottom: 15px;
        }
        
        .access-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #1a2a6c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .access-btn:hover {
            background: #2b5876;
            transform: translateY(-2px);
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h2>USHG E-Library Portal</h2>
            <p>Access thousands of academic resources, databases, and research materials</p>
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Search databases, journals, articles...">
                <button class="search-btn">Search</button>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <div class="container">
        <div class="quick-links">
            <h3>Quick Access</h3>
            <div class="links-grid">
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h4>E-Books</h4>
                    <a href="#">Access Collection</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h4>E-Journals</h4>
                    <a href="#">Browse Journals</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Theses</h4>
                    <a href="#">Digital Repository</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <h4>Multimedia</h4>
                    <a href="#">Video Resources</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Databases Section -->
    <section class="databases-section">
        <div class="container">
            <h2 class="section-title">Online Databases</h2>
            
            <div class="category-filter">
                <button class="category-btn active">All</button>
                <button class="category-btn">Science & Technology</button>
                <button class="category-btn">Arts & Humanities</button>
                <button class="category-btn">Business & Economics</button>
                <button class="category-btn">Health Sciences</button>
                <button class="category-btn">Social Sciences</button>
            </div>
            <div style="text-align: center; color:red"><h3 class="quick-links">CUUL/INASP E-Resources require valid USH-Gulu login credentials</h3></div>
            <div class="databases-grid">
                <!-- Database 1 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">American Chemical Society (ACS) Journals and Magazines[CUUL/INASP]</h3>
                        <p class="card-category">Science & Technology</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">The American Chemical Society is the leading publisher of peer-reviewed research journals in the 
						chemical and related sciences, serving scientific communities worldwide. </p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://pubs.acs.org" target ="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
                <!-- Database 2 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">American Society of Civil Engineers (ASCE) Journals Online[CUUL/INASP]</h3>
                        <p class="card-category">Science & Technology</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">ASCE Journals Online</em> provides unprecedented access to 36 Peer-reviewed
						journals with more than 67,000 full-text papers and a 34-Year archive from 1983 to the present.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://ascelibrary.org" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
                <!-- Database 3 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">British Institute of Radiology Journals[CUUL/INASP]</h3>
                        <p class="card-category">Health Sciences</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Access to British Journal of Radiology (BJR), BJR/case reports and Dentomaxillofacial Radiology (DMFR)</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.birpublications.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
                <!-- Database 4 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Cambridge Core[CUUL/INASP]</h3>
                        <p class="card-category">Science & Technology</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Full text of over 380 Cambridge University Press Online Journals</p>
                        <a a href="http://lib.ush.ac.ug:2048/login?url=https://www.cambridge.org/core" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
                <!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Directory of Open Access Books (DOAB)[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">The Directory of Open Access Books is a service of OAPEN Foundation and contains academic, peer reviewed books.</p>
                        <a href="http://doabooks.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Directory of Open Access Journals (DOAJ)[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">DOAJ is a community-curated online directory that indexes and provides access to high quality, open access, peer-reviewed journals.</p>
                        <a href="https://doaj.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Geological Society The Lyell Collection Complete[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">The <em>Lyell Collection</em> is an electronic resource containing new and archival journal, Special Publication and book content, published by the Geological Society of London.
						It contains key peer-reviewed Earth science literature of the highest quality.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.nrcresearchpress.com/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Google Scholar[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Google Scholar provides a simple way to broadly search for scholarly literature. From one place, you can search across many disciplines and sources.</p>
                        <a href="https://scholar.google.com/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">GreenFILE[EBSCO]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">GreenFILE</i> offers well-researched information covering all aspects of human impact to the environment. Its collection of scholarly, government and general-interest titles includes content on global warming, green building, pollution, sustainable agriculture, renewable energy, recycling, and more. The database provides indexing and abstracts for more than 384,000 records, as well as Open Access full text for more than 4,700 records.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://search.ebscohost.com/login.aspx?authtype=ip,uid&amp;profile=ehost&amp;defaultdb=8gh" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">HighWire Free Online Full-text Articles[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">HighWire Press is the largest archive of free full-text science on Earth! As of 3/25/15, we are assisting in the online publication of 2,434,604 free full-text articles and 7,659,003 total articles. There are 5 sites with free trial periods, and 80 completely free sites. 170 sites have free back issues, and 344 sites have pay per view!</p>
                        <a href="http://highwire.stanford.edu/lists/freeart.dtl" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Internet Archive</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Internet Archive</em> is a non-profit library of millions of free books, movies, software, music, websites, and more.</p>
                        <a href="https://archive.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">JSTOR[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">JSTOR is a growing digital library of academic journals, books, and primary source objects that helps students, scholars, and other individuals discover, use, and build upon a wide range of content through a powerful research and teaching platform.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.jstor.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Library, Information Science & Technology Abstracts (LISTA)[EBSCO]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Library, Information Science &amp; Technology Abstracts (LISTA) indexes more than 560 core journals, nearly 50 priority journals, and nearly 125 selective journals; plus books, research reports and proceedings. Subject coverage includes librarianship, classification, cataloging, bibliometrics, online information retrieval, information management and more. Coverage in the database extends back as far as the mid-1960s.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://search.ebscohost.com/login.aspx?authtype=ip,uid&amp;profile=ehost&amp;defaultdb=lxh" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Liebert Online[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Founded in 1980, Mary Ann Liebert, Inc. is universally acknowledged for establishing authoritative peer-reviewed journals in the most promising areas of biotechnology, biomedical research/life sciences, clinical medicine and surgery, and law.Liebert Online delivers electronic access to peer-reviewed journals published by Mary Ann Liebert, Inc.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.liebertpub.com" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">NRC Research Press journals[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Full text of 20 online peer-reviewed journals in a broad range of scientific disciplines with back files dating back to 1996 in most cases.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.nrcresearchpress.com/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Open Textbook Library[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Open textbooks are textbooks that have been funded, published, and licensed to be freely used, adapted, and distributed. These books have been reviewed by faculty from a variety of colleges and universities to assess their quality. These books can be downloaded for no cost, or printed at low cost. All textbooks are either used at multiple higher education institutions; or affiliated with an institution, scholarly society, or professional organization.</p>
                        <a href="http://open.umn.edu/opentextbooks/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Oxford English Dictionary Online[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">The Oxford English Dictionary is widely regarded as the accepted authority on the English language.  It is the most comprehensive record of the English language in the world.  As a historical dictionary, the OED is very different from those of current English, in which the focus is on present-day meanings.  You&#8217;ll still find these in the OED, but you&#8217;ll also find the history of individual words and of the language, traced through more than 3 million quotations.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.oed.com" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">PhilPapers[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">PhilPapers is a comprehensive index and bibliography of philosophy maintained by the community of philosophers. We monitor all sources of research content in philosophy, including journals</p>
                        <a href="https://philpapers.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">PLOS Journals[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">PLOS publishes a suite of peer-reviewed Open Access journals featuring quality research, expert commentary and critical analysis across all areas of science and medicine. Each journal is editorially independent and specialized with regard to both its selection criteria and breadth of content.</p>
                        <a href="https://www.plos.org/publications" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Policy Press[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Policy Press publishes nine highly prestigious journals in the fields of public and social policy. Policy Press is a leading specialist social science publisher committed to journals that will have an impact on research, learning, policy and practice at an international level.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://www.ingentaconnect.com/content/tpp" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Project Gutenberg[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Project Gutenberg offers over 53,000 free ebooks: choose among free epub books, free kindle books, download them or read them online.</p>
                        <a href="http://www.gutenberg.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Project MUSE journals[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Project MUSE provides online access to over 650 full-text journals from over 200 non-profit publishers in the humanities and social sciences.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://muse.jhu.edu/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">PubMed Central[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">PubMed Central (PMC) is a free full-text archive of biomedical and life sciences journal literature at the U.S. National Institutes of Health&#8217;s National Library of Medicine (NIH/NLM).</p>
                        <a href="https://www.ncbi.nlm.nih.gov/pmc/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Research4Life[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Research4Life is a public-private partnership of the WHO, FAO, UNEP, WIPO, Cornell and Yale Universities, the International Association of Scientific, Technical &amp; Medical Publishers and up to 185 international scientific publishers.Online access to up to 79,000 peer-reviewed international scientific journals, books, and databases.</p>
                        <a href="http://login.research4life.org/tacgw/login.cshtml" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Royal Society of Chemistry &#8211; RSC Journals Archive[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Articles published by the <em>Royal Society of Chemistry and its forerunner societies from 1841 (the first issue of Memoirs and Proceedings of the Chemical Society) to 2007.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://pubs.rsc.org/en/journals?key=title&amp;value=archive" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Sage Journals[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">A portfolio of over 900 journals in the business, humanities, social sciences and science, technology and medicine (STM).</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://online.sagepub.com" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Wiley Online Library SSH[CUUL/INASP]</h3>
                        <p class="card-category">Arts & Humanities</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Wiley Online Library</em> is a leading international resource for scholarly content providing access to millions of articles across a wide range of journals. This package provides access to over 500 journals in the Social Sciences and Humanities.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://onlinelibrary.wiley.com" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Asbat Digital Library</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Asbat Digital Library is Africa’s Biggest Digital Library with Free Teaching, Learning Content and Educational Resources.</p>
                        <a href="https://www.asbatdigitallibrary.org/" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Society for Industrial and Applied Mathematics (SIAM) Journals[CUUL/INASP]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">SIAM publishes 16 journals for the applied math and computational science communities, and of these, 5 are ranked in the top 30 of 255 journals in the Mathematics, Applied category in terms of Impact Factors.</p>
                        <a href="http://lib.ush.ac.ug:2048/login?url=http://epubs.siam.org/journals" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
				<!-- Database 5 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">Stanford Encyclopedia of Philosophy[OpenSource]</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Online encyclopedia covering the history of philosophy, it&#8217;s main concepts, and thinkers.</p>
                        <a href="https://plato.stanford.edu/contents.html" target="_blank" class="access-btn">Access Database</a>
                    </div>
                </div>
                
                <!-- Database 6 -->
                <div class="database-card">
                    <div class="card-header">
                        <h3 class="card-title">EBSCOhost</h3>
                        <p class="card-category">Multidisciplinary</p>
                    </div>
                    <div class="card-content">
                        <p class="card-description">Premium research databases, e-journals, and magazine subscriptions.</p>
                        <a href="#" class="access-btn">Access Database</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        // Simple filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.category-btn');
            const databaseCards = document.querySelectorAll('.database-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.textContent;
                    
                    // Filter cards
                    databaseCards.forEach(card => {
                        if (filterValue === 'All') {
                            card.style.display = 'flex';
                        } else {
                            const cardCategory = card.querySelector('.card-category').textContent;
                            if (cardCategory.includes(filterValue)) {
                                card.style.display = 'flex';
                            } else {
                                card.style.display = 'none';
                            }
                        }
                    });
                });
            });
            
            // Search functionality
            const searchInput = document.querySelector('.search-input');
            const searchBtn = document.querySelector('.search-btn');
            
            searchBtn.addEventListener('click', function() {
                const searchTerm = searchInput.value.toLowerCase();
                
                databaseCards.forEach(card => {
                    const cardTitle = card.querySelector('.card-title').textContent.toLowerCase();
                    const cardDesc = card.querySelector('.card-description').textContent.toLowerCase();
                    const cardCategory = card.querySelector('.card-category').textContent.toLowerCase();
                    
                    if (cardTitle.includes(searchTerm) || cardDesc.includes(searchTerm) || cardCategory.includes(searchTerm)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
            
            // Allow pressing Enter to search
            searchInput.addEventListener('keyup', function(event) {
                if (event.key === 'Enter') {
                    searchBtn.click();
                }
            });
        });
    </script>
</body>
</html>