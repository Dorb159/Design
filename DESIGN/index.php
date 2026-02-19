<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>St. Cecilia's College-Cebu, Inc.</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./CSS/index.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo">
                <div class="logo-img">SCC</div>
                <span>St. Cecilia's College</span>
            </div>
            <button class="menu-toggle">☰</button>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li class="dropdown">
                    <a href="#education">Basic Education ▾</a>
                    <div class="dropdown-content">
                        <a href="#sped">SPED</a>
                        <a href="#preschool">Pre School</a>
                        <a href="#grade">Grade School</a>
                        <a href="#junior">Junior High School</a>
                        <a href="#senior">Senior High School</a>
                    </div>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="#courses">Courses ▾</a>
                    <div class="dropdown-content">
                        <a href="#bsit">BSIT | ACT</a>
                        <a href="#beed">BSED | BEED</a>
                        <a href="#bshtm">BSHM | BSTM</a>
                        <a href="#bsba">BSBA</a>
                        <a href="#bscrim">BSCRIM</a>
                    </div>
                </li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="./HTML/login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <!-- Banner Section -->
    <section class="banner" id="home">
        <div class="slideshow">
            <div class="slide active">
                <div class="slide-img"></div>
            </div>
            <div class="slide">
                <div class="slide-img" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);"></div>
            </div>
            <div class="slide">
                <div class="slide-img" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);"></div>
            </div>
            <div class="slide">
                <div class="slide-img" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);"></div>
            </div>
            <div class="slide">
                <div class="slide-img" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);"></div>
            </div>
        </div>
        <div class="banner-overlay">
            <div class="banner-content">
                <h1>"Challenges Minds...<br>Moves Hearts...<br>Changes Lives"</h1>
                <p>At <strong>St. Cecilia's College-Cebu, Inc.</strong>, we empower our students to reach their full potential through transformative education and community support. Join us on this journey of growth and discovery.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🎓</div>
                <h4>Preschool</h4>
                <p>Nurturing young minds through play-based learning and exploration.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">♿</div>
                <h4>SPED</h4>
                <p>Empowering students with special needs through personalized and inclusive education.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📚</div>
                <h4>Grade School</h4>
                <p>Building strong foundations in a nurturing and engaging environment.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🎯</div>
                <h4>Junior High</h4>
                <p>Cultivating critical thinking and leadership skills for tomorrow's innovators.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🏆</div>
                <h4>Senior High</h4>
                <p>Preparing students for higher education and future careers with comprehensive and specialized programs.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🎓</div>
                <h4>College</h4>
                <p>Fostering academic excellence and professional growth through rigorous and dynamic higher education.</p>
            </div>
        </div>
    </section>

    <!-- College Courses Section -->
    <section class="courses" id="courses">
        <div class="section-heading">
            <h2>COLLEGE COURSES</h2>
        </div>
        <div class="courses-grid">
            <div class="course-card">
                <div class="course-image">
                    <div class="course-badge">EDUC</div>
                </div>
                <div class="course-content">
                    <h4>College of Education</h4>
                    <p>Bachelor of Secondary and General Education</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="course-badge">BSIT</div>
                </div>
                <div class="course-content">
                    <h4>College of Information Technology</h4>
                    <p>Bachelor of Science in Information Technology</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="course-badge">CRIM</div>
                </div>
                <div class="course-content">
                    <h4>College of Criminology</h4>
                    <p>Bachelor of Science in Criminology</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="course-badge">BSHM</div>
                </div>
                <div class="course-content">
                    <h4>College of Hospitality Management</h4>
                    <p>Bachelor of Science in Hospitality Management</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-image" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <div class="course-badge">BSBA</div>
                </div>
                <div class="course-content">
                    <h4>College of Business Administration</h4>
                    <p>Bachelor of Science in Business Administration</p>
                </div>
            </div>
            <div class="course-card">
                <div class="course-image" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="course-badge">BSTM</div>
                </div>
                <div class="course-content">
                    <h4>College of Tourism Management</h4>
                    <p>Bachelor of Science in Tourism Management</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Scholarships & TESDA Section -->
    <section class="scholarships">
        <div class="scholarships-container">
            <div class="tesda-section">
                <div class="tesda-logo">TESDA</div>
                <h3>TESDA-ACCREDITED</h3>
                <p>Our programs are officially recognized by the Technical Education and Skills Development Authority (TESDA), ensuring that our training meets the highest national standards. TESDA accreditation guarantees that our courses provide valuable, industry-relevant skills to enhance your career prospects and professional growth.</p>
                <a href="#" class="btn">Learn More...</a>
            </div>
            <div>
                <div class="accordion">
                    <h4>SCHOLARSHIPS OFFER</h4>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <span>COLLEGE</span>
                            <span>▼</span>
                        </div>
                        <div class="accordion-content">
                            <ul>
                                <li>UniFast/TES</li>
                                <li>TDP-TES</li>
                                <li>Academic Scholar</li>
                                <li>Non-academic Scholar</li>
                                <li>Cultural Scholar</li>
                            </ul>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <span>SENIOR HIGH SCHOOL</span>
                            <span>▼</span>
                        </div>
                        <div class="accordion-content">
                            <p style="padding: 1rem;">FREE Senior High School thru DepED Voucher</p>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <span>JUNIOR HIGH</span>
                            <span>▼</span>
                        </div>
                        <div class="accordion-content">
                            <ul>
                                <li>Academic Scholar for incoming Grade 7</li>
                                <li>ESC-for incoming Grade 7</li>
                            </ul>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <span>ELEMENTARY</span>
                            <span>▼</span>
                        </div>
                        <div class="accordion-content">
                            <p style="padding: 1rem;">Academic Scholar for incoming Grade 1 (new student)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facts & About Section -->
    <section class="facts" id="about">
        <h2>A Few Facts About Our School</h2>
        <div class="facts-grid">
            <div class="fact-item">
                <div class="fact-number">100%</div>
                <div class="fact-title">NC II Holder Passing Rate</div>
            </div>
            <div class="fact-item">
                <div class="fact-number">7000</div>
                <div class="fact-title">Students</div>
            </div>
            <div class="fact-item">
                <div class="fact-number">88%</div>
                <div class="fact-title">LPT Passing Rate</div>
            </div>
            <div class="fact-item">
                <div class="fact-number">32</div>
                <div class="fact-title">Awards</div>
            </div>
        </div>

        <div class="about-accordion">
            <h4>ABOUT US</h4>
            <div class="about-item">
                <div class="about-header" onclick="toggleAbout(this)">
                    <span>VISION STATEMENT</span>
                    <span>▼</span>
                </div>
                <div class="about-content">
                    <p>SCC is a non-stock, non-profit educational institution that envisions itself to be a Center of excellence in Academics, Technology, and the Arts. It aspires to produce professionals and leaders who are globally competitive, imbued with Christian values, integrity, patriotism and stewardship, through quality human education.</p>
                </div>
            </div>
            <div class="about-item">
                <div class="about-header" onclick="toggleAbout(this)">
                    <span>MISSION STATEMENT</span>
                    <span>▼</span>
                </div>
                <div class="about-content">
                    <p><strong>In pursuing the mission, St. Cecilia's College commits itself to:</strong></p>
                    <ol>
                        <li>Cultivate and inculcate Christian values to its pupils/students to become men and women of faith and integrity;</li>
                        <li>Provide the students with knowledge and skills in academic, technology and the arts through the use of modern teaching methods and techniques;</li>
                        <li>Foster the development of love for country and service to fellowmen;</li>
                        <li>Upgrade the teachers' skills and competencies in classroom instruction and management through Faculty Development Program;</li>
                        <li>Develop the critical thinking skills of students;</li>
                        <li>Provide opportunities to students;</li>
                        <li>Inculcate in the students the love, care and preservation of Mother nature.</li>
                    </ol>
                </div>
            </div>
            <div class="about-item">
                <div class="about-header" onclick="toggleAbout(this)">
                    <span>CECILIAN CORE VALUES</span>
                    <span>▼</span>
                </div>
                <div class="about-content">
                    <ol>
                        <li><strong>Christ-centeredness:</strong> Cecilians put Christ as the center of their thoughts and actions by doing things for the common good.</li>
                        <li><strong>Excellence:</strong> Cecilians have strong desire to excel in imparting knowledge and skills with enthusiasm and goodwill.</li>
                        <li><strong>Commitment:</strong> Cecilians are able to give their best and do what is beyond one's task.</li>
                        <li><strong>Integrity:</strong> Cecilians act in an honest and trustworthy manner based on personal accountability and a moral conviction to do the right thing.</li>
                        <li><strong>Love of Country:</strong> Cecilians prioritize the national interest, show love and respect for the Filipino culture and tradition.</li>
                        <li><strong>Innovativeness:</strong> Cecilians are open-minded, effective, functional, dynamic, and resourceful in creating and learning new things.</li>
                        <li><strong>Arts Lover:</strong> Cecilians have a heart for arts in creating, building, appreciating and understanding everything created by God and made by man.</li>
                        <li><strong>Nurturance:</strong> Cecilians show care and concern for God's creation.</li>
                    </ol>
                </div>
            </div>
            <div class="about-item">
                <div class="about-header" onclick="toggleAbout(this)">
                    <span>OUR STORY</span>
                    <span>▼</span>
                </div>
                <div class="about-content">
                    <p><a href="#" style="color: #8b1538; font-weight: bold;">Discover Our Story Here!</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="section-heading">
                <h2>Let's Get in Touch</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-logo">SCC</div>
                    <h3>SCC-CI</h3>
                    <p>
                        <strong>Poblacion Ward II, Minglanilla</strong><br>
                        <strong>Cebu Philippines, 6046</strong>
                    </p>
                </div>
                <div class="contact-card">
                    <h3>Contact Us</h3>
                    <p>
                        <strong>Registrar's Office:</strong> 326-3677<br>
                        <strong>Accounting's Office:</strong> 490-0767<br>
                        <strong>Marketing/Scholarship Office:</strong><br>
                        (032) 512-8068 / 0919-0727108<br>
                        <strong>Preschool Office:</strong> 0991-0727078<br>
                        <strong>Grade/JH School:</strong><br>
                        (032) 326-3539 / 0919-0727088
                    </p>
                </div>
                <div class="contact-card">
                    <h3>More Contacts</h3>
                    <p>
                        <strong>Principal's Office:</strong> (032) 326-3878<br>
                        <strong>Dean's Office:</strong> (032) 326-3588<br>
                        <strong>Director's Office:</strong> (032) 268-4746<br>
                        <strong>Email:</strong> info@stcecilia.edu.ph<br>
                        <strong>Facebook:</strong> St. Cecilia's College-Cebu, Inc.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2023 St. Cecilia's College-Cebu, Inc.<br>
        Design: <a href="#">SCC-BSIT</a></p>
    </footer>

    <script>
        // Slideshow functionality
        let slideIndex = 0;
        function showSlides() {
            const slides = document.querySelectorAll('.slide');
            slides.forEach(slide => slide.classList.remove('active'));
            slideIndex++;
            if (slideIndex > slides.length) slideIndex = 1;
            slides[slideIndex - 1].classList.add('active');
            setTimeout(showSlides, 5000);
        }
        showSlides();

        // Accordion functionality
        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const allContents = document.querySelectorAll('.accordion-content');
            
            allContents.forEach(item => {
                if (item !== content) {
                    item.classList.remove('active');
                }
            });
            
            content.classList.toggle('active');
        }

        // About accordion functionality
        function toggleAbout(header) {
            const content = header.nextElementSibling;
            const allContents = document.querySelectorAll('.about-content');
            
            allContents.forEach(item => {
                if (item !== content) {
                    item.classList.remove('active');
                }
            });
            
            content.classList.toggle('active');
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>