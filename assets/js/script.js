const header = document.getElementById('header');
let lastScroll = 0;

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
});

const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
const navMenu = document.querySelector('.nav-menu');

if (mobileMenuToggle) {
    mobileMenuToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        mobileMenuToggle.classList.toggle('active');
    });

    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
        });
    });
}

const modal = document.getElementById('projectModal');
const modalImage = document.getElementById('modalImage');
const modalTitle = document.getElementById('modalTitle');
const modalDescription = document.getElementById('modalDescription');
const modalSpecs = document.getElementById('modalSpecs');

const projects = [
    {
        title: 'Apartment',
        image: 'assets/image/living.jpeg',
        description: 'A stunning modern house featuring panoramic windows that seamlessly blend indoor and outdoor living. Designed with clean lines, premium materials, and sustainable technologies.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '1500 sqft' },
            { icon: 'fas fa-bed', text: '3 bedrooms' },
        ]
    },
    {
        title: 'Apartment 2',
        image: 'assets/image/4.jpg (1).jpeg',
        description: 'Cozy family house crafted from premium laminated timber. Features traditional charm with modern amenities, perfect for year-round comfort and family gatherings.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '1200 sqft' },
            { icon: 'fas fa-bed', text: '3 Bedrooms' },
            { icon: 'fas fa-bath', text: ' Bathrooms' },
            { icon: 'fas fa-utensils', text: 'Chef\'s Kitchen' },
        ]
    },
    {
        title: 'Bunglow',
        image: 'assets/image/4.jpeg',
        description: 'Luxury Mediterranean villa with white stone finishes, terracotta roofs, and spacious terraces overlooking water features. Includes private pool and outdoor entertainment area.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '3 BHK' },
            { icon: 'fas fa-bed', text: '5 bedrooms' },

        ]
    },
    {
        title: 'Bunglow 2',
        image: 'assets/image/banglow 2.jpeg',
        description: 'Step into a refined urban sanctuary where innovation meets sophistication. Designed with premium materials, intelligent automation, and eco-conscious features, this 4 BHK bungalow redefines modern city living with elegance, efficiency, and timeless appeal.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '4 BHK' },
            { icon: 'fas fa-bed', text: '4 bedrooms' },
            { icon: 'fas fa-solar-panel', text: 'Solar panels' },
            { icon: 'fas fa-robot', text: 'Smart home system' },
        ]
    },
    {
        title: 'Hospital Facility',
        image: 'assets/image/Healthcare Facility_Aojas.jpeg',
        description: 'A thoughtfully planned healthcare space offering advanced treatment facilities, patient-focused design, and a peaceful atmosphere for complete and comfortable recovery.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '2500 sqft' },
            { icon: 'fas fa-bed', text: 'Bad' },
        ]
    },
    {
        title: 'Hospital',
        image: 'assets/image/hospital 2.jpeg',
        description: 'Modern infrastructure blended with compassionate care, creating a trusted environment focused on wellness, safety, and holistic healing.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '2000 sqft' },
            { icon: 'fas fa-bed', text: ' Bad' },
        ]
    },
    {
        title: 'Barminka',
        image: 'assets/image/js img 7.jpeg',
        description: 'Premium wellness complex featuring traditional sauna, steam room, cold plunge pool, and relaxation areas. Built with natural materials for authentic experience.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '180 m²' },
            { icon: 'fas fa-hot-tub', text: 'Finnish sauna' },
            { icon: 'fas fa-water', text: 'Steam room' },
            { icon: 'fas fa-snowflake', text: 'Cold plunge pool' },
            { icon: 'fas fa-spa', text: 'Massage rooms' },
            { icon: 'fas fa-fire', text: 'Outdoor fireplace' }
        ]
    },
    {
        title: 'Venice',
        image: 'assets/image/Healthcare Facility_Aojas.jpeg',
        description: 'Waterfront property with direct access to lake, featuring floating decks, boat house, and water-facing balconies. Modern architecture with nautical elements.',
        specs: []
    },
    {
        title: 'Luxury Apartment',
        image: 'assets/image/hospital 2.jpeg',
        description: 'Custom-designed wellness space featuring indoor garden, meditation room, and holistic living concept. Blends Japanese minimalism with Scandinavian comfort.',
        specs: [
            { icon: 'fas fa-ruler-combined', text: '200 m²' },
            { icon: 'fas fa-spa', text: 'Wellness center' },
        ]
    }
];


