<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fortune Architects- Building a Better Life</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
</head>
<body>
   
<?php include 'include/header.php'; ?>

    <section class="hero" id="home">
        <div class="video-background">
            <video autoplay muted loop playsinline webkit-playsinline id="heroVideo">
                <source src="assets/video/video bg.mp4" type="video/mp4">
            </video>
            <div class="video-overlay"></div>
        </div>
            
        <div class="hero-content">
            <h2 class="hero-title" data-aos="fade-up">From Vision To Reality,<br>we build a Legacy.</h2>
            

<div class="filter-bar">

    <div class="filter-item custom-select" data-target="styleFilter">
        <div class="select-selected">
            <span class="label">Style</span>
            <span class="arrow">▼</span>
        </div>
        <div class="select-options">
            <div data-value="barnhouse">Apartment</div>
            <div data-value="modern">Bunglow</div>
            <div data-value="hospital">Hospital</div>
        </div>
        <select id="styleFilter" hidden>
            <option value=""></option>
            <option value="barnhouse">Apartment</option>
            <option value="modern">Bunglow</option>
            <option value="hospital">Hospital</option>
        </select>
    </div>

    <div class="filter-item custom-select" data-target="areaFilter">
        <div class="select-selected">
            <span class="label">Area</span>
            <span class="arrow">▼</span>
        </div>
        <div class="select-options">
            <div data-value="100-200">1500 sqft</div>
            <div data-value="200-300">1200 sqft</div>
            <div data-value="300-600">3 BHK</div>
        </div>
        <select id="areaFilter" hidden>
            <option value=""></option>
            <option value="100-200">1500 sqft</option>
            <option value="200-300">1200 sqft</option>
            <option value="300-600">3 BHK</option>
        </select>
    </div>

    <div class="filter-item custom-select" data-target="bedroomsFilter">
        <div class="select-selected">
            <span class="label">Bedroom</span>
            <span class="arrow">▼</span>
        </div>
        <div class="select-options">
            <div data-value="2">2</div>
            <div data-value="3">3</div>
            <div data-value="4+">4+</div>
        </div>
        <select id="bedroomsFilter" hidden>
            <option value=""></option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4+">4+</option>
        </select>
    </div>

    <div class="filter-item custom-select" data-target="floorsFilter">
        <div class="select-selected">
            <span class="label">Floors</span>
            <span class="arrow">▼</span>
        </div>
        <div class="select-options">
            <div data-value="1">1</div>
            <div data-value="2">2</div>
            <div data-value="3">3</div>
        </div>
        <select id="floorsFilter" hidden>
            <option value=""></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select>
    </div>

    <button class="filter-btn">Search</button>

</div>
        </div>
    </section>

<div class="modal" id="projectModal">
    <div class="modal-overlay" onclick="closeModal()"></div>

    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="modal-body">
            <img src="" alt="" class="modal-image" id="modalImage">

            <div class="modal-info">
                <h3 class="modal-title" id="modalTitle">Project Title</h3>
                <p class="modal-description" id="modalDescription"></p>

                <div class="modal-specs" id="modalSpecs"></div>


                <button
                    type="button"
                    class="btn btn-primary"
                    id="viewMoreBtn">
                    <i class="fas fa-calendar-alt"></i>
                    <span>View More</span>
                </button>

            </div>
        </div>
    </div>
