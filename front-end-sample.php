    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Open Sans', 'Helvetica Neue', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            color: #000000;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -0.025em;
            margin-bottom: 1rem;
            color: #000000;
        }
        
        h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 700;
            letter-spacing: -0.04em;
        }
        
        h2 {
            font-size: clamp(1.75rem, 4vw, 3rem);
            font-weight: 600;
            letter-spacing: -0.03em;
        }
        
        h3 {
            font-size: clamp(1.25rem, 3vw, 1.875rem);
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        
        p {
            line-height: 1.7;
            font-weight: 400;
            margin-bottom: 1rem;
            color: #585a5f;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        
        .section-padding {
            padding: 5rem 0;
        }
        
        .section-padding-sm {
            padding: 3rem 0;
        }
        
        /* Navigation */
        .nav {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 4.5rem;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo-section img {
            height: 2.5rem;
            width: auto;
        }
        
        .logo-text {
            font-weight: 700;
            font-size: 1.25rem;
            color: #000000;
        }
        
        .logo-subtext {
            font-size: 0.875rem;
            color: #585a5f;
            font-weight: 500;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .phone-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #585a5f;
            font-weight: 500;
        }
        
        /* Buttons */
        .btn {
            padding: 0.875rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            text-align: center;
        }
        
        .btn-primary {
            background: #de5428;
            color: white;
            box-shadow: 0 4px 14px rgba(222, 84, 40, 0.3);
        }
        
        .btn-primary:hover {
            background: #c44820;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(222, 84, 40, 0.4);
        }
        
        .btn-secondary {
            background: #fae100;
            color: #000000;
            box-shadow: 0 4px 14px rgba(250, 225, 0, 0.3);
        }
        
        .btn-secondary:hover {
            background: #e6cc00;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(250, 225, 0, 0.4);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #ffffff;
            color: white;
        }
        
        .btn-outline:hover {
            background: #ffffff;
            color: #000000;
        }
        
        .btn-lg {
            padding: 1.25rem 2.5rem;
            font-size: 1.125rem;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #000000 0%, #585a5f 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://onsitetraining.com.au/wp-content/uploads/2025/06/hero-section-scaled.jpg') center/cover;
            opacity: 0.3;
            z-index: 1;
        }
        
        .hero-content {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .badge {
            background: #fae100;
            color: #000000;
            padding: 0.75rem 1.5rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 2rem;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(250, 225, 0, 0.3);
        }
        
        .hero h1 {
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #de5428 0%, #fae100 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero p {
            font-size: 1.375rem;
            margin-bottom: 3rem;
            opacity: 0.9;
            color: #ffffff;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin-bottom: 3rem;
        }
        
        .hero-features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            font-size: 0.875rem;
        }
        
        .feature-badge {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 0.75rem 1.5rem;
            border-radius: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .feature-icon {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .icon-primary { background: #de5428; }
        .icon-secondary { background: #fae100; }
        .icon-white { background: #ffffff; }
        
        /* Stats Section */
        .stats {
            background: #de5428;
            padding: 4rem 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            text-align: center;
        }
        
        .stat-item {
            padding: 1.5rem;
        }
        
        .stat-category {
            background: #000000;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
            display: inline-block;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 1rem;
            color: white;
            font-weight: 500;
            opacity: 0.9;
        }
        
        /* Pain Point Section */
        .pain-point-section {
            background: #f8f9fa;
            padding: 5rem 0;
        }
        
        .pain-point-grid {
            display: flex;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            
        }
        
        .pain-point-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 76%;
        }
        
        .pain-point-image {
            position: relative;
            overflow: hidden;
            width: 50%;
            margin-top:68px;
        }
        
        .pain-point-img {
            width: 100%;
            height: 743px !important;
            object-fit: cover;
            object-position: center;
        }
        
        .pain-point-content h2 {
            font-size: clamp(1.5rem, 3vw, 2.25rem);
            color: #000000;
            margin-bottom: 2rem;
            line-height: 1.3;
            font-weight: 600;
        }
        
        .pain-point-questions {
            margin-bottom: 2.5rem;
        }
        
        .pain-point-questions p {
            font-size: 1.125rem;
            color: #585a5f;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-style: italic;
        }
        
        .solution-highlight {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            border-left: 4px solid #de5428;
            margin-bottom: 2.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .solution-highlight h3 {
            color: #de5428;
            margin-bottom: 1rem;
            font-size: 1.375rem;
            font-weight: 600;
        }
        
        .solution-highlight p {
            color: #000000;
            font-size: 1.125rem;
            line-height: 1.6;
            margin-bottom: 0;
            font-weight: 500;
        }
        
        /* Why Choose Section */
        .why-choose {
            background: #de5428;
            padding: 5rem 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .why-choose .section-header h2 {
            margin-bottom: 1.5rem;
            color: white;
            white-space: nowrap;
            font-size: clamp(1.5rem, 4vw, 2.5rem);
        }
        
        .why-choose .section-header p {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            color: white;
            opacity: 0.9;
            white-space: nowrap;
        }
        
        .section-header h2 {
            margin-bottom: 1.5rem;
        }
        
        .section-header p {
            font-size: 1.25rem;
            color: #585a5f;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 1rem;
            padding: 2.5rem;
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #de5428 0%, #fae100 100%);
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-card h3 {
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: #585a5f;
            margin-bottom: 0;
            line-height: 1.7;
        }
        
        .feature-icon-large {
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .custom-icon {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .icon-primary-bg { background: #de5428; }
        .icon-secondary-bg { background: #fae100; color: #000000; }
        .icon-dark-bg { background: #000000; }
        
        /* Course Overview */
        .course-overview {
            background: #f8f9fa;
            padding: 5rem 0;
        }
        
        .course-grid {
            display: flex;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            align-items: center;
            margin-top: 3rem;
            
        }
        
        .course-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 59%;
        }
        
        .course-image-container {
            position: relative;
            overflow: hidden;
            width: 50%;
        }
        
        .course-image {
            width: 100%;
            height: 661px!important;
            object-fit: cover;
            object-position: center;
        }
        
        .course-list {
            margin-bottom: 1.5rem;
            color: #000000;
        }
        
        .course-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 0.5rem;
            border-left: 4px solid #de5428;
        }
        
        .check-icon {
            width: 1.5rem;
            height: 1.5rem;
            background: #de5428;
            border-radius: 50%;
            flex-shrink: 0;
            position: relative;
            margin-top: 0.125rem;
        }
        
        .check-icon::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
        }
        
        .course-item-content {
            flex: 1;
        }
        
        .course-item strong {
            color: #000000;
            font-weight: 600;
        }
        
        /* Part B Section */
        .part-b-section {
            background: #ffffff;
            padding: 5rem 0;
        }
        
        .part-b-grid {
            display: flex;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            align-items: center;
            margin-top: 3rem;
            
        }
        
        .part-b-image-container {
            position: relative;
            overflow: hidden;
            width: 50%;
        }
        
        .part-b-image {
            width: 100%;
            height: 741px !important;
            object-fit: cover;
            object-position: center;
        }
        
        .part-b-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 59%;
        }
        
        .part-b-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 2rem;
        }
        
        .part-b-badge {
            background: #fae100;
            color: #000000;
            padding: 0.5rem 1rem;
            border-radius: 1.5rem;
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        .part-b-content h2 {
            margin-bottom: 1.5rem;
            color: #000000;
        }
        
        .part-b-content p {
            margin-bottom: 1.5rem;
            color: #585a5f;
            line-height: 1.7;
        }
        
        /* Testimonials Section */
        .testimonials {
            background: #fdc215;
            padding: 5rem 0;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }
        
        .testimonial-card {
            background: #f8f9fa;
            border-radius: 1rem;
            padding: 2.5rem;
            position: relative;
            border-left: 4px solid #fae100;
        }
        
        .testimonial-quote {
            font-size: 1.125rem;
            line-height: 1.7;
            color: #000000;
            margin-bottom: 2rem;
            font-style: italic;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .author-avatar {
            width: 3rem;
            height: 3rem;
            background: #de5428;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .author-info h4 {
            margin-bottom: 0.25rem;
            color: #000000;
        }
        
        .author-info p {
            margin: 0;
            font-size: 0.875rem;
            color: #585a5f;
        }
        
        /* Client Logos Section */
        .client-logos {
            background: #ffffff;
            padding: 4rem 0;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .client-logos h2 {
            text-align: center;
            margin-bottom: 3rem;
            color: #000000;
        }
        
        .logos-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 2rem;
            align-items: center;
            justify-items: center;
        }
        
        .logo-item {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            border: 1px solid #f0f0f0;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            background: white;
            width: 100%;
            height: 80px;
        }
        
        .logo-item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            opacity: 0.8;
        }
        
        .logo-item img {
            max-width: 120px;
            max-height: 60px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        
        /* Enrollment Form */
        .enrollment {
            background: #de5428;
            padding: 5rem 0;
        }
        
        .enrollment-content {
            max-width: 800px;
            margin: 0 auto;
            color: white;
        }
        
        .enrollment-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .enrollment-header h2 {
            margin-bottom: 1rem;
            color: white;
            
        }
        
        .enrollment-header p {
            font-size: 1.125rem;
            color: #585a5f;
            color: white;
        }
        
        .form-card {
            
          
        }
        
        .form-card h3 {
            margin-bottom: 1rem;
            text-align: center;
            color: white;
        }
        
        .form-card > p {
            text-align: center;
            margin-bottom: 2rem;
            color: #585a5f;
        }
        
        /* Footer */
        .footer {
            background: #000000;
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2.5rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            color: white;
            margin-bottom: 1.5rem;
            font-size: 1.125rem;
        }
        
        .footer-section p,
        .footer-section div {
            color: #cccccc;
            margin-bottom: 0.75rem;
            line-height: 1.6;
        }
        .clients{
            font-size: 48px;
        }
        
        .footer-bottom {
            border-top: 1px solid #333333;
            padding-top: 1.5rem;
            text-align: center;
        }
        
        .footer-bottom p {
            color: #999999;
            margin: 0;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            
            .why-choose .section-header p{
                white-space:normal;
            }
            .nav-content {
                flex-direction: column;
                height: auto;
                padding: 1rem 0;
                gap: 1rem;
            }
            
            .hero {
                min-height: 70vh;
                padding: 3rem 0;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-features {
                flex-direction: column;
                gap: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .features-grid,
            .testimonial-grid {
                grid-template-columns: 1fr;
            }
            
            .logos-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .course-grid {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            
            .course-content {
                order: 2;
                padding: 2rem;
            }
            
            .course-image-container {
                order: 1;
                min-height: 300px;
            }
            
            .part-b-grid {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            
            .part-b-content {
                order: 2;
                padding: 2rem;
            }
            
            .part-b-image-container {
                order: 1;
                min-height: 300px;
            }
            
            .pain-point-grid {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            
            .pain-point-content {
                order: 2;
                padding: 2rem;
            }
            
            .pain-point-image {
                order: 1;
                min-height: 300px;
            }
            
            .section-padding {
                padding: 3rem 0;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .features-grid,
            .testimonial-grid {
                grid-template-columns: 1fr;
            }
            
            .logos-grid {
                grid-template-columns: 1fr;
            }
            .pain-point-grid{
                flex-direction:column;
            }
            .pain-point-image{
                width: 100%;
            }
            .course-grid{
                flex-direction:column;
            }
            .course-image-container{
                width: 100%;
            }
            .course-content{
                width: 100%;
            }
            .part-b-grid{
                flex-direction: column;
            }
            .part-b-image-container{
                width: 100%;
            }
            .part-b-content{
                width: 100%;
            }
            .pain-point-content{
                width: 100%;
            }
            .pain-point-img{
                height: 435px !important;
            }
            .course-image{
                height: 361px!important;
            }
            .part-b-image{
                height: 341px !important;
            }
            .form-card{
                padding: 0px;
            }

        }
        
    </style>
    
<body>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="badge">Face to Face Intensive Workshop. No Homework Required.</div>
                <h1>
                    Certificate IV in Training<br>
                    <span class="text-gradient">and Assessment (TAE40122)</span>
                </h1>
                <p class="hero-subtitle">Struggling to Train Your Team and Make It Stick? Unlock Real Results with Strategic Onsite Training.</p>
                <div class="hero-buttons">
                    <a href="#enrollment" class="btn btn-primary btn-lg">Secure Your Spot Today</a>
                </div>
                <div class="hero-features">
                    <div class="feature-badge">
                        <div class="feature-icon icon-primary"></div>
                        Face to Face
                    </div>
                    <div class="feature-badge">
                        <div class="feature-icon icon-secondary"></div>
                        No Post Course Work
                    </div>
                    <div class="feature-badge">
                        <div class="feature-icon icon-white"></div>
                        Nationally Recognised
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-category">EXPERIENCE</div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Years of Experience</div>
                </div>
                <div class="stat-item">
                    <div class="stat-category">TRUSTED BY ORGANISATIONS</div>
                    <div class="stat-number">18,000+</div>
                    <div class="stat-label">Professionals Trained</div>
                </div>
                <div class="stat-item">
                    <div class="stat-category">VALUE</div>
                    <div class="stat-number">$5M</div>
                    <div class="stat-label">Savings for our Clients</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pain Point Section -->
    <section class="pain-point-section">
        <div class="container">
            <div class="pain-point-grid">
                <div class="pain-point-content">
                    <h2>Are you a supervisor who knows your job back to front — but struggle when it comes to training new crew and getting them up to speed safely and confidently?</h2>
                    
                    <div class="pain-point-questions">
                        <p>Are you seeing the signs — confused faces after your toolbox talks, constant questions, repeated mistakes, and pressure from management to lift the standard of your training?</p>
                        
                        <p>And is it leaving you frustrated, second-guessing yourself, and feeling like you're failing at something you were never really shown how to do properly?</p>
                    </div>
                    
                    <div class="solution-highlight">
                        <h3>That's exactly what Onsite Training Australia solves.</h3>
                        <p>We give supervisors a simple, practical framework to train, coach and lead their crew with confidence — so your message lands first time, new starters know exactly what to do, safety improves, and management sees you as the leader who gets results.</p>
                    </div>
                    
                    <a href="#enrollment" class="btn btn-primary btn-lg">GET THE TRAINING FRAMEWORK</a>
                </div>
                <div class="pain-point-image">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/pain-point-cert-iv.jpeg" alt="Supervisors training crew" class="pain-point-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Our TAE40122 Program?</h2>
                <p>Built for busy professionals who need practical, job-ready skills they can apply from day one</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon-large icon-primary-bg">
                        <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/icon-face-to-face.png" alt="Face to Face" class="custom-icon">
                    </div>
                    <h3>Onsite & Face-to-Face</h3>
                    <p>We come to you, delivering hands-on training using your workplace, tools, and documents — practical, relevant, and no downtime.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-large icon-secondary-bg">
                        <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/icon-no-homework.png" alt="No Homework" class="custom-icon">
                    </div>
                    <h3>No Homework</h3>
                    <p>All assessments are completed in-session. No follow-up tasks. No hassle. Just walk away fully qualified.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-large icon-dark-bg">
                        <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/icon-practical-skills.png" alt="Practical Skills" class="custom-icon">
                    </div>
                    <h3>Practical, Real-World Skills</h3>
                    <p>Delivered in real environments using real workplace scenarios, this hands-on course builds confident, capable trainers equipped to coach, mentor, and assess with impact.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Overview -->
    <section class="course-overview">
        <div class="container">
            <div class="section-header">
                
                <h2>Certificate IV in Training and Assessment PART A</h2>
              
                    <div class="part-b-badges" style="justify-content:center;">
                        <div class="part-b-badge">No Post-Course Homework</div>
                        <div class="part-b-badge">3-Day Workshop</div>
                        <div class="part-b-badge">Next Level Training</div>
                        </div>
        
            </div>
            <div class="course-grid">
                <div class="course-content">
                    <h2 style="font-size:20px;">Course Overview:<br> Empowering Your Team with Strategic Training</h2>
                      <h2 style="font-size:18px; font-weight:400"> Fee: $2,500 excl. GST</h2>
                    <div class="course-list">
                        <h2 style="font-size:32px;">Delivery Cluster</h2>
                        <div class="course-item">
                            <div class="check-icon"></div>
                            <div class="course-item-content">
                                <strong>TAEDEL311:</strong> Provide Work Skill Instruction<br>
                                Learn to deliver effective workplace training sessions
                            </div>
                        </div>
                        <div class="course-item">
                            <div class="check-icon"></div>
                            <div class="course-item-content">
                                <strong>TAEDEL411:</strong> Facilitate Vocational Training<br>
                                Master advanced facilitation techniques for adult learners
                            </div>
                        </div>

                        <div class="course-item">
                            <div class="check-icon"></div>
                            <div class="course-item-content">
                                <strong>TAEDEL412</strong> Facilitate workplace-based learning<br>
                                
                            </div>
                        </div>

                        <h2 style="font-size:32px;">Assessment Cluster</h2>

                        <div class="course-item">
                            <div class="check-icon"></div>
                            <div class="course-item-content">
                                <strong>TAEASS412:</strong> Assess Competence<br>
                                Develop skills to fairly and accurately assess learner competence
                            </div>
                        </div>
                        <div class="course-item">
                            <div class="check-icon"></div>
                            <div class="course-item-content">
                                <strong>TAEASS413:</strong> Participate in Assessment Validation<br>
                                Ensure assessment quality through validation processes
                            </div>
                        </div>

                            


                    </div>
                    <p>This course not only equips your team with the skills to deliver and assess training but also fosters a deeper understanding of how to engage learners effectively in dynamic, real-world environments. With our strategic training approach, you'll empower your staff to make an immediate impact in their training roles.</p>
                    <a href="#enrollment" class="btn btn-primary btn-lg">GET STARTED TODAY</a>
                </div>
                <div class="course-image-container">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/Course-Overview-Section-Image-scaled.jpg" alt="Training in action" class="course-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Certificate IV Part B Section -->
    <section class="part-b-section">
        <div class="container">
            <div class="part-b-grid">
                <div class="part-b-image-container">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/07/a0b24937-5df4-43e4-a9c9-e76c2c603bbb-1.jpeg" alt="Part B Training" class="part-b-image">
                    <div>
                        <p>Delivered For SpecTraining RTO#31971</p>
                        <div
                        style="display:flex; gap:10px;"
                        >
                            
                             <img class="" width="250px" height="50px" src="https://onsitetraining.com.au/wp-content/uploads/2025/06/WhatsApp-Image-2025-06-25-at-13.58.07-1.jpeg"> 
                            
                                                    <img class="" width="60px" height="20px" src="https://onsitetraining.com.au/wp-content/uploads/2025/06/WhatsApp-Image-2025-06-25-at-13.58.07.jpeg" class="part-b-image">  
                        
                       
                            
                        </div>

                    </div>
                </div>
                <div class="part-b-content">
                    <h2>Certificate IV in Training and Assessment Part B</h2>
                    <div class="part-b-badges">
                        <div class="part-b-badge">No Post-Course Homework</div>
                        <div class="part-b-badge">3-Day Workshop</div>
                        <div class="part-b-badge">Next Level Training</div>
                    </div>
                     <h2 style="font-size:18px; font-weight:400"> Fee: $2,500 excl. GST</h2>
                    <p>The Certificate IV TAE40122 (Part B) is designed to build upon the foundational skills learned in Part A, with a focus on more advanced aspects of training, including design, LLN (Language, Literacy, and Numeracy), mentoring, and professional development. Following a minimum 3 months of Training and Assessment you are now ready for the 3-day Part B course. It covers critical units such as Integrating Core Skills Support into Training and Assessment, Mentoring in the Workplace, and Designing Vocational Training Plans.</p>
                    <p>This part of the qualification is perfect for those who want to enhance their training and assessment capabilities, develop the skills to mentor others, and gain a deeper understanding of the vocational education and training (VET) sector. It's ideal for those looking to strengthen their role as mentors and develop comprehensive training plans aligned with national standards.</p>
                    <p>The full TAE40122 Certificate IV in Training and Assessment requires participants to complete a minimum of three days of practical, workplace-based training and assessment to ensure they are job-ready and industry-compliant.
</p>
                    <a href="#enrollment" class="btn btn-primary" style="margin-top: 1.5rem;">LEARN MORE</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>What Our Clients Say</h2>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        "The TAE40122 program transformed our training approach. Our supervisors now have the confidence and skills to deliver effective training that actually sticks. The practical, hands-on approach made all the difference."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">S</div>
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <p>HR Manager, Mining Operations</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        "Outstanding training delivery. The onsite approach meant zero downtime for our operations, and the trainers understood our industry challenges. Highly recommend for any organization serious about professional development."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">M</div>
                        <div class="author-info">
                            <h4>Mark Thompson</h4>
                            <p>Operations Director, Rail Transport</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        "The strategic training framework gave our team the tools they needed to become effective trainers. The results were immediate - better engagement, improved safety outcomes, and confident team leaders."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">J</div>
                        <div class="author-info">
                            <h4>Jennifer Adams</h4>
                            <p>Training Coordinator, Logistics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Client Logos Section -->
    <section class="client-logos">
        <div class="container">
            <h2 class="clients">OUR SATISFIED CLIENTS</h2>
            <div class="logos-grid">
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-26.png" alt="BHP" />
                </div>
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-27.png" alt="Anglo American" />
                </div>
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-31.png" alt="Sojitz" />
                </div>
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-32.png" alt="Queensland Rail" />
                </div>
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-33.png" alt="Qube" />
                </div>
                <div class="logo-item">
                    <img src="https://onsitetraining.com.au/wp-content/uploads/2025/06/image-34.png" alt="Aurizon" />
                </div>
            </div>
        </div>
    </section>

    <!-- Enrollment Form -->
    <section id="enrollment" class="enrollment">
        <div class="container">
            <div class="enrollment-content">
                <div class="enrollment-header">
                    <h2>Ready to Get Started?</h2>
                    <p>Submit your details and we'll contact you within 24 hours to discuss your training needs.</p>
                </div>
                
                <div class="form-card">
                   
                    
                    <!-- Zoho Forms Integration -->
                    <div id="zf_div_Nep00Ji96SuldJTaR_jSPZUOqvIPl_qo_BrJAxX11EU" style="margin-top: 2rem;"></div>
                    <script type="text/javascript">
                    (function() {
                        try{
                            var f = document.createElement("iframe");
                            f.src = 'https://forms.zohopublic.com.au/onsitetrainingaustralia1/form/GoogleAdsRequestaCall/formperma/Nep00Ji96SuldJTaR_jSPZUOqvIPl_qo_BrJAxX11EU?zf_rszfm=1';
                            f.style.border="none";
                            f.style.height="964px";
                            f.style.width="100%";
                            f.style.transition="all 0.5s ease";
                            f.setAttribute("aria-label", 'Google Ads Request a Call');

                            var d = document.getElementById("zf_div_Nep00Ji96SuldJTaR_jSPZUOqvIPl_qo_BrJAxX11EU");
                            d.appendChild(f);
                            
                            window.addEventListener('message', function (){
                                var evntData = event.data;
                                if( evntData && evntData.constructor == String ){
                                    var zf_ifrm_data = evntData.split("|");
                                    if ( zf_ifrm_data.length == 2 || zf_ifrm_data.length == 3 ) {
                                        var zf_perma = zf_ifrm_data[0];
                                        var zf_ifrm_ht_nw = ( parseInt(zf_ifrm_data[1], 10) + 15 ) + "px";
                                        var iframe = document.getElementById("zf_div_Nep00Ji96SuldJTaR_jSPZUOqvIPl_qo_BrJAxX11EU").getElementsByTagName("iframe")[0];
                                        if ( (iframe.src).indexOf('formperma') > 0 && (iframe.src).indexOf(zf_perma) > 0 ) {
                                            var prevIframeHeight = iframe.style.height;
                                            var zf_tout = false;
                                            if( zf_ifrm_data.length == 3 ) {
                                                iframe.scrollIntoView();
                                                zf_tout = true;
                                            }
                                            if ( prevIframeHeight != zf_ifrm_ht_nw ) {
                                                if( zf_tout ) {
                                                    setTimeout(function(){
                                                        iframe.style.height = zf_ifrm_ht_nw;
                                                    },500);
                                                } else {
                                                    iframe.style.height = zf_ifrm_ht_nw;
                                                }
                                            }
                                        }
                                    }
                                }
                            }, false);
                        }catch(e){}
                    })();
                    </script>
                </div>
            </div>
        </div>
    </section>


</body>