function openModal(projectIndex) {
    console.log('Opening modal for project:', projectIndex);
    
    const project = projects[projectIndex];
    
    if (!project) {
        console.error('Project not found at index:', projectIndex);
        return;
    }
    

    modalImage.src = project.image;
    modalImage.alt = project.title;
    modalTitle.textContent = project.title;
    modalDescription.textContent = project.description;
    
  
    modalSpecs.innerHTML = '';
    project.specs.forEach(spec => {
        const specElement = document.createElement('span');
        specElement.innerHTML = `<i class="${spec.icon}"></i>${spec.text}`;
        modalSpecs.appendChild(specElement);
    });
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

window.addEventListener('load', function() {
    console.log('Page loaded, setting up modal listeners...');
    

    const detailsButtons = document.querySelectorAll('.details-btn');
    console.log('Found', detailsButtons.length, 'details buttons');
    

    detailsButtons.forEach((button, index) => { 
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Button clicked, index:', index);
            openModal(index);
        });
    });
    

    const projectCards = document.querySelectorAll('.project-card');
    projectCards.forEach((card, index) => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.details-btn')) {
                openModal(index);
            }
        });
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
    
    console.log('Modal setup complete!');
});

window.openModal = openModal;
window.closeModal = closeModal;


const tabButtons = document.querySelectorAll('.tab-btn');
const projectCards = document.querySelectorAll('.project-card');

tabButtons.forEach(button => {
    button.addEventListener('click', () => {
        tabButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        
        const category = button.getAttribute('data-category');
        
        projectCards.forEach((card, index) => {
            const cardCategory = card.getAttribute('data-category');
            
            if (category === 'all' || cardCategory === category) {
                setTimeout(() => {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 10);
                }, index * 50);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    });
});

document.querySelectorAll(".custom-select").forEach(select => {

    const selected = select.querySelector(".select-selected");
    const options = select.querySelector(".select-options");
    const hiddenSelect = select.querySelector("select");

    selected.addEventListener("click", () => {
        document.querySelectorAll(".select-options").forEach(o => {
            if (o !== options) o.style.display = "none";
        });
        options.style.display =
            options.style.display === "block" ? "none" : "block";
    });

    options.querySelectorAll("div").forEach(option => {
        option.addEventListener("click", () => {
            selected.innerHTML = `<span class="label">${option.textContent}</span> <span class="arrow">▼</span>`;
            hiddenSelect.value = option.dataset.value;
            options.style.display = "none";
        });
    });

});

document.addEventListener("click", function(e){
    if(!e.target.closest(".custom-select")){
        document.querySelectorAll(".select-options").forEach(o => o.style.display="none");
    }
});


document.addEventListener('DOMContentLoaded', function() {
    const filterBtn = document.querySelector('.filter-btn');
    
    if (filterBtn) {

        const newFilterBtn = filterBtn.cloneNode(true);
        filterBtn.parentNode.replaceChild(newFilterBtn, filterBtn);
        
        newFilterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const styleSelect = document.getElementById('styleFilter');
            const projectsSection = document.getElementById('projects');
            const projectCards = document.querySelectorAll('.project-card');
            const header = document.getElementById('header');
            
            if (!styleSelect || !projectsSection) return;
            
            const selectedStyle = styleSelect.value;
            console.log('Selected style:', selectedStyle);
            

            let filterCategory = '';
            if (selectedStyle === 'barnhouse') filterCategory = 'apartment';
            else if (selectedStyle === 'modern') filterCategory = 'bunglow';
            else if (selectedStyle === 'hospital') filterCategory = 'hospital';
            
            console.log('Filtering for:', filterCategory);
            const originalText = newFilterBtn.textContent;
            newFilterBtn.innerHTML = '</i> Search';
            newFilterBtn.disabled = true;
            
            setTimeout(() => {
                let visibleCount = 0;
                
                // Apply filter
                projectCards.forEach((card, index) => {
                    // Get category from card title
                    const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
                    let cardCategory = '';
                    
                    if (title.includes('apartment')) cardCategory = 'apartment';
                    else if (title.includes('bunglow')) cardCategory = 'bunglow';
                    else if (title.includes('hospital') || title.includes('healthcare')) cardCategory = 'hospital';
                    
                    // Show/hide based on filter
                    if (!filterCategory || filterCategory === cardCategory) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 50);
                        visibleCount++;
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
                
                console.log(`Found ${visibleCount} projects`);
                

                let noResults = document.querySelector('.no-results');
                const projectsGrid = document.querySelector('.projects-grid');
                
                if (visibleCount === 0) {
                    if (!noResults) {
                        noResults = document.createElement('div');
                        noResults.className = 'no-results';
                        noResults.innerHTML = `
                            <i class="fas fa-search"></i>
                            <h3>No Projects Found</h3>
                            <p>Try selecting a different style.</p>
                        `;
                        projectsGrid.appendChild(noResults);
                    }
                    noResults.style.display = 'block';
                } else {
                    if (noResults) noResults.style.display = 'none';
                }
                

                newFilterBtn.innerHTML = originalText;
                newFilterBtn.disabled = false;
                
            
                const headerHeight = header ? header.offsetHeight : 80;
                const targetPosition = projectsSection.getBoundingClientRect().top + 
                                     window.pageYOffset - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
            }, 800);
        });
    }
});


if (!document.querySelector('#no-results-style')) {
    const style = document.createElement('style');
    style.id = 'no-results-style';
    style.textContent = `
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #ffffff;
            grid-column: 1 / -1;
            background: rgba(0,0,0,0.3);
            border-radius: 22px;
            margin: 20px 0;
            border: 1px solid rgba(212,175,55,0.2);
        }
        .no-results i {
            font-size: 48px;
            color: #d4af37;
            margin-bottom: 20px;
            display: block;
        }
        .no-results h3 {
            color: #fff;
            margin-bottom: 10px;
        }
        .no-results p {
            color: #aaa;
        }
        .filter-btn i {
            margin-right: 8px;
        }
    `;
    document.head.appendChild(style);
}


const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('aos-animate');
        }
    });
}, observerOptions);