</div>

    <section class="projects">
        <div class="projects-heading">
            <span class="projects-subtitle">OUR WORK</span>
            <h2 class="projects-title">FEATURED PROJECTS</h2>
            <div class="projects-line"></div>
        </div>

        <div class="projects-grid">

        </div>
    </section>

    <section class="projects" id="projects">
        <div class="container">
            <div class="projects-grid">

                <div class="project-card" data-category="houses" data-aos="fade-up">
                    <div class="project-image">
                        <img src="assets/image/living.jpeg" alt="Albatros">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(0)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Apartment</h3>
                        <p> A Home for Elevated Living</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 1500 sqft</span>
                            <span><i class="fas fa-bed"></i> 3 bedrooms</span>
                        </div>
                    </div>
                </div>


                <div class="project-card" data-category="houses" data-aos="fade-up" data-aos-delay="100">
                    <div class="project-image">
                        <img src="assets/image/4.jpg (1).jpeg" alt="Lyubimka">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(1)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Apartment</h3>
                        <p>Cozy family house made of laminated timber</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 1200 sqft</span>
                            <span><i class="fas fa-bed"></i> 3 bedrooms</span>
                        </div>
                    </div>
                </div>


                <div class="project-card" data-category="houses" data-aos="fade-up" data-aos-delay="200">
                    <div class="project-image">
                        <img src="assets/image/4.jpeg" alt="Saint Tropez">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(2)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Bunglow</h3>
                        <p>Luxury villa in Mediterranean style</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 3 BHK</span>
                            <span><i class="fas fa-bed"></i> 3 bedrooms</span>
                        </div>
                    </div>
                </div>


                <div class="project-card" data-category="houses" data-aos="fade-up">
                    <div class="project-image">
                        <img src="assets/image/banglow 2.jpeg" alt="San City">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(3)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Bunglow</h3>
                        <p>Minimalist city house</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 4 BHK </span>
                            <span><i class="fas fa-bed"></i> 4 bedrooms</span>
                        </div>
                    </div>
                </div>

                <!-- Project Card 5
                <div class="project-card" data-category="houses" data-aos="fade-up" data-aos-delay="100">
                    <div class="project-image">
                        <img src="assets/image/img5.jpeg" alt="Pushkino">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(4)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Pushkino</h3>
                        <p>Classic country house</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 310 m²</span>
                            <span><i class="fas fa-bed"></i> 4 bedrooms</span>
                        </div>
                    </div>
                </div> -->

                <!-- Project Card 6
                <div class="project-card" data-category="houses" data-aos="fade-up" data-aos-delay="200">
                    <div class="project-image">
                        <img src="assets/image/img6.jpeg" alt="Renaissance">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(5)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Renaissance</h3>
                        <p>Elegant house in neoclassical style</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 460 m²</span>
                            <span><i class="fas fa-bed"></i> 5 bedrooms</span>
                        </div>
                    </div>
                </div> -->

                <!-- Project Card 7
                <div class="project-card" data-category="saunas" data-aos="fade-up">
                    <div class="project-image">
                        <img src="assets/image/img7.jpeg" alt="Barminka">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(6)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Barminka</h3>
                        <p>Premium bath complex</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 180 m²</span>
                            <span><i class="fas fa-hot-tub"></i> Sauna + SPA</span>
                        </div>
                    </div>
                </div> -->

                <!-- Project Card 8 -->
                <div class="project-card" data-category="houses" data-aos="fade-up" data-aos-delay="100">
                    <div class="project-image">
                        <img src="assets/image/Healthcare Facility_Aojas.jpeg" alt="Venice">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(7)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Hospital Facility</h3>
                        <p>Excellence in Care. Comfort in Every Corner.</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 2500 sqft</span>
                            <span><i class="fas fa-bed"></i> Bed</span>
                        </div>
                    </div>
                </div>

                <!-- Project Card 9 -->
                <div class="project-card single-card" data-category="custom" data-aos="fade-up">
                    <div class="project-image">
                        <img src="assets/image/hospital 2.jpeg" alt="New Project">
                        <div class="project-overlay">
                            <button class="details-btn" onclick="openModal(8)">More Details</button>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Hospital</h3>
                        <p>Modern Infrastructure. Expert Care. Better Recovery.</p>
                        <div class="project-specs">
                            <span><i class="fas fa-ruler-combined"></i> 2000 sqft</span>
                            <span><i class="fas fa-bed"></i> Bed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 
   <section class="about-who-img" id="about">
        <div class="about-wrapper">

            <div class="about-image">
                <img src="assets/image/about.jpg" alt="About">
            </div>

            <div class="about-content">
                <span class="about-label">WHO WE ARE</span>
                <h2 class="about-title">
                    Architecture is not built,<br>
                    <span>it is felt.</span>
                </h2>
                <p>
                    We design calm and meaningful spaces where
                    <span>light</span>, <span>material</span> and
                    <span>emotion</span> come together.
                </p>
                <p class="small">
                    Every project begins with listening —
                    to the site, the story, and the people.
                </p>
            </div>
        </div>
    </section>

    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Our Services</h2>
            <div class="services-grid">
                <div class="service-card" data-aos="fade-up">
                    <div class="service-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3>Design</h3>
                    <p>Individual architectural design considering all your wishes</p>
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h3>Construction</h3>
                    <p>Full cycle of construction works with quality guarantee</p>  
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <h3>Project Management</h3>
                    <p>Seamless project coordination
                         ensuring timelines, budgets, and quality standards are met without compromise.</p>
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h3>Landscape Design</h3>
                    <p>Territory improvement and harmonious landscape creation</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-paint-roller"></i>

                    </div>
                    <h3>Interior Design</h3>
                    <p>
                        Thoughtfully designed interiors that balance
                        comfort, aesthetics, and functionality.
                    </p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3>Urban Planning</h3>
                    <p>
                        Sustainable planning solutions that shape
                        modern cities and communities.
                    </p>
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon">
                     <i class="fas fa-vr-cardboard"></i>

                    </div>
                    <h3>3D Visualization</h3>
                    <p>
                       High-quality 3D renders and walkthroughs to
                        visualize spaces before construction begins.
                    </p>
                </div>
               <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon">
                   <i class="fas fa-ruler-combined"></i>

                    </div>
                    <h3>Structural Planning</h3>
                    <p>
                        Precise structural planning ensuring safety, durability, and long-term performance.
                    </p>
                </div>  
            </div>
        </div>
    </section>


