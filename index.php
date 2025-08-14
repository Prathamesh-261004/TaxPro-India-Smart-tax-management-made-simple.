<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Tax System | Simplified Taxation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    <style>
        :root{--primary:#002147;--secondary:#ff9800;--light:#f8f9fa;--dark:#212529;--success:#28a745}
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
        body{background:linear-gradient(135deg,#f5f7fa 0%,#e4e8eb 100%);color:var(--dark);overflow-x:hidden}
        header{background:linear-gradient(135deg,var(--primary)0%,#003366 100%);color:#fff;padding:2rem 0;text-align:center;position:relative;overflow:hidden;box-shadow:0 4px 20px rgba(0,33,71,0.3)}
        header::before{content:'';position:absolute;top:0;left:0;width:100%;height:100%;background:url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover;opacity:0.15;z-index:0}
        .header-content{position:relative;z-index:1;max-width:1200px;margin:0 auto;padding:0 20px}
        h1{font-size:3rem;margin-bottom:1rem}
        .tagline{font-size:1.5rem;margin-bottom:2rem;opacity:0.9}
        nav{background-color:rgba(255,255,255,0.9);box-shadow:0 2px 15px rgba(0,0,0,0.1);position:sticky;top:0;z-index:100}
        .nav-container{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;padding:1rem 2rem}
        .logo{font-weight:700;color:var(--primary);font-size:1.5rem}
        .nav-links{display:flex;gap:2rem}
        .nav-links a{color:var(--dark);text-decoration:none;font-weight:500;transition:all 0.3s;position:relative}
        .nav-links a:hover{color:var(--secondary)}
        .nav-links a::after{content:'';position:absolute;bottom:-5px;left:0;width:0;height:2px;background-color:var(--secondary);transition:width 0.3s}
        .nav-links a:hover::after{width:100%}
        .hero{background:linear-gradient(rgba(0,33,71,0.8),rgba(0,33,71,0.9)),url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');background-size:cover;background-position:center;color:#fff;padding:5rem 2rem;text-align:center;position:relative}
        .hero-content{max-width:800px;margin:0 auto}
        .hero h2{font-size:2.5rem;margin-bottom:1.5rem}
        .hero p{font-size:1.2rem;margin-bottom:2rem;line-height:1.6}
        .features{padding:5rem 2rem;max-width:1200px;margin:0 auto}
        .section-title{text-align:center;margin-bottom:3rem;position:relative}
        .section-title h2{font-size:2.5rem;color:var(--primary);display:inline-block}
        .section-title h2::after{content:'';position:absolute;bottom:-10px;left:50%;transform:translateX(-50%);width:80px;height:4px;background-color:var(--secondary);border-radius:2px}
        .features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem}
        .feature-card{background:#fff;border-radius:12px;padding:2rem;box-shadow:0 10px 30px rgba(0,0,0,0.1);transition:all 0.3s;text-align:center;position:relative;overflow:hidden;z-index:1}
        .feature-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:5px;background:var(--secondary);transition:all 0.3s;z-index:-1}
        .feature-card:hover{transform:translateY(-10px);box-shadow:0 15px 35px rgba(0,0,0,0.15)}
        .feature-card:hover::before{height:100%}
        .feature-icon{font-size:3rem;color:var(--primary);margin-bottom:1.5rem;transition:all 0.3s}
        .feature-card:hover .feature-icon{color:#fff}
        .feature-card h3{font-size:1.5rem;margin-bottom:1rem;transition:all 0.3s}
        .feature-card:hover h3{color:#fff}
        .feature-card p{color:#666;line-height:1.6;transition:all 0.3s}
        .feature-card:hover p{color:rgba(255,255,255,0.9)}
        .tax-info{background-color:var(--light);padding:5rem 2rem}
        .info-container{max-width:1200px;margin:0 auto}
        .info-tabs{display:flex;justify-content:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem}
        .tab-btn{padding:0.8rem 1.5rem;background:#fff;border:none;border-radius:30px;font-weight:600;cursor:pointer;transition:all 0.3s;box-shadow:0 3px 10px rgba(0,0,0,0.1)}
        .tab-btn.active{background:var(--secondary);color:#fff}
        .tab-content{display:none;animation:fadeIn 0.5s ease}
        .tab-content.active{display:block}
        .tax-card{background:#fff;border-radius:12px;padding:2rem;margin-bottom:2rem;box-shadow:0 5px 20px rgba(0,0,0,0.1);display:flex;flex-direction:column;align-items:center;text-align:center}
        .tax-card img{width:100%;max-width:400px;border-radius:8px;margin-bottom:1.5rem;box-shadow:0 5px 15px rgba(0,0,0,0.1)}
        .tax-card h3{font-size:1.8rem;color:var(--primary);margin-bottom:1rem}
        .tax-card p{color:#555;line-height:1.8;margin-bottom:1.5rem;max-width:800px}
        .testimonials{padding:5rem 2rem;background:linear-gradient(135deg,var(--primary)0%,#003366 100%);color:#fff}
        .testimonials-container{max-width:1200px;margin:0 auto}
        .testimonial-card{background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border-radius:12px;padding:2rem;box-shadow:0 5px 15px rgba(0,0,0,0.2);transition:all 0.3s}
        .testimonial-card:hover{transform:scale(1.03)}
        .testimonial-text{font-style:italic;margin-bottom:1.5rem;line-height:1.6}
        .testimonial-author{display:flex;align-items:center}
        .author-avatar{width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:1rem}
        .author-info h4{margin-bottom:0.2rem}
        .author-info p{opacity:0.8;font-size:0.9rem}
        .cta{padding:5rem 2rem;text-align:center;background:linear-gradient(135deg,#ff9800 0%,#ff6f00 100%);color:#fff}
        .cta-container{max-width:800px;margin:0 auto}
        .cta h2{font-size:2.5rem;margin-bottom:1.5rem}
        .cta p{font-size:1.2rem;margin-bottom:2rem;line-height:1.6}
        .btn{display:inline-block;padding:1rem 2.5rem;background:#fff;color:var(--secondary);font-weight:600;border-radius:30px;text-decoration:none;box-shadow:0 5px 15px rgba(0,0,0,0.2);transition:all 0.3s;font-size:1.1rem}
        .btn:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,0,0,0.3);background:var(--primary);color:#fff}
        footer{background:var(--dark);color:#fff;padding:3rem 2rem 1.5rem}
        .footer-container{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:2rem}
        .footer-logo{font-size:1.8rem;font-weight:700;margin-bottom:1rem;color:#fff}
        .footer-about p{opacity:0.8;line-height:1.6;margin-bottom:1.5rem}
        .social-links{display:flex;gap:1rem}
        .social-links a{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;background:rgba(255,255,255,0.1);border-radius:50%;color:#fff;transition:all 0.3s}
        .social-links a:hover{background:var(--secondary);transform:translateY(-3px)}
        .footer-links h3{font-size:1.3rem;margin-bottom:1.5rem;position:relative;display:inline-block}
        .footer-links h3::after{content:'';position:absolute;bottom:-8px;left:0;width:40px;height:3px;background:var(--secondary)}
        .footer-links ul{list-style:none}
        .footer-links li{margin-bottom:0.8rem}
        .footer-links a{color:rgba(255,255,255,0.8);text-decoration:none;transition:all 0.3s}
        .footer-links a:hover{color:var(--secondary)}
        .footer-contact p{display:flex;align-items:center;margin-bottom:1rem;opacity:0.8}
        .footer-contact i{margin-right:0.8rem;color:var(--secondary)}
        .copyright{text-align:center;padding-top:2rem;margin-top:2rem;border-top:1px solid rgba(255,255,255,0.1);opacity:0.7;font-size:0.9rem}
        @media (max-width:768px){.nav-container{flex-direction:column;padding:1rem}.nav-links{margin-top:1rem;gap:1rem}h1{font-size:2.2rem}.tagline{font-size:1.2rem}.hero h2{font-size:2rem}.section-title h2{font-size:2rem}.cta h2{font-size:2rem}}
        
        /* Animation Enhancements */
        .pulse-animate{animation:pulse 2s infinite}
        @keyframes pulse{0%{transform:scale(1)}50%{transform:scale(1.05)}100%{transform:scale(1)}}
        .float-animate{animation:float 6s ease-in-out infinite}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-20px)}}
        .shake-animate:hover{animation:shake 0.5s}
        @keyframes shake{0%,100%{transform:translateX(0)}10%,30%,50%,70%,90%{transform:translateX(-5px)}20%,40%,60%,80%{transform:translateX(5px)}}
        .rotate-animate{animation:rotate 10s linear infinite}
        @keyframes rotate{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
        .bounce-animate{animation:bounce 2s infinite}
        @keyframes bounce{0%,20%,50%,80%,100%{transform:translateY(0)}40%{transform:translateY(-20px)}60%{transform:translateY(-10px)}}
        .flip-animate{animation:flip 2s}
        @keyframes flip{0%{transform:rotateY(0)}50%{transform:rotateY(180deg)}100%{transform:rotateY(0)}}
        .zoom-in-animate{animation:zoomIn 1s}
        @keyframes zoomIn{from{transform:scale(0)}to{transform:scale(1)}}
        .slide-in-left{animation:slideInLeft 1s}
        @keyframes slideInLeft{from{transform:translateX(-100px);opacity:0}to{transform:translateX(0);opacity:1}}
        .slide-in-right{animation:slideInRight 1s}
        @keyframes slideInRight{from{transform:translateX(100px);opacity:0}to{transform:translateX(0);opacity:1}}
        .fade-in{animation:fadeIn 1.5s}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        .wave-animate{animation:wave 2s infinite}
        @keyframes wave{0%{transform:rotate(0deg)}10%{transform:rotate(-5deg)}20%{transform:rotate(10deg)}30%{transform:rotate(-5deg)}40%{transform:rotate(10deg)}50%{transform:rotate(0deg)}100%{transform:rotate(0deg)}}
        .glow-animate{animation:glow 2s ease-in-out infinite alternate}
        @keyframes glow{from{box-shadow:0 0 5px #fff,0 0 10px #fff,0 0 15px var(--secondary),0 0 20px var(--secondary)}to{box-shadow:0 0 10px #fff,0 0 20px #fff,0 0 30px var(--secondary),0 0 40px var(--secondary)}}
        .swiper-slide{display:flex;justify-content:center;align-items:center;padding:20px}
        .swiper-pagination-bullet{background:#fff !important;opacity:0.7 !important}
        .swiper-pagination-bullet-active{background:var(--secondary) !important;opacity:1 !important}
        .swiper-button-next,.swiper-button-prev{color:var(--secondary) !important}
    </style>
</head>
<body>
    <!-- Header -->
    <header class="animate__animated animate__fadeIn">
        <div class="header-content">
            <h1 class="animate__animated animate__fadeInDown">Indian Tax System</h1>
            <p class="tagline animate__animated animate__fadeInUp animate__delay-1s">Simplifying Taxation for Individuals and Businesses</p>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="logo shake-animate">TaxEasy</div>
            <div class="nav-links">
                <a href="#features" class="animate__animated animate__fadeIn animate__delay-1s">Features</a>
                <a href="#tax-info" class="animate__animated animate__fadeIn animate__delay-1s">Tax Info</a>
                <a href="#testimonials" class="animate__animated animate__fadeIn animate__delay-1s">Testimonials</a>
                <a href="#contact" class="animate__animated animate__fadeIn animate__delay-1s">Contact</a>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content animate__animated animate__zoomIn">
            <h2>Your Complete Tax Solution</h2>
            <p>Streamline your tax management with our comprehensive platform designed for individuals, businesses, and tax professionals. From calculations to filing, we've got you covered.</p>
            <a href="register.php" class="btn pulse-animate">Get Started Now</a>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-title">
            <h2 class="animate__animated animate__fadeIn">Our Powerful Features</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card slide-in-left">
                <div class="feature-icon">
                    <i class="fas fa-users float-animate"></i>
                </div>
                <h3>Client Management</h3>
                <p>Efficiently organize and track all your client details in one secure platform with advanced search and filtering capabilities.</p>
            </div>
            
            <div class="feature-card slide-in-right">
                <div class="feature-icon">
                    <i class="fas fa-calculator float-animate"></i>
                </div>
                <h3>Smart Tax Calculator</h3>
                <p>Accurate tax calculations for all categories with real-time updates on tax laws and automatic deduction suggestions.</p>
            </div>
            
            <div class="feature-card slide-in-left">
                <div class="feature-icon">
                    <i class="fas fa-file-invoice float-animate"></i>
                </div>
                <h3>ITR Filing</h3>
                <p>Quick and secure income tax return filing with step-by-step guidance and automatic form selection based on your profile.</p>
            </div>
            
            <div class="feature-card slide-in-right">
                <div class="feature-icon">
                    <i class="fas fa-landmark float-animate"></i>
                </div>
                <h3>GST Compliance</h3>
                <p>Comprehensive GST solutions including return filing, invoice generation, and reconciliation with automated error detection.</p>
            </div>
            
            <div class="feature-card slide-in-left">
                <div class="feature-icon">
                    <i class="fas fa-chart-line float-animate"></i>
                </div>
                <h3>TDS Management</h3>
                <p>Complete TDS solution with automated calculations, form generation, and timely compliance alerts to avoid penalties.</p>
            </div>
            
            <div class="feature-card slide-in-right">
                <div class="feature-icon">
                    <i class="fas fa-bell float-animate"></i>
                </div>
                <h3>Deadline Alerts</h3>
                <p>Never miss important tax deadlines with our smart notification system that reminds you well in advance of due dates.</p>
            </div>
        </div>
    </section>
    
    <!-- Tax Information Section -->
    <section class="tax-info" id="tax-info">
        <div class="info-container">
            <div class="section-title">
                <h2 class="animate__animated animate__fadeIn">Tax Information</h2>
            </div>
            
            <div class="info-tabs">
                <button class="tab-btn active shake-animate" data-tab="income-tax">Income Tax</button>
                <button class="tab-btn shake-animate" data-tab="gst">GST</button>
                <button class="tab-btn shake-animate" data-tab="tds">TDS</button>
                <button class="tab-btn shake-animate" data-tab="investment">Investments</button>
            </div>
            
            <div class="tab-content active" id="income-tax">
                <div class="tax-card zoom-in-animate">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Income Tax">
                    <h3>Income Tax in India</h3>
                    <p>The Indian Income Tax system is progressive with different slabs for individuals, HUFs, and companies. For FY 2023-24, individuals below 60 years enjoy a basic exemption limit of ₹2.5 lakh. The tax rates range from 5% to 30% with a 4% health and education cess. Special rates apply for capital gains and lottery winnings. Our system helps you navigate these complexities with ease, ensuring you claim all eligible deductions under sections like 80C, 80D, and more.</p>
                    <a href="#" class="btn bounce-animate">Learn More</a>
                </div>
            </div>
            
            <div class="tab-content" id="gst">
                <div class="tax-card zoom-in-animate">
                    <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="GST">
                    <h3>Goods and Services Tax</h3>
                    <p>GST revolutionized India's indirect tax system by subsuming multiple taxes into one. With four slabs (5%, 12%, 18%, and 28%), it applies to most goods and services. Our platform simplifies GST compliance with features like automated return filing, invoice matching, and reconciliation. We keep you updated with the latest rate changes and compliance requirements, helping businesses of all sizes stay GST-compliant effortlessly.</p>
                    <a href="#" class="btn bounce-animate">Learn More</a>
                </div>
            </div>
            
            <div class="tab-content" id="tds">
                <div class="tax-card zoom-in-animate">
                    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="TDS">
                    <h3>Tax Deducted at Source</h3>
                    <p>TDS is a means of collecting income tax in India under the Indian Income Tax Act, 1961. Applicable on various payments like salary, interest, rent, etc., TDS rates vary from 1% to 30%. Our system automates TDS calculations, generates Form 16/16A, and ensures timely deposits and filings. We help you comply with all TDS provisions while maximizing your cash flow through accurate tax planning.</p>
                    <a href="#" class="btn bounce-animate">Learn More</a>
                </div>
            </div>
            
            <div class="tab-content" id="investment">
                <div class="tax-card zoom-in-animate">
                    <img src="https://images.unsplash.com/photo-1468259215672-a0ddf3081a36?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Tax Saving Investments">
                    <h3>Tax Saving Investments</h3>
                    <p>India offers numerous tax-saving investment options under sections like 80C (up to ₹1.5 lakh), 80D (health insurance), and more. Popular instruments include PPF, ELSS, NPS, tax-saving FDs, and life insurance. Our platform provides personalized recommendations based on your financial goals and risk appetite, helping you optimize your tax savings while building wealth for the future.</p>
                    <a href="#" class="btn bounce-animate">Learn More</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h2 class="glow-animate">What Our Users Say</h2>
            </div>
            
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"As a small business owner, TaxEasy has simplified my GST compliance tremendously. The automatic reconciliation feature saves me hours of work each month!"</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Rajesh Kumar" class="author-avatar">
                                <div class="author-info">
                                    <h4>Rajesh Kumar</h4>
                                    <p>Small Business Owner</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"I've been using TaxEasy for 3 years now. The tax calculator is incredibly accurate and the filing process is so smooth. Highly recommended!"</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Priya Sharma" class="author-avatar">
                                <div class="author-info">
                                    <h4>Priya Sharma</h4>
                                    <p>IT Professional</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"Managing 50+ client accounts was chaotic before TaxEasy. Now everything is organized and I can focus on providing better advice to my clients."</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Amit Patel" class="author-avatar">
                                <div class="author-info">
                                    <h4>Amit Patel</h4>
                                    <p>Chartered Accountant</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"The investment recommendations helped me save ₹28,000 in taxes last year while building a diversified portfolio. Fantastic service!"</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Neha Gupta" class="author-avatar">
                                <div class="author-info">
                                    <h4>Neha Gupta</h4>
                                    <p>Marketing Executive</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container animate__animated animate__zoomIn">
            <h2>Ready to Simplify Your Taxes?</h2>
            <p>Join thousands of satisfied users who have transformed their tax management experience with our comprehensive platform.</p>
            <a href="register.php" class="btn pulse-animate">Start Your Free Trial</a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer id="contact">
        <div class="footer-container">
            <div class="footer-about">
                <div class="footer-logo shake-animate">TaxEasy</div>
                <p>We're committed to making taxation simple, transparent, and hassle-free for everyone in India. Our mission is to empower taxpayers with the right tools and knowledge.</p>
                <div class="social-links">
                    <a href="#" class="rotate-animate"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="rotate-animate"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="rotate-animate"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="rotate-animate"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#features" class="wave-animate">Features</a></li>
                    <li><a href="#tax-info" class="wave-animate">Tax Information</a></li>
                    <li><a href="#" class="wave-animate">Pricing</a></li>
                    <li><a href="#" class="wave-animate">Blog</a></li>
                    <li><a href="#" class="wave-animate">FAQs</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h3>Resources</h3>
                <ul>
                    <li><a href="#" class="wave-animate">Tax Calculator</a></li>
                    <li><a href="#" class="wave-animate">Tax Calendar</a></li>
                    <li><a href="#" class="wave-animate">Forms Download</a></li>
                    <li><a href="#" class="wave-animate">Tax Slabs</a></li>
                    <li><a href="#" class="wave-animate">Deduction Guide</a></li>
                </ul>
            </div>
            
            <div class="footer-contact">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt bounce-animate"></i> 123 Tax Plaza, Financial District, Mumbai 400001</p>
                <p><i class="fas fa-phone bounce-animate"></i> +91 98765 43210</p>
                <p><i class="fas fa-envelope bounce-animate"></i> support@taxeasy.in</p>
                <p><i class="fas fa-clock bounce-animate"></i> Mon-Sat: 9:00 AM - 7:00 PM</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; <span id="year"></span> TaxEasy. All Rights Reserved. | <a href="#" class="wave-animate">Privacy Policy</a> | <a href="#" class="wave-animate">Terms of Service</a></p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
        
        // Tab functionality
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabBtns.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button
                btn.classList.add('active');
                
                // Show corresponding content
                const tabId = btn.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Initialize Swiper
        const swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                }
            }
        });
        
        // Animation on scroll
        const animateElements = document.querySelectorAll('.feature-card, .tax-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1
        });
        
        animateElements.forEach(element => {
            observer.observe(element);
        });
        
        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Add wave animation to footer links on hover
        document.querySelectorAll('.footer-links a').forEach(link => {
            link.addEventListener('mouseenter', () => {
                link.classList.add('wave-animate');
            });
            link.addEventListener('animationend', () => {
                link.classList.remove('wave-animate');
            });
        });
    </script>
</body>
</html>