document.querySelectorAll('[data-aos]').forEach(element => {
    observer.observe(element);
});

const heroVideo = document.querySelector('.video-background');

window.addEventListener('scroll', () => {
    if (heroVideo && window.pageYOffset < window.innerHeight) {
        const scrolled = window.pageYOffset;
        const parallaxSpeed = 0.5;
        heroVideo.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
    }
});

const searchBtn = document.querySelector('.search-btn');

if (searchBtn) {
    searchBtn.addEventListener('click', () => {
        const searchQuery = prompt('Enter search query for projects:');
        
        if (searchQuery) {
            alert(`Searching for: "${searchQuery}"\n\nSearch function will be implemented.`);
        }
    });
}

const ctaBtn = document.querySelector('.cta-btn');

if (ctaBtn) {
    ctaBtn.addEventListener('click', () => {
        const projectsSection = document.getElementById('projects');
        if (projectsSection) {
            const headerHeight = header.offsetHeight;
            const targetPosition = projectsSection.getBoundingClientRect().top + window.pageYOffset - headerHeight;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
}

const categoryItems = document.querySelectorAll('.category-item');

const categoryObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateX(0)';
            }, index * 100);
        }
    });
}, observerOptions);

categoryItems.forEach(item => {
    item.style.opacity = '0';
    item.style.transform = 'translateX(-30px)';
    item.style.transition = 'all 0.6s ease';
    categoryObserver.observe(item);
});

const serviceCards = document.querySelectorAll('.service-card');

const serviceObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }, index * 150);
        }
    });
}, observerOptions);

serviceCards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease';
    serviceObserver.observe(card);
});

const heroVideoElement = document.getElementById('heroVideo');

