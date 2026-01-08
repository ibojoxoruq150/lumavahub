<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LumaVaHub - Wedding Planning Services | Creating Magical Moments</title>
    <meta name="description" content="LumaVaHub specializes in comprehensive wedding planning services, transforming your special day into an unforgettable celebration. Click here to continue exploring our unique approach to matrimonial event coordination and discover how we make dreams come true.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-xyz789 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .header-section-abc123 {
            background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container-def456 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-text-ghi789 {
            font-size: 2rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .navigation-menu-jkl012 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-mno345 {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
            cursor: pointer;
        }

        .nav-link-mno345:hover {
            color: #ffd700;
        }

        .hero-section-pqr678 {
            margin-top: 80px;
            padding: 4rem 2rem;
            text-align: center;
            background: url('https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg') center/cover;
            position: relative;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-overlay-stu901 {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
        }

        .hero-content-vwx234 {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 800px;
        }

        .hero-title-yza567 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-bcd890 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }

        .cta-button-efg123 {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-efg123:hover {
            transform: translateY(-2px);
        }

        .content-section-hij456 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .services-grid-klm789 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .service-card-nop012 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .service-card-nop012:hover {
            transform: translateY(-5px);
        }

        .service-icon-qrs345 {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .section-title-tuv678 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .about-section-wxy901 {
            background: white;
            padding: 4rem 2rem;
            margin: 2rem 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .history-timeline-zab234 {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            margin: 3rem 0;
        }

        .timeline-item-cde567 {
            display: flex;
            align-items: center;
            gap: 2rem;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 5px solid #667eea;
        }

        .timeline-year-fgh890 {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            min-width: 100px;
        }

        .reviews-container-ijk123 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .review-card-lmn456 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            position: relative;
        }

        .review-stars-opq789 {
            color: #ffd700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .reviewer-name-rst012 {
            font-weight: bold;
            margin-top: 1rem;
        }

        .contact-section-uvw345 {
            background: linear-gradient(45deg, #2c3e50, #34495e);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .contact-info-xyz678 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .contact-item-abc901 {
            padding: 1.5rem;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        .phone-link-def234 {
            color: #ffd700;
            text-decoration: none;
            font-size: 1.2rem;
        }

        .modal-overlay-ghi567 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-jkl890 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .close-button-mno123 {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .specialty-section-pqr456 {
            background: url('https://images.pexels.com/photos/265722/pexels-photo-265722.jpeg') center/cover;
            padding: 4rem 2rem;
            position: relative;
            color: white;
            text-align: center;
        }

        .specialty-overlay-stu789 {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.8);
        }

        .specialty-content-vwx012 {
            position: relative;
            z-index: 2;
        }

        .features-grid-yza345 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .feature-box-bcd678 {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .feature-image-efg901 {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .process-section-hij234 {
            background: #f8f9fa;
            padding: 4rem 2rem;
            margin: 2rem 0;
        }

        .process-steps-klm567 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .process-step-nop890 {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            position: relative;
        }

        .step-number-qrs123 {
            background: #667eea;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .navigation-menu-jkl012 {
                display: none;
            }
            
            .hero-title-yza567 {
                font-size: 2.5rem;
            }
            
            .nav-container-def456 {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body class="main-container-xyz789">
    <header class="header-section-abc123">
        <nav class="nav-container-def456">
            <a href="#home" class="logo-text-ghi789">LumaVaHub</a>
            <ul class="navigation-menu-jkl012">
                <li><a href="#home" class="nav-link-mno345">Home</a></li>
                <li><a href="#services" class="nav-link-mno345">Services</a></li>
                <li><a href="#about" class="nav-link-mno345">About</a></li>
                <li><a href="#history" class="nav-link-mno345">History</a></li>
                <li><a href="#reviews" class="nav-link-mno345">Reviews</a></li>
                <li><a href="#specialty" class="nav-link-mno345">Specialty</a></li>
                <li><a href="#process" class="nav-link-mno345">Process</a></li>
                <li><a href="#features" class="nav-link-mno345">Features</a></li>
                <li><a href="#contact" class="nav-link-mno345">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero-section-pqr678">
        <div class="hero-overlay-stu901"></div>
        <div class="hero-content-vwx234">
            <h1 class="hero-title-yza567">LumaVaHub Wedding Planning</h1>
            <p class="hero-subtitle-bcd890">Transforming matrimonial dreams into extraordinary celebrations through meticulous coordination and creative vision</p>
            <a href="#services" class="cta-button-efg123">Click Here to Continue</a>
        </div>
    </section>

    <section id="services" class="content-section-hij456">
        <h2 class="section-title-tuv678">Comprehensive Wedding Services</h2>
        <div class="services-grid-klm789">
            <div class="service-card-nop012">
                <img src="https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg" alt="Venue Selection" class="service-icon-qrs345">
                <h3>Venue Coordination</h3>
                <p>Discovering exceptional locations that perfectly complement your matrimonial vision. Our extensive network encompasses breathtaking venues across diverse landscapes, from intimate garden settings to grand ballrooms. Each location undergoes thorough evaluation to ensure seamless event execution.</p>
            </div>
            <div class="service-card-nop012">
                <img src="https://images.pexels.com/photos/265722/pexels-photo-265722.jpeg" alt="Floral Design" class="service-icon-qrs345">
                <h3>Floral Arrangements</h3>
                <p>Crafting botanical masterpieces that enhance your celebration's natural beauty. Our horticultural specialists collaborate with renowned florists to create stunning arrangements using seasonal blooms and exotic varieties. Every petal placement reflects your unique aesthetic preferences.</p>
            </div>
            <div class="service-card-nop012">
                <img src="https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg" alt="Photography" class="service-icon-qrs345">
                <h3>Photography Coordination</h3>
                <p>Preserving precious moments through artistic visual storytelling. We partner with accomplished photographers who specialize in capturing authentic emotions and candid interactions. Each image becomes a treasured keepsake of your extraordinary celebration.</p>
            </div>
        </div>
        <div style="text-align: center; margin: 2rem 0;">
            <a href="#about" class="cta-button-efg123">Click Here to Continue</a>
        </div>
    </section>

    <section id="about" class="about-section-wxy901">
        <div class="content-section-hij456">
            <h2 class="section-title-tuv678">About LumaVaHub</h2>
            <p style="font-size: 1.2rem; text-align: center; margin-bottom: 2rem;">
                LumaVaHub represents the pinnacle of matrimonial event coordination, combining innovative planning methodologies with traditional celebration values. Our dedicated team transforms ordinary moments into extraordinary memories through meticulous attention to detail and creative problem-solving approaches.
            </p>
            <p style="margin-bottom: 2rem;">
                Founded on principles of excellence and client satisfaction, we understand that each wedding represents a unique love story deserving personalized attention. Our comprehensive approach encompasses every aspect of celebration planning, from initial conceptualization through final execution. We believe in creating authentic experiences that reflect individual personalities and relationship dynamics.
            </p>
            <p>
                Our methodology integrates contemporary trends with timeless elegance, ensuring your celebration remains memorable for years to come. Through collaborative partnerships with trusted vendors and suppliers, we maintain consistently high standards while accommodating diverse budgetary requirements and stylistic preferences.
            </p>
        </div>
    </section>

    <section id="history" class="content-section-hij456">
        <h2 class="section-title-tuv678">Our Journey Through Time</h2>
        <div class="history-timeline-zab234">
            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2018</div>
                <div>
                    <h3>Foundation Establishment</h3>
                    <p>LumaVaHub emerged from a passionate vision to revolutionize matrimonial celebration planning. Our founder, Isabella Marchetti, recognized the need for comprehensive coordination services that prioritize client relationships over transactional interactions. The initial team consisted of three dedicated professionals with extensive hospitality backgrounds.</p>
                </div>
            </div>
            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2019</div>
                <div>
                    <h3>Regional Expansion</h3>
                    <p>Following successful inaugural year operations, we expanded services throughout the metropolitan region. Strategic partnerships with established venues and vendors enabled comprehensive service offerings. Our reputation for exceptional attention to detail attracted discerning clients seeking sophisticated celebration experiences.</p>
                </div>
            </div>
            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2021</div>
                <div>
                    <h3>Innovation Integration</h3>
                    <p>Adapting to evolving celebration trends, we incorporated cutting-edge technology solutions for enhanced client communication and vendor coordination. Virtual planning consultations became standard practice, allowing seamless collaboration regardless of geographical constraints. Our digital portfolio showcased completed projects with interactive elements.</p>
                </div>
            </div>
            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2023</div>
                <div>
                    <h3>Excellence Recognition</h3>
                    <p>Industry acknowledgment through prestigious awards validated our commitment to exceptional service delivery. The Regional Wedding Planners Association recognized LumaVaHub for outstanding client satisfaction and innovative coordination methodologies. Our team expanded to include specialized consultants for diverse celebration styles.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="content-section-hij456">
        <h2 class="section-title-tuv678">Client Testimonials</h2>
        <div class="reviews-container-ijk123">
            <div class="review-card-lmn456">
                <div class="review-stars-opq789">★★★★★</div>
                <p>"LumaVaHub transformed our matrimonial celebration into an absolutely magical experience. Isabella and her team demonstrated exceptional professionalism throughout the entire planning process. Every detail exceeded our expectations, from floral arrangements to venue coordination."</p>
                <div class="reviewer-name-rst012">- Sarah & Michael Thompson</div>
            </div>
            <div class="review-card-lmn456">
                <div class="review-stars-opq789">★★★★★</div>
                <p>"Working with LumaVaHub was the best decision we made for our celebration. Their innovative approach to traditional ceremonies created a unique atmosphere that perfectly reflected our personalities. The coordination was flawless from beginning to end."</p>
                <div class="reviewer-name-rst012">- Jennifer & David Rodriguez</div>
            </div>
            <div class="review-card-lmn456">
                <div class="review-stars-opq789">★★★★★</div>
                <p>"Exceptional service and attention to detail made our special day absolutely perfect. The LumaVaHub team handled every aspect with grace and professionalism. Our guests still comment on how beautifully orchestrated everything was."</p>
                <div class="reviewer-name-rst012">- Amanda & Christopher Lee</div>
            </div>
        </div>
    </section>

    <section id="specialty" class="specialty-section-pqr456">
        <div class="specialty-overlay-stu789"></div>
        <div class="specialty-content-vwx012">
            <h2 class="section-title-tuv678">Specialized Celebration Services</h2>
            <p style="font-size: 1.3rem; margin-bottom: 2rem;">
                Our expertise extends beyond traditional matrimonial celebrations to encompass diverse cultural ceremonies and contemporary celebration styles. Each event receives personalized attention ensuring authentic representation of individual traditions and preferences.
            </p>
            <div style="text-align: center;">
                <a href="#process" class="cta-button-efg123">Click Here to Continue</a>
            </div>
        </div>
    </section>

    <section id="features" class="content-section-hij456">
        <h2 class="section-title-tuv678">Distinctive Features</h2>
        <div class="features-grid-yza345">
            <div class="feature-box-bcd678">
                <img src="https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg" alt="Custom Planning" class="feature-image-efg901">
                <h3>Personalized Coordination</h3>
                <p>Tailored planning approaches that reflect individual celebration visions and accommodate specific requirements through collaborative consultation processes.</p>
            </div>
            <div class="feature-box-bcd678">
                <img src="https://images.pexels.com/photos/265722/pexels-photo-265722.jpeg" alt="Vendor Network" class="feature-image-efg901">
                <h3>Trusted Partnerships</h3>
                <p>Extensive network of verified vendors and suppliers ensuring consistent quality standards and competitive arrangements for comprehensive service delivery.</p>
            </div>
            <div class="feature-box-bcd678">
                <img src="https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg" alt="Day Coordination" class="feature-image-efg901">
                <h3>Seamless Execution</h3>
                <p>Comprehensive day-of coordination ensuring flawless event flow while allowing couples to focus entirely on celebrating their special moments.</p>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-hij234">
        <div class="content-section-hij456">
            <h2 class="section-title-tuv678">Our Planning Process</h2>
            <div class="process-steps-klm567">
                <div class="process-step-nop890">
                    <div class="step-number-qrs123">1</div>
                    <h3>Initial Consultation</h3>
                    <p>Comprehensive discussion of celebration vision, preferences, and requirements through detailed consultation sessions designed to understand unique needs and expectations.</p>
                </div>
                <div class="process-step-nop890">
                    <div class="step-number-qrs123">2</div>
                    <h3>Concept Development</h3>
                    <p>Creative conceptualization and detailed planning incorporating individual preferences with professional expertise to create cohesive celebration themes and experiences.</p>
                </div>
                <div class="process-step-nop890">
                    <div class="step-number-qrs123">3</div>
                    <h3>Vendor Coordination</h3>
                    <p>Strategic vendor selection and management ensuring seamless collaboration between all service providers while maintaining quality standards and timeline adherence.</p>
                </div>
                <div class="process-step-nop890">
                    <div class="step-number-qrs123">4</div>
                    <h3>Celebration Execution</h3>
                    <p>Flawless event coordination and management ensuring every detail unfolds according to plan while providing real-time problem resolution and guest assistance.</p>
                </div>
            </div>
            <div style="text-align: center; margin: 2rem 0;">
                <a href="#contact" class="cta-button-efg123">Click Here to Continue</a>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section-uvw345">
        <h2 class="section-title-tuv678">Connect With LumaVaHub</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">
            Ready to begin planning your extraordinary celebration? Our experienced team is prepared to transform your matrimonial vision into reality through comprehensive coordination and creative expertise.
        </p>
        <div class="contact-info-xyz678">
            <div class="contact-item-abc901">
                <h3>Phone</h3>
                <a href="tel:+15551234567" class="phone-link-def234">+1 (555) 123-4567</a>
            </div>
            <div class="contact-item-abc901">
                <h3>Email</h3>
                <p>info@lumavahub.com</p>
            </div>
            <div class="contact-item-abc901">
                <h3>Address</h3>
                <p>2847 Celebration Boulevard<br>Metropolitan Plaza, Suite 402<br>New York, NY 10018</p>
            </div>
            <div class="contact-item-abc901">
                <h3>Business Hours</h3>
                <p>Monday - Friday: 9:00 AM - 7:00 PM<br>Saturday: 10:00 AM - 6:00 PM<br>Sunday: By Appointment</p>
            </div>
        </div>
        <div style="margin-top: 2rem;">
            <button onclick="showPrivacyPolicy()" class="cta-button-efg123" style="margin-right: 1rem;">Privacy Policy</button>
            <button onclick="showTermsOfService()" class="cta-button-efg123">Terms of Service</button>
        </div>
    </section>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-ghi567">
        <div class="modal-content-jkl890">
            <span class="close-button-mno123" onclick="closeModal('privacy-modal')">&times;</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information Collection</h3>
            <p>LumaVaHub collects personal information necessary for wedding planning services including names, contact details, celebration preferences, and vendor requirements. This information enables comprehensive service delivery and effective communication throughout the planning process.</p>
            
            <h3>Information Usage</h3>
            <p>Collected information is utilized exclusively for wedding planning coordination, vendor communication, and service delivery enhancement. We maintain strict confidentiality regarding client celebrations and personal details shared during consultation processes.</p>
            
            <h3>Information Protection</h3>
            <p>Advanced security measures protect client information from unauthorized access or disclosure. Our systems employ encryption protocols and secure storage methods ensuring data integrity and confidentiality maintenance.</p>
            
            <h3>Third Party Sharing</h3>
            <p>Client information is shared only with authorized vendors and service providers directly involved in celebration planning. All partners maintain equivalent privacy standards and confidentiality agreements.</p>
            
            <h3>Contact Information</h3>
            <p>Questions regarding privacy practices should be directed to info@lumavahub.com or +1 (555) 123-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-ghi567">
        <div class="modal-content-jkl890">
            <span class="close-button-mno123" onclick="closeModal('terms-modal')">&times;</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Service Agreement</h3>
            <p>LumaVaHub provides comprehensive wedding planning services subject to these terms and conditions. Client engagement constitutes acceptance of all specified terms and service parameters outlined in individual contracts.</p>
            
            <h3>Payment Terms</h3>
            <p>Service fees are determined through individual consultation and contract negotiation. Payment schedules vary based on service scope and celebration timeline requirements. All financial arrangements are documented in written agreements.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Cancellation terms vary depending on service type and timeline proximity to celebration dates. Detailed cancellation policies are specified in individual service contracts and consultation agreements.</p>
            
            <h3>Liability Limitations</h3>
            <p>LumaVaHub maintains comprehensive insurance coverage for coordination services. Liability limitations are specified in individual contracts based on service scope and celebration requirements.</p>
            
            <h3>Dispute Resolution</h3>
            <p>Service disputes are resolved through professional mediation processes. All agreements are governed by applicable state and local regulations regarding wedding planning services.</p>
            
            <h3>Contact Information</h3>
            <p>Service inquiries should be directed to info@lumavahub.com or +1 (555) 123-4567.</p>
        </div>
    </div>

    <script>
        function showPrivacyPolicy() {
            document.getElementById('privacy-modal').style.display = 'block';
        }

        function showTermsOfService() {
            document.getElementById('terms-modal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const privacyModal = document.getElementById('privacy-modal');
            const termsModal = document.getElementById('terms-modal');
            if (event.target === privacyModal) {
                privacyModal.style.display = 'none';
            }
            if (event.target === termsModal) {
                termsModal.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('.nav-link-mno345').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Smooth scrolling for CTA buttons
        document.querySelectorAll('.cta-button-efg123').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.getAttribute('href') && this.getAttribute('href').startsWith('#')) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetSection = document.getElementById(targetId);
                    if (targetSection) {
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>
