<?php
$project_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

$projects = [
    1 => [
        'title' => 'APARTMENT',
        'subtitle' => 'Modern Skyline Residence',
        'year' => '2024',
        'status' => 'COMPLETED',
        'main_description' => 'A stunning modern house featuring panoramic windows that seamlessly blend indoor and outdoor living.',
        'sections' => [
            [
                'title' => 'Architectural Design',
                'content' => 'The architectural design phase focused on establishing a clear spatial structure and design language for the apartment. Detailed 3D visualizations were developed to help the client understand layout proportions, material combinations, and lighting effects before execution. These visuals ensured clarity in decision-making and allowed the final interiors to be executed exactly as approved during the design stage.',
                'image' => 'assets/image/living.jpeg'
            ],
            [
                'title' => 'Interior Design',
                'content' => 'Minimalist interiors with premium finishes including Italian marble, custom woodwork, and smart home automation. Neutral tones with gold accents.',
                'image' => 'assets/image/3.jpg.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Living Space',
                'content' => 'Open-concept living area with 20-foot ceilings, integrated entertainment system, and custom fireplace. Flows naturally to outdoor patio.',
                'image' => 'assets/image/4.jpg.jpeg'
            ],
            [
                'title' => 'Kitchen Design',
                'content' => 'Chef\'s kitchen with quartz countertops, premium appliances, and smart storage solutions. Designed for both functionality and entertainment.',
                'image' => 'assets/image/kitchen (2).jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Bedroom Planning',
                'content' => 'Master suite with panoramic views, walk-in closet, and spa-like bathroom. Designed for ultimate comfort and relaxation.',
                'image' => 'assets/image/master bedroom 1.jpg.jpeg'
            ],
        ]
    ],
    
    2 => [
        'title' => 'APARTMENT 2',
        'subtitle' => 'Timber & Gold Estate',
        'year' => '2023',
        'status' => 'COMPLETED',
        'main_description' => 'Cozy family house crafted from premium laminated timber with modern amenities.',
        'sections' => [
            [
                'title' => 'Architectural Design',
                'content' => 'The architectural design phase focused on establishing a clear spatial structure and design language for the apartment. Detailed 3D visualizations were developed to help the client understand layout proportions, material combinations, and lighting effects before execution. These visuals ensured clarity in decision-making and allowed the final interiors to be executed exactly as approved during the design stage.',
                'image' => 'assets/image/4.jpg (1).jpeg'
            ],
            [
                'title' => 'Interior Design',
                'content' => 'The interior design concept balances modern aesthetics with functional planning. Neutral tones, warm materials, and clean lines were used to create a calm and inviting atmosphere across the apartment.',
                'image' => 'assets/image/2.jpg.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Living Space',
                'content' => 'The living area was designed as the central gathering space of the home. Seating layout, lighting placement, and circulation were planned to support both daily family use and guest interactions.',
                'image' => 'assets/image/3.jpg (2).jpeg'
            ],
            [
                'title' => 'Kitchen Design & Feature',
                'content' => 'The kitchen was planned with a strong focus on functionality and efficiency. Storage units, counter heights, and appliance placement were optimized for everyday use. Durable materials and easy-to-maintain finishes were selected to support long-term usage. The kitchen layout ensures smooth workflow while maintaining visual connection with adjacent spaces.',
                'image' => 'assets/image/kc.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Bedroom Interior Design',
                'content' => 'The apartment includes multiple bedrooms, each designed based on its user requirements. Comfort, privacy, and storage efficiency were key priorities.<br>Design variations were introduced through material textures and lighting while maintaining a consistent overall design language. Wardrobe planning and lighting placement were carefully detailed to enhance usability.',
                'image' => 'assets/image/Vasant_Bedroom.jpeg'
            ]
        ]
    ],
    
    3 => [
        'title' => 'SAINT TROPEZ',
        'subtitle' => 'Mediterranean Villa',
        'year' => '2024',
        'status' => 'COMPLETED',
        'main_description' => 'Luxury Mediterranean villa with white stone finishes and spacious terraces.',
        'sections' => [
            [
                'title' => 'Luxury Villa Design',
                'content' => 'The design combines traditional architectural detailing with modern functionality, ensuring both aesthetic value and comfortable living spaces. Large windows allow natural light to enter the interior while maintaining a strong connection with the surrounding landscape. Thoughtfully planned outdoor greenery and boundary design further enhance the overall charm and exclusivity of the villa.',
                'image' => 'assets/image/4.jpeg'
            ],
            [
                'title' => 'Functional Luxury Home Layout',
                'content' => 'This thoughtfully designed ground floor layout focuses on creating a perfect balance between functionality, comfort, and efficient space planning. The design includes a spacious drawing room, a well-organized kitchen with a dedicated store room, and a comfortable bedroom with attached and common toilet facilities. Each space is carefully positioned to ensure smooth circulation and practical usability for everyday living.',
                'image' => 'assets/image/Screenshot 2026-02-11 182231.png',
                'reverse' => true
            ],
            [
                'title' => 'Luxury First Floor Living Plan',
                'content' => 'The first floor of this residence is designed to provide privacy, comfort, and a peaceful living environment for the family. The layout includes two spacious bedrooms that are carefully positioned to ensure maximum natural light and ventilation. Each bedroom is connected with well-planned circulation space and attached toilet facilities to enhance convenience and functionality.',
                'image' => 'assets/image/Screenshot 2026-02-11 182414.png'
            ],
        ]
    ],
    
    4 => [
        'title' => 'Bunglow 2',
        'subtitle' => 'Minimalist Urban Residence',
        'year' => '2023',
        'status' => 'COMPLETED',
        'main_description' => 'Minimalist urban residence featuring smart home automation and energy-efficient design.',
        'sections' => [
            [
                'title' => 'Modern Contemporary Residence Design',
                'content' => 'This modern contemporary residence design showcases a perfect balance of simplicity, elegance, and functional architecture. The facade features a combination of exposed brick textures, clean white surfaces, and large glass openings that create a striking and visually appealing exterior. The glass balcony and large windows enhance the modern character of the building while allowing abundant natural light to flow into the interior spaces.',
                'image' => 'assets/image/banglow 2.jpeg'
            ],
            // [
            //     'title' => 'Modern Interior',
            //     'content' => 'Sleek, clutter-free interiors with hidden storage, smart lighting, and premium minimalist finishes.',
            //     'image' => 'assets/image/img5.jpeg',
            //     'reverse' => true
            // ],
            // [
            //     'title' => 'Open Living Space',
            //     'content' => 'Fluid open-plan living with movable partitions, integrated technology, and city skyline views.',
            //     'image' => 'assets/image/img6.jpeg'
            // ],
            // [
            //     'title' => 'Smart Kitchen',
            //     'content' => 'Integrated smart kitchen with touchless fixtures, hidden appliances, and automated cooking systems.',
            //     'image' => 'assets/image/img7.jpeg',
            //     'reverse' => true
            // ],
            // [
            //     'title' => 'Zen Bedroom',
            //     'content' => 'Calming bedroom with soundproofing, blackout systems, and integrated charging stations.',
            //     'image' => 'assets/image/img8.jpeg'
            // ],
            // [
            //     'title' => 'Rooftop Garden',
            //     'content' => 'Green rooftop with seating area, urban garden, and 360-degree city views for relaxation.',
            //     'image' => 'assets/image/img9.jpeg',
            //     'reverse' => true
            // ]
        ]
    ],
    
    5 => [
        'title' => 'PUSHKINO',
        'subtitle' => 'Classic Country House',
        'year' => '2023',
        'status' => 'COMPLETED',
        'main_description' => 'Classic country house with traditional architecture and expansive garden.',
        'sections' => [
            [
                'title' => 'Traditional Architecture',
                'content' => 'Classic country house design with pitched roof, wooden beams, and stone accents in a rural setting.',
                'image' => 'assets/image/img5.jpeg'
            ],
            [
                'title' => 'Rustic Interior',
                'content' => 'Warm, rustic interiors with exposed wood, stone fireplace, and traditional craftsmanship throughout.',
                'image' => 'assets/image/img6.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Family Living Room',
                'content' => 'Cozy living room with large fireplace, comfortable seating, and views of the countryside.',
                'image' => 'assets/image/img7.jpeg'
            ],
            [
                'title' => 'Country Kitchen',
                'content' => 'Farmhouse kitchen with AGA cooker, pantry, and large central island for family cooking.',
                'image' => 'assets/image/img8.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Bedroom Design',
                'content' => 'Comfortable bedrooms with wooden floors, traditional furnishings, and peaceful garden views.',
                'image' => 'assets/image/img9.jpeg'
            ],
            [
                'title' => 'English Garden',
                'content' => 'Manicured English garden with pathways, flowering borders, and traditional outbuildings.',
                'image' => 'assets/image/img1.jpeg',
                'reverse' => true
            ]
        ]
    ],
                 6 => [
        'title' => 'RENAISSANCE',
        'subtitle' => 'Neoclassical Mansion',
        'year' => '2024',
        'status' => 'COMPLETED',
        'main_description' => 'Elegant neoclassical mansion with grand columns, marble flooring, and intricate moldings.',
        'sections' => [
            [
                'title' => 'Ayurvedic Reception Area',
                'content' => 'This reception area is designed to create a warm and welcoming environment for visitors entering the Ayurvedic hospital. The interior blends natural materials, soft colors, and elegant design elements to reflect the principles of traditional wellness and holistic healing. The curved reception desk, decorative panels, and indoor greenery together create a balanced and calming atmosphere.',
                'image' => 'assets/image/hospital 2.jpeg'
            ],
            [
                'title' => 'Ayurvedic Therapy Room',
                'content' => 'This Ayurvedic therapy room is designed to create a peaceful and healing environment that supports traditional wellness treatments. The space features a classic wooden therapy table accompanied by a traditional oil therapy setup, reflecting authentic Ayurvedic practices. Soft lighting, natural materials, and warm tones help establish a calm and relaxing atmosphere for patients during treatment sessions.',
                'image' => 'assets/image/about.jpg',
                'reverse' => true
            ],
            [
                'title' => 'Ayurvedic Waiting Area',
                'content' => 'This Ayurvedic waiting area is designed to provide a calm and welcoming space for visitors before their consultation or therapy sessions. The interior features warm earthy tones, soft lighting, and natural greenery that reflect the principles of Ayurvedic wellness and harmony with nature. The decorative wall niche with subtle lighting creates a focal point that enhances the overall ambience of the space.',
                'image' => 'assets/image/hospital 4.jpeg'
            ],
            [
                'title' => 'Patient Waiting Lounge',
                'content' => 'This patient waiting lounge is designed to provide a comfortable and relaxing space for visitors before their medical consultations. The interior combines modern design elements with natural textures and greenery to create a calm and welcoming atmosphere. Soft lighting, warm tones, and thoughtfully arranged seating enhance the overall comfort of the space.',
                'image' => 'assets/image/hospital5.jpeg',
                'reverse' => true
            ],
          
        ]
    ],
    
    7 => [
        'title' => 'BARMINKA',
        'subtitle' => 'Premium Wellness Complex',
        'year' => '2023',
        'status' => 'COMPLETED',
        'main_description' => 'Premium wellness complex featuring traditional sauna, steam room, and relaxation areas.',
        'sections' => [
            [
                'title' => 'Wellness Architecture',
                'content' => 'Natural materials including stone, wood, and glass creating a harmonious connection with nature for relaxation.',
                'image' => 'assets/image/img7.jpeg'
            ],
            [
                'title' => 'Spa Interiors',
                'content' => 'Serene interiors with natural textures, ambient lighting, and minimalist design promoting tranquility.',
                'image' => 'assets/image/img8.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Sauna Complex',
                'content' => 'Traditional Finnish sauna, steam room, and ice plunge pool for complete thermal therapy experience.',
                'image' => 'assets/image/img9.jpeg'
            ],
            [
                'title' => 'Relaxation Areas',
                'content' => 'Zen gardens, meditation rooms, and quiet lounges designed for complete mental and physical relaxation.',
                'image' => 'assets/image/img1.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Treatment Rooms',
                'content' => 'Private treatment rooms for massages, therapies, and wellness consultations with natural light.',
                'image' => 'assets/image/img2.jpeg'
            ],
            [
                'title' => 'Outdoor Wellness',
                'content' => 'Open-air yoga deck, herbal garden, and natural swimming pool for holistic wellness experience.',
                'image' => 'assets/image/img3.jpeg',
                'reverse' => true
            ]
        ]
    ],
    
    8 => [
        'title' => 'VENICE',
        'subtitle' => 'Waterfront Property',
        'year' => '2024',
        'status' => 'COMPLETED',
        'main_description' => 'Waterfront property with direct access to lake, featuring floating decks and modern nautical architecture.',
        'sections' => [
            [
                'title' => 'Modern Healthcare Interior Design',
                'content' => 'This healthcare interior design project focuses on creating a calm, welcoming, and functional environment for patients and visitors. The space is carefully planned to ensure comfort while maintaining a clean and professional atmosphere suitable for medical facilities. Soft color tones, organized seating areas, and subtle decorative elements help create a relaxing waiting environment.',
                'image' => 'assets/image/Healthcare Architecture_Aojas.jpeg'
            ],
            [
                'title' => 'Healing Atmosphere',
                'content' => 'This space is thoughtfully designed to create a calm and healing environment that promotes relaxation and well-being. The interior combines soft lighting, natural tones, and elegant wall features to establish a peaceful atmosphere suitable for therapy and wellness treatments. Traditional elements blended with modern design enhance the sense of balance and comfort within the room.',
                'image' => 'assets/image/Healing Atmosphere_Aojas.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Healthcare Facility',
                'content' => 'This healthcare facility interior is designed to create a welcoming and calming first impression for patients and visitors. The reception area features a modern curved desk combined with natural greenery elements, bringing a sense of freshness and comfort to the space. The green textured wall and plant installations reflect a wellness-focused environment that aligns with the principles of natural healing.',
                'image' => 'assets/image/Healthcare Facility_Aojas.jpeg'
            ],
             [
                'title' => 'Consultation Space',
                'content' => 'This consultation space is designed to provide a comfortable and professional environment for doctor–patient interactions. The interior features a clean and minimal layout with modern furniture, creating a calm and organized setting for discussions and medical consultations. Soft lighting and neutral tones help maintain a relaxing atmosphere while ensuring the space feels welcoming and functional.',
                'image' => 'assets/image/Consultation Space_Aojas.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Therapy Space',
                'content' => 'This therapy space is designed to create a peaceful and rejuvenating environment that supports holistic healing and relaxation. The interior features natural elements, warm lighting, and soft textures that help establish a calm and soothing atmosphere. The decorative wall artwork inspired by nature enhances the sense of tranquility, while indoor plants bring freshness and balance to the space.',
                'image' => 'assets/image/Therapy Space_Aojas.jpeg'
            ],
            // [
            //     'title' => 'Therapy Space',
            //     'content' => 'Private dock, boat lift, swimming platform, and outdoor shower for complete waterfront living.',
            //     'image' => 'assets/image/Therapy Space_Aojas.jpeg',
            //     'reverse' => true
            // ]
        ]
    ],
    
    9 => [
        'title' => 'LUXURY APARTMENT',
        'subtitle' => 'Wellness & Lifestyle',
        'year' => '2024',
        'status' => 'COMPLETED',
        'main_description' => 'Custom-designed wellness space featuring indoor garden, meditation room, and holistic living concept.',
        'sections' => [
            [
                'title' => 'Wellness Architecture',
                'content' => 'Biophilic design with indoor gardens, natural ventilation, and materials that promote health and well-being.',
                'image' => 'assets/image/hospital 2.jpeg'
            ],
            [
                'title' => 'Holistic Interior',
                'content' => 'Interiors designed for wellness with air purification, circadian lighting, and non-toxic materials.',
                'image' => 'assets/image/img1.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Living Wellness',
                'content' => 'Open living space with meditation corner, yoga area, and indoor plants creating a healthy environment.',
                'image' => 'assets/image/img2.jpeg'
            ],
            [
                'title' => 'Healthy Kitchen',
                'content' => 'Kitchen designed for healthy cooking with organic material finishes, herb garden, and filtered water.',
                'image' => 'assets/image/img3.jpeg',
                'reverse' => true
            ],
            [
                'title' => 'Sleep Sanctuary',
                'content' => 'Bedroom with blackout curtains, air purification, and materials that promote deep, restorative sleep.',
                'image' => 'assets/image/img4.jpeg'
            ],
            [
                'title' => 'Wellness Terrace',
                'content' => 'Private terrace with outdoor shower, green wall, and space for meditation and morning yoga.',
                'image' => 'assets/image/img5.jpeg',
                'reverse' => true
            ]
        ]
    ]
];