if (heroVideoElement) {
    heroVideoElement.setAttribute('playsinline', '');
    heroVideoElement.setAttribute('webkit-playsinline', '');
    heroVideoElement.muted = true;
    
    heroVideoElement.addEventListener('loadedmetadata', () => {
        heroVideoElement.play().catch(error => {
            console.log('Video autoplay failed:', error);
        });
    });
    
    document.addEventListener('touchstart', () => {
        if (heroVideoElement.paused) {
            heroVideoElement.play().catch(error => {
                console.log('Video play failed:', error);
            });
        }
    }, { once: true });
}

const phoneNumbers = document.querySelectorAll('.phone-number');

phoneNumbers.forEach(phone => {
    phone.addEventListener('click', (e) => {
        e.preventDefault();
        const phoneNumber = phone.textContent.trim().replace(/\s/g, '');
        window.location.href = `tel:${phoneNumber}`;
    });
});

const images = document.querySelectorAll('img[data-src]');

const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            imageObserver.unobserve(img);
        }
    });
});

images.forEach(img => imageObserver.observe(img));

function debounce(func, wait = 10) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

const debouncedParallax = debounce(() => {
    if (heroVideo && window.pageYOffset < window.innerHeight) {
        const scrolled = window.pageYOffset;
        const parallaxSpeed = 0.5;
        heroVideo.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
    }
}, 10);

window.addEventListener('scroll', debouncedParallax);


console.log('%c🏠 PremiumHomes - Luxury Architecture Website', 'color: #d4af37; font-size: 18px; font-weight: bold;');
console.log('%cWebsite loaded successfully!', 'color: #2C2C2C; font-size: 14px;');
console.log('%cProject Modal System Ready! Click "More Details" on any project card.', 'color: #d4af37; font-size: 12px;');


window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

const form = document.querySelector("form");
const successBox = document.getElementById("successMessage");

if (form && successBox) {
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        
        successBox.classList.add("show");

        setTimeout(() => {
            successBox.classList.remove("show");
            form.reset();
        }, 3000);
    });
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('#viewMoreBtn');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();

    console.log('VIEW MORE scroll fully blocked');
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.details-btn, #viewMoreBtn');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();

    const card = btn.closest('.project-card');
    const projectCards = document.querySelectorAll('.project-card');
    const projectIndex = Array.from(projectCards).indexOf(card);
    
    const projectId = projectIndex + 1;
    
    if (typeof closeModal === 'function') {
        closeModal();
    }

    setTimeout(() => {
        window.location.href = `project_details.php?id=${projectId}`;
    }, 250);
});

if (document.getElementById('viewMoreBtn')) {
    document.getElementById('viewMoreBtn').addEventListener('click', function (e) {
        e.preventDefault();
        
        const modalTitle = document.getElementById('modalTitle');
        if (modalTitle) {
            const projectMap = {
                'Apartment': 1,
                'Apartment 2': 2,
                'Saint Tropez': 3,
                'Bunglow 2': 4,
                'Hospital Facility': 8,
                'Luxury Apartment': 6,
                'Barminka': 7,
                'Venice': 5,
                'Luxury ': 9
            };

            
            const projectName = modalTitle.textContent.trim();
            console.log('Modal Project Name:', projectName);
            
            if (projectMap[projectName]) {
                window.location.href = `project_details.php?id=${projectMap[projectName]}`;
            } else {
                const cards = document.querySelectorAll('.project-card');
                const activeCards = Array.from(cards).filter(card => {
                    return card.querySelector('h3').textContent === projectName;
                });
                
                if (activeCards.length > 0) {
                    const index = Array.from(cards).indexOf(activeCards[0]);
                    window.location.href = `project_details.php?id=${index + 1}`;
                }
            }
        }
    });
}