<section class="services" id="services">

</section>

<section class="stats-recognition-section" id="stats">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Our Impact</span>
      <h2 class="section-title">Studio Scale & Experience</h2>
      <p class="section-desc">A Growing Practice Delivering Thoughtful Architecture & Design</p>
    </div>

    <div class="stats-recognition-grid">
      <div class="stats-column">
        <div class="stats-card">
          <div class="stat-item">
            <div class="stat-number" data-count="4">0</div>
            <div class="stat-label">Years of Excellence</div>
            <div class="stat-desc">Consistent design practice built on clarity and trust</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-count="40+">0</div>
            <div class="stat-label">Completed Projects</div>
            <div class="stat-desc">Delivered across residential and commercial spaces</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-count="1">0</div>
            <div class="stat-label">Global Offices</div>
            <div class="stat-desc">Serving clients across Nationwide</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-count="6">0</div>
            <div class="stat-label">Team Members</div>
            <div class="stat-desc">Expert architects & designers</div>
          </div>
        </div>
      </div>

      <div class="recognition-column">
        <div class="recognition-card">
          <h2 class="section-title">Testimonials</h2>

          <div class="awards-list">
            <div class="award-item">
              <div class="award-icon"></div>
              <div class="award-content">
                <h4 class="award-name">Hitesh Darji (Luxury Apartment Interior Project)</h4>
                <p class="award-year">
                  Fortune Architects handled the complete interior design and execution for our luxury apartment project. The design intent, material selection, and lighting layout were discussed clearly during the planning stage and executed accurately on site. The team ensured that the interiors were built exactly as designed, maintaining quality and attention to detail. Coordination, timelines, and execution quality were managed efficiently, resulting in a finished space that aligns with the original design vision and living experience.
                </p>
              </div>
            </div>

            <div class="award-item">
              <div class="award-icon"></div>
              <div class="award-content">
                <h4 class="award-name">Vasant Patel (Residential Interior Design Project)</h4>
                <p class="award-year">
                  Fortune Architects provided a well-structured architectural and interior design solution for our residential project. The team clearly understood our design requirements and lifestyle needs, and converted them into practical space planning and detailed interior layouts. From concept development to execution, the process remained transparent and organized. Material selection, lighting design, and on-site coordination were handled professionally. The final interior was delivered as per the approved design, meeting both functional and aesthetic expectations
                </p>
              </div>
            </div>

            <div class="award-item">
              <div class="award-icon"></div>
              <div class="award-content">
                <h4 class="award-name">Alpesh Patel (Architectural Design & Execution)</h4>
                <p class="award-year">
                  We worked with Fortune Architects for architectural design and interior execution, and the experience was smooth and well-managed. The team followed a systematic design process with clear drawings, practical planning, and consistent communication. Execution was closely aligned with the approved architectural and interior designs. Attention was given to detailing, usability, and overall spatial comfort. The completed project reflects thoughtful planning and professional coordination from start to finish.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<section class="contact-section">

</section>

    <section class="contact-section">
        <div class="contact-container reverse">

            <form class="contact-form">
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <input type="text" placeholder="Subject">
                <textarea placeholder="Your Message"></textarea>
                <button type="submit">Send Message</button>
            </form>

            <div class="contact-info">
                <span class="contact-label">GET IN TOUCH</span>
                <h2 class="contact-title">Let's Work Together</h2>
                <p class="contact-desc">
                    We're open to new collaborations and thoughtful projects.
                    Reach out and let's build something meaningful together.
                </p>
                <div class="contact-details">
                    <div class="contact-item">
                        <span>Email</span>
                        <p>fortunearchitect555@gmail.com</p>
                    </div>
                    <div class="contact-item">
                        <span>Phone</span>
                        <p>+91 91732 32909</p>
                    </div>
                    <div class="contact-item">
                        <span>Location</span>
                        <p>India</p>
                    </div>
                    <div class="success-message" id="successMessage">
                        <div class="success-box">
                            <div class="success-icon">✔</div>
                            <h3>Message Sent Successfully!</h3>
                            <p>Thank you for reaching out. I'll get back to you soon.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'include/footer.php'; ?>
    
    <script src="assets/js/script.js"></script>
</body>
</html>