if (!isset($projects[$project_id])) {
    $project_id = 1;
}

$project = $projects[$project_id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $project['title']; ?> - Fortune Architects</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
  
    <link rel="stylesheet" href="assets/css/style.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        .project-details-page {
            background: #000000;
            min-height: 100vh;
        }
        
        .project-details {
            background: #000000;
            padding: 160px 40px 100px;
            max-width: 1300px;
            margin: 0 auto;
        }
        
        .project-header {
            text-align: center;
            margin-bottom: 80px;
        }
        
        .project-title {
            font-size: 48px;
            color: #d4af37;
            margin-bottom: 15px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .project-subtitle {
            color: #aaaaaa;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 300;
        }
        
        .project-meta {
            color: #cccccc;
            font-size: 16px;
            margin-bottom: 30px;
        }
        
        .project-description {
            color: #cccccc;
            font-size: 20px;
            line-height: 1.8;
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            margin-bottom: 120px;
        }
        
        .detail-row.reverse {
            direction: rtl;
        }
        
        .detail-row.reverse > * {
            direction: ltr;
        }
        
        .detail-img img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 22px;
            box-shadow: 0 25px 60px rgba(212,175,55,0.25);
        }
        
        .detail-content h3 {
            font-size: 28px;
            color: #d4af37;
            margin-bottom: 25px;
            letter-spacing: 2px;
        }
        
        .detail-line {
            width: 70px;
            height: 3px;
            background: linear-gradient(90deg, #b8962e, #d4af37, #f5e6a8);
            margin: 25px 0 30px;
        }
        
        .detail-content p {
            color: #cccccc;
            font-size: 17px;
            line-height: 1.9;
        }
        
        .back-btn-wrap {
            text-align: center;
            margin-top: 80px;
            padding-top: 50px;
            border-top: 1px solid rgba(212,175,55,0.2);
        }
        
        .back-projects-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 38px;
            font-size: 15px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
            color: #d4af37;
            text-decoration: none;
            border-radius: 16px;
            border: 2px solid rgba(212,175,55,0.5);
            background: linear-gradient(145deg, rgba(212,175,55,0.12), rgba(212,175,55,0.04));
            transition: all 0.4s ease;
        }
        
        .back-projects-btn:hover {
            color: #000;
            background: linear-gradient(145deg, #d4af37, #f5e6a8);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.4);
        }
        @media (max-width: 992px) {
            .detail-row {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            
            .detail-row.reverse {
                direction: ltr;
            }
            
            .project-title {
                font-size: 36px;
            }
            
            .detail-img img {
                height: 350px;
            }
        }
        
        @media (max-width: 768px) {
            .project-details {
                padding: 120px 20px 60px;
            }
            
            .project-title {
                font-size: 32px;
            }
            
            .detail-content h3 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body class="project-details-page">

<?php include 'include/header.php'; ?>

<section class="project-details"> 

    <?php foreach ($project['sections'] as $index => $section): ?>
    <div class="detail-row <?php echo isset($section['reverse']) && $section['reverse'] ? 'reverse' : ''; ?>" data-aos="fade-up">
        <div class="detail-content">
            <h3><?php echo $section['title']; ?></h3>
            <div class="detail-line"></div>
            <p><?php echo $section['content']; ?></p>
        </div>
        <div class="detail-img">
            <img src="<?php echo $section['image']; ?>" alt="<?php echo $section['title']; ?>">
        </div>
    </div>
    <?php endforeach; ?>

    <div class="back-btn-wrap" data-aos="fade-up">
        <a href="index.php#projects" class="back-projects-btn">
            <i class="fas fa-arrow-left"></i> Back to Projects
        </a>
    </div>
</section>

<?php include 'include/footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="assets/js/script.js"></script>

<script>
    AOS.init({
        duration: 1000,
        easing: "ease-in-out",
        once: true
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.header');
        if (header) {
            header.style.background = '#000';
            header.style.backdropFilter = 'blur(20px)';
        }
        
        document.title = "<?php echo $project['title']; ?> - Fortune Architects";
    });
</script>

</body>
</html>