function initStatsRecognition() {
    const numberElements = document.querySelectorAll('.stat-number');
    const awardsList = document.querySelector('.awards-list');
    const awards = document.querySelectorAll('.award-item');
    const statsSection = document.querySelector('.stats-recognition-section');
    
    if (!statsSection) return;
    
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.3
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                numberElements.forEach((numElement, index) => {
                    const targetValue = parseInt(numElement.getAttribute('data-count'));
                    animateNumber(numElement, targetValue, 2000);
                });
                
                if (awards.length > 1) {
                    startAwardsRotation();
                }
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    observer.observe(statsSection);
    
    function startAwardsRotation() {
        let currentIndex = 0;
        const ROTATION_TIME = 6000; 
        

        awards.forEach((award, index) => {
            award.classList.remove('active');
            if (index === 0) {
                award.classList.add('active');
            }
        });
        
    
        function rotateAwards() {
         
            const currentAward = awards[currentIndex];
            currentAward.classList.remove('active');
            
        
            currentIndex = (currentIndex + 1) % awards.length;
            
          
            setTimeout(() => {
                const nextAward = awards[currentIndex];
                nextAward.classList.add('active');
            }, 300);
        }
        
       
        let rotationInterval = setInterval(rotateAwards,
            
            ROTATION_TIME);
        
      
        if (awardsList) {
            awardsList.addEventListener('mouseenter', () => {
                clearInterval(rotationInterval);
            });
            
            awardsList.addEventListener('mouseleave', () => {
                clearInterval(rotationInterval);
                rotationInterval = setInterval(rotateAwards, ROTATION_TIME);
            });
            
       
            awardsList.addEventListener('touchstart', () => {
                clearInterval(rotationInterval);
            });
            
            awardsList.addEventListener('touchend', () => {
                clearInterval(rotationInterval);
                rotationInterval = setInterval(rotateAwards, ROTATION_TIME);
            });
        }
        
        console.log(`🎭 Awards rotation started: ${awards.length} awards, ${ROTATION_TIME/1000}s each`);
    }

    function animateNumber(element, targetNumber, duration) {
        const startNumber = 0;
        const increment = targetNumber / (duration / 16);
        let currentNumber = startNumber;
        
        const timer = setInterval(() => {
            currentNumber += increment;
            if (currentNumber >= targetNumber) {
                element.textContent = targetNumber;
                clearInterval(timer);
                element.classList.add('float-animation');
            } else {
                element.textContent = Math.floor(currentNumber);
            }
        }, 16);
    }
    
    const statItems = document.querySelectorAll('.stat-item');
    statItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.classList.add('hover-active');
        });
        
        item.addEventListener('mouseleave', () => {
            item.classList.remove('hover-active');
        });
    });
    
    awards.forEach(award => {
        award.addEventListener('click', function() {
            const awardName = this.querySelector('.award-name').textContent;
            

            showStatsNotification(`Selected: ${awardName}`);

            awards.forEach(a => a.classList.remove('active'));
            this.classList.add('active');
        });
        
        award.setAttribute('tabindex', '0');
    });
}

function showStatsNotification(message) {

    const existingNotification = document.querySelector('.stats-notification');
    if (existingNotification) existingNotification.remove();
    
    const notification = document.createElement('div');
    notification.className = 'stats-notification';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

window.addEventListener('load', function() {
    setTimeout(initStatsRecognition, 1000);
});

if (!document.querySelector('#ripple-styles')) {
    const rippleStyles = document.createElement('style');
    rippleStyles.id = 'ripple-styles';
    rippleStyles.textContent = `
        @keyframes ripple {
            to { transform: scale(4); opacity: 0; }
        }
    `;
    document.head.appendChild(rippleStyles);
}

console.log('%c📊 Stats & Recognition Loaded - Smooth Rotation Activated!', 
    'color: #d4af37; font-size: 14px; font-weight: bold;');

document.addEventListener("DOMContentLoaded", function () {

    AOS.init({
        duration: 1000,        
        easing: "ease-in-out", // smooth easing
        once: true             // repeat na ho
    });

});

AOS.init({
    duration: 1000,
    easing: "ease-in-out",
    once: true
});

document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
        
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            });
        });
    }
});

if (window.innerWidth <= 768) {
    document.querySelector('.mobile-menu-toggle').style.display = 'flex';
    document.querySelector('.mobile-menu-toggle').style.visibility = 'visible';
    document.querySelector('.mobile-menu-toggle').style.opacity = '1';
}

document.querySelector('.mobile-menu-toggle').onclick = function() {
    document.getElementById('navMenu').classList.toggle('active');
    this.classList.toggle('active');
};