<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>GSB SEVA SAMITI</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('slider/icon.png') }}" type="image/png">
    <link href="{{ asset('asset/css/style.css') }}" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>

    </style>
</head>

<body>

    <!-- Fixed Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
        <div class="container">

            @if ($errors->any() || session('success'))
            <div id="overlay" style="
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        pointer-events: none; /* Clicks pass through */
    ">
                <div style="
            padding: 25px 40px;
            font-weight: bold;
            font-size: 22px;
            color: #222;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 90%;
            pointer-events: auto;
            user-select: none;
            overflow-y: auto;
            max-height: 70vh;
        ">
                    @if ($errors->any())
                    <ul style="list-style:none; padding:0; margin:0;">
                        @foreach ($errors->all() as $error)
                        <li style="color: red; margin-bottom: 5px;">&#x26A0; {{ $error }}</li>
                        @endforeach
                    </ul>
                    @endif

                    @if(session('success'))
                    <p style="color: green; margin-top: 10px;">&#x2714; {{ session('success') }}</p>
                    @endif
                </div>
            </div>

            <script>
            setTimeout(() => {
                const overlay = document.getElementById('overlay');
                if (overlay) overlay.remove();
            }, 5000);
            </script>
            @endif




            <a class="navbar-brand" href="#">
                <img src="{{ asset('slider/icon.png') }}" alt="GSB Seva Samiti Logo" style="height: 40px;" />
                <span class="ms-2 fw-bold text-primary">GSB SEVA SAMITI</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active text-warning" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#events">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item">
                        <a class="nav-link openModalBtn" href="#" data-bs-toggle="modal" data-bs-target="#donationModal"
                            data-title="Donation" data-status="1">Donation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link openModalBtn" href="#" data-bs-toggle="modal" data-bs-target="#donationModal"
                            data-title="Membership" data-status="2">Membership</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Slider -->



    <section id="hero">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($sliders as $key => $slider)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <div style="width: 100%; max-height: 400px; overflow: hidden;">
                        <img src="{{ $slider->image }}" alt="{{ $slider->title ?? 'Slider Image' }}"
                            style="width: 100%; height: auto;" />
                    </div>

                    <div class="carousel-caption d-none d-md-block">
                        <h5 class="text-warning fw-bold">{{ $slider->title ?? '' }}</h5>
                        <p class="texts">{{ $slider->description ?? '' }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- apply section -->
   <section style="padding: 20px; background:#f5f5f5;">
  <div style="display: flex; justify-content: space-between; align-items: center;">
    
    <!-- Smooth Continuous Scrolling Text -->
  <div style="flex:1; overflow: hidden; margin-right:10px; background: blue; border-radius: 5px; padding: 10px;">
  <div style="display: inline-block; white-space: nowrap; animation: scrollText 45S linear infinite;">
    <span style="color: white; padding-right: 50px;">
     <b> Our organization regularly conducts skill development programs. Currently, the following skill programs are ongoing: {{ $skillList }}</b>
    </span>
    <span style="color: white; padding-right: 50px;">
     <b> Our organization regularly conducts skill development programs. Currently, the following skill programs are ongoing: {{ $skillList }}</b>
    </span>
  </div>
</div>

<style>
@keyframes scrollText {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
</style>

    <!-- Apply Now Button -->
    <a href="{{route('registration')}}" style="background:#007bff; color:#fff; padding:10px 20px; border-radius:5px; font-weight:bold; margin-top:0px; text-decoration:none; display:inline-block;">
      Apply Now
    </a>

  </div>
</section>

<!-- Scroll Animation CSS -->
<style>
@keyframes scrollText {
  0%   { transform: translateX(0%); }
  100% { transform: translateX(-50%); }
}
</style>



        <!-- apply section -->

<!-- Button to Open Modal -->

<!-- Modal -->











        <section class="media-section py-4" id="media" style="font-family: Georgia !important;">
            <div class="container">
                <h3 class="text-center mb-4"><span class="ms-2 fw-bold text-primary">Media</span></h3>
                <div class="row">
                    @foreach($media as $item)
                    <div class="col-md-4 mb-3 gallery-item text-center">
                        <h6 class="mb-2 fw-bold text-primary">{{ $item->title }}</h6>
                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="img-fluid rounded gallery-img"
                            style="cursor: pointer;" />
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Lightbox Modal -->
            <div id="lightboxModal" class="lightbox-modal" style="display: none;">
                <span class="close-lightbox" onclick="closeLightbox()">&times;</span>
                <img class="lightbox-content" id="lightboxImage">
            </div>
        </section>

        <!-- Styles for Lightbox -->
        <style>
        .gallery-img {
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
            border: 1px solid #007bff;
            /* Bootstrap primary blue color */
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.3);
        }

        .lightbox-modal {
            position: fixed;
            z-index: 1050;
            padding-top: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 80vh;
            border-radius: 10px;
        }

        .close-lightbox {
            position: absolute;
            top: 15px;
            right: 30px;
            color: white;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1100;
        }
        </style>

        <!-- Script to handle Lightbox -->
        <script>
        function openLightbox(src) {
            const modal = document.getElementById('lightboxModal');
            const lightboxImg = document.getElementById('lightboxImage');
            lightboxImg.src = src;
            modal.style.display = "flex";
        }

        function closeLightbox() {
            document.getElementById('lightboxModal').style.display = "none";
        }

        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('.gallery-img');
            images.forEach(img => {
                img.addEventListener('click', () => {
                    openLightbox(img.src);
                });
            });
        });
        </script>
    </section>





    <main id="main">
        <!-- ======= About Section ======= -->
        <section id="about" class="front-page-section"
            style="margin-bottom: 0; padding-bottom: 0; margin-top:20px; padding-top: 0;">
            <div class="container" style="padding-top: 0; padding-bottom: 0;">
                <div class="row align-items-center">

                    <!-- Left side: About text -->
                    <div class="col-md-6 mb-2">
                        <div class="p-3 bg-white h-100">
                            <h3 class="mb-3 heading">About</h3>
                            <p class="texts">
                                Registered as society act 1860 non-profit NGO on 20-08-2019. Its main objective is to
                                provide contribution in the field of rural development, education, skill development
                                program for unprivileged women. Promotion of all schemes of women, child development,
                                child labour education, governance-development in the field of agriculture, environment,
                                health and provide vocational training to the youth and to promote employment.
                                <br><br>
                                The work of the society was held at Jogiyabari, Forest Office Road, Mirzapur, this
                                financial year.
                            </p>
                        </div>
                    </div>
                    <!-- Right side: Just image and text (no card) -->
                    <div class="col-md-6 mb-4 text-center">
                        <img src="{{ asset('slider/athor1.png') }}" alt="About Image" class="img-fluid mb-1"
                            style="max-height: 400px; width: 100%; object-fit: contain;">
                        <p class="texts" class="fw-bold text-primary mb-0">AUTHOR<br>FARIHA KHAN</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="mission" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top: 0; padding-bottom: 0;">
                <div class="row">
                    <div class="col-12 mb-1">
                        <h3 class="mb-1 heading">OUR VISION </h3>
                        <p class="texts">
                            The our vision of GSB SEVA SAMITI is to create a society where every person has access to
                            essential resources, education, skill development, food, clothing, animal welfare,
                            healthcare and collective development. We envisioning a community that is empowered,
                            inclusive and sustainable, where poverty ,injustice and inequality are reduced through
                            targeted interventions and systemic change .The society aims to faster a society where
                            everyone can achieve a better future.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="mission" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top: 0; padding-bottom: 0;">
                <div class="row">
                    <div class="col-12 mb-1">
                        <h3 class="mb-1 heading">OUR MISSION</h3>
                        <p class="texts">
                            The our mission of GSB SEVA SAMITI is to empower marginalized communities by implementing
                            holistic programs that meet their immediate needs while promoting long - term development
                            and self -reliance. We aim to achieve this through community Engagement, capacity building,
                            advocacy and strategic partnership. Our mission is driven by a commitment to social justice,
                            equity and the belief that positive change can be achieved through concerted efforts and an
                            inclusive approach.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="mission" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top:10px;">
                <div class="row">
                    <div class="col-12 mb-1">
                        <h3 class="mb-1" style="font-family: Georgia; color: #0d6efd; font-size: 22px;">
                            OBJECTIVE OF THE ORGANIZATION
                        </h3>
                        <ul>
                            <li style="font-family: Georgia;">
                                <strong style="color: #0d6efd;">Economic empowerment:</strong>
                                To help women achieve economic independence by providing access to entrepreneurship
                                platforms and vocational training.
                            </li>
                            <li style="font-family: Georgia;">
                                <strong style="color: #0d6efd;">Legal awareness:</strong>
                                To help women become aware of their legal rights and provide legal aid.
                            </li>
                            <li style="font-family: Georgia;">
                                <strong style="color: #0d6efd;">Education:</strong>
                                To provide access to quality education, establish schools in underserved areas.
                            </li>
                            <li style="font-family: Georgia;">
                                <strong style="color: #0d6efd;">Gender equality:</strong>
                                Work to reduce inequality between women and men and shape global policy frameworks on
                                gender equality.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>

        <section id="objective" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top: 10px;">
                <div class="col-12 mb-1">
                    <h3 class="mb-1" style="font-family: Georgia; color: #0d6efd; font-size: 22px;">
                        OBJECTIVE OF GSB SEVA SAMITI
                    </h3>
                    <ul>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Educational opportunities:</strong>
                            To provide educational opportunities and resources to individuals, especially those who do
                            not have easy access to formal education.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Economic empowerment:</strong>
                            To help women achieve economic independence by providing access to entrepreneurship
                            platforms and vocational training.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Legal awareness:</strong>
                            To help women become aware of their legal rights and provide legal aid.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Education:</strong>
                            To provide access to quality education, establish schools in underserved areas.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Gender equality:</strong>
                            Work to reduce inequality between women and men and shape global policy frameworks on gender
                            equality.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Protection from violence:</strong>
                            To protect women from domestic violence, dowry, and child marriage.
                        </li>
                        <li style="font-family: Georgia;">
                            <strong style="color: #0d6efd;">Self-awareness:</strong>
                            To run self-awareness programs to help women understand and develop themselves.
                        </li>
                    </ul>
                </div>

            </div>
        </section>


        <section id="sanitation-awareness" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top:10px;">
                <div class="row">
                    <div class="col-12 mb-1">
                        <h3 class="mb-1" style="font-family: Georgia; color: #0d6efd; font-size: 22px;">
                            SANITATION AND DO NOT USE POLYTHENE BAGS AWARENESS PROGRAM
                        </h3>
                        <p style="font-family: Georgia;">
                            The sanitation awareness program by the society is a comprehensive initiative planned to
                            raise awareness
                            and educate about proper sanitation and hygiene practices within the communities. The
                            program focuses
                            on providing knowledge about the importance of clean water, proper waste management,
                            personal hygiene,
                            and prevention. Through targeted education campaigns, community workshops, and practical
                            demonstrations,
                            the program aims to empower individuals and communities to adopt and maintain healthy
                            hygiene habits for
                            improved public health and well-being.
                        </p>
                        <p style="font-family: Georgia;">
                            Our society also spreads awareness about the harmful effects of polythene bags. They are
                            harmful to the
                            environment and wildlife and can cause health issues for humans.
                        </p>
                        <ul style="font-family: Georgia;">
                            <li><strong style="color: #0d6efd;">Pollution:</strong> Polythene bags are non-biodegradable
                                and can remain in the environment for a long time. They can also release harmful
                                chemicals during production.</li>
                            <li><strong style="color: #0d6efd;">Wildlife:</strong> Birds, fish, sea turtles, and marine
                                mammals can mistake plastic bags for food, which can be toxic to them.</li>
                            <li><strong style="color: #0d6efd;">Soil:</strong> Polythene bags can alter the texture of
                                soil and make it infertile.</li>
                            <li><strong style="color: #0d6efd;">Health:</strong> Polythene bags can enter the food chain
                                and cause health issues for living organisms. They can remain in the digestive systems
                                of organisms if consumed.</li>
                            <li><strong style="color: #0d6efd;">Green house:</strong> The raw materials used to make
                                plastic are not renewable, and their extraction and production emit greenhouse gases.
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </section>

        <style>
        .image-wrapper {
            width: 100%;
            aspect-ratio: 1 / 1;
            /* Square container (equal height and width) */
            overflow: hidden;
            border-radius: 10px;
            position: relative;
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Crop the image to fit */
            display: block;
        }
        </style>
        <!-- dynamic program -->
        <section id="programs" class="front-page-section">
            <div class="container" style="padding-top: 10px;">
                <div class="row">
                    @if (!empty($groupedPrograms))
                    @foreach ($groupedPrograms as $program)
                    <div class="col-12 mb-4">
                        <h3 class="mb-2 heading">{{ $program['title'] ?? '' }}</h3>
                        <p class="texts">{{ $program['explanation'] ?? '' }}</p>

                        @php
                        $images = $program['images'] ?? [];
                        $imageCount = count($images);
                        $justifyClass = ($imageCount <= 2) ? 'justify-content-center' : '' ; @endphp <div
                            class="row {{ $justifyClass }}">
                            @foreach ($images as $image)
                            <div class="col-md-4 mb-3 gallery-item text-center">
                                <div class="image-wrapper">
                                    <img src="{{ $image['image_path'] ?? '' }}" alt="{{ $program['title'] ?? 'Image' }}"
                                        class="gallery-img">
                                </div>
                            </div>
                            @endforeach
                    </div>
                </div>
                @endforeach
                @else
                <div class="col-12 text-center">
                    <p>No programs found.</p>
                </div>
                @endif
            </div>
            </div>
        </section>
        <!-- dynamic program -->


        <section id="events" class="front-page-section"
            style="margin-top: 0; padding-top: 0; margin-bottom: 0; padding-bottom: 0;">
            <div class="container" style="padding-top: 10px;">
                <div class="row">
                    <div class="col-12 mb-3 text-center">
                        <h3 class="mb-2 heading">SKILL DEVELOPMENT PROGRAM FOR WOMEN</h3>
                        <p class="texts">
                            Our society offers a variety of programs for women, including long-term and short-term skill
                            development training, as well as recognition of prior learning.
                        </p>
                    </div>
                </div>

                <div class="scroll-gallery">
                    <div class="gallery-track d-flex">
                        {{-- Repeat enough images to cover >2x screen width --}}
                        @for ($i = 0; $i < 2; $i++) <div class="gallery-img-wrapper">
                            <img src="{{ asset('program/image33.jpeg') }}" alt="Skill Training 1">
                    </div>
                    <div class="gallery-img-wrapper">
                        <img src="{{ asset('program/image34.jpeg') }}" alt="Skill Training 2">
                    </div>
                    <div class="gallery-img-wrapper">
                        <img src="{{ asset('program/image36.jpeg') }}" alt="Skill Training 3">
                    </div>
                    <div class="gallery-img-wrapper">
                        <img src="{{ asset('program/image37.jpeg') }}" alt="Skill Training 4">
                    </div>
                    <div class="gallery-img-wrapper">
                        <img src="{{ asset('program/image.jpeg') }}" alt="Skill Training 5">
                    </div>
                    @endfor
                </div>
            </div>
            </div>
        </section>





        <section id="gallery" class="container py-4 text-center">

            <h4 class="mb-3 text-primary" style="font-weight: 600; font-size:30px; font-family:Georgia;">GSB SEVA SAMITI
                GALLERY</h4>
            <!-- Filter buttons -->
            <div class="d-flex justify-content-center mb-4 flex-wrap gap-2">
                <button class="btn btn-primary filter-btn active" data-filter="all">All</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="free-education">Free Education</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="sewing">Sewing Machine
                    Distribution</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="yoga">Yoga Awareness</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="beti-bachao">Beti Bachao, Beti
                    Padhao</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="disease">Disease Awareness
                    Program</button>
            </div>

            <!-- Gallery images -->
            <div class="row" id="galleryImages">
                <!-- Free Education -->
                <div class="col-md-4 mb-3 gallery-item" data-category="free-education">
                    <img src="{{ asset('program/image37.jpeg') }}" alt="Free Education 1"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="free-education">
                    <img src="{{ asset('program/image29.jpeg') }}" alt="Free Education 2"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="free-education">
                    <img src="{{ asset('program/image42.jpeg') }}" alt="Free Education 3"
                        class="img-fluid rounded gallery-img" />
                </div>

                <!-- Sewing Machine Distribution -->
                <div class="col-md-4 mb-3 gallery-item" data-category="sewing">
                    <img src="{{ asset('program/sli1.jpeg') }}" alt="Sewing Machine 1"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="sewing">
                    <img src="{{ asset('program/sli2.jpeg') }}" alt="Sewing Machine 2"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="sewing">
                    <img src="{{ asset('program/sli3.jpeg') }}" alt="Sewing Machine 3"
                        class="img-fluid rounded gallery-img" />
                </div>

                <!-- Yoga Awareness -->
                <div class="col-md-4 mb-3 gallery-item" data-category="yoga">
                    <img src="{{ asset('program/yoga1.jpeg') }}" alt="Yoga 1" class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="yoga">
                    <img src="{{ asset('program/yoga2.jpeg') }}" alt="Yoga 2" class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="yoga">
                    <img src="{{ asset('program/yoga3.png') }}" alt="Yoga 3" class="img-fluid rounded gallery-img" />
                </div>

                <!-- Beti Bachao, Beti Padhao -->
                <div class="col-md-4 mb-3 gallery-item" data-category="beti-bachao">
                    <img src="{{ asset('program/beti1.jpeg') }}" alt="Beti Bachao 1"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="beti-bachao">
                    <img src="{{ asset('program/beti2.jpeg') }}" alt="Beti Bachao 2"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="beti-bachao">
                    <img src="{{ asset('program/beti3.jpeg') }}" alt="Beti Bachao 3"
                        class="img-fluid rounded gallery-img" />
                </div>

                <!-- Disease Awareness Program -->
                <div class="col-md-4 mb-3 gallery-item" data-category="disease">
                    <img src="{{ asset('program/disease11.jpeg') }}" alt="Disease 1"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="disease">
                    <img src="{{ asset('program/disease12.jpeg') }}" alt="Disease 2"
                        class="img-fluid rounded gallery-img" />
                </div>
                <div class="col-md-4 mb-3 gallery-item" data-category="disease">
                    <img src="{{ asset('program/disease13.jpeg') }}" alt="Disease 3"
                        class="img-fluid rounded gallery-img" />
                </div>
            </div>
        </section>

        <style>
        .gallery-item {
            position: relative;
            overflow: hidden;
            height: 250px;
            /* fixed height for consistency */
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* makes sure the image fills the box neatly */
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .gallery-img:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .gallery-item {
                height: 200px;
            }
        }

        @media (max-width: 480px) {
            .gallery-item {
                height: 160px;
            }
        }
        </style>


        <script>
        // JS for filter buttons
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                filterButtons.forEach(btn => {
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-outline-primary');
                    btn.classList.remove('active');
                });

                // Add active class to clicked button
                button.classList.add('btn-primary');
                button.classList.remove('btn-outline-primary');
                button.classList.add('active');

                const filter = button.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filter === 'all') {
                        item.style.display = 'block';
                    } else {
                        if (item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    }
                });
            });
        });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>





        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact" style="padding: 30px 0; font-family: Georgia;">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Column - Social Icons -->
                    <div class="col-sm-6 text-center text-sm-start mb-4 mb-sm-0">
                        <h4 class="mb-3 text-primary" style="font-weight: 600;">Follow Us</h4>
                        <div class="d-flex gap-4 fs-3 justify-content-center justify-content-sm-start mb-2">
                            <a href="https://www.facebook.com/profile.php?id=100007469025039&mibextid=ZbWKwL"
                                target="_blank" style="color: #3b5998; transition: color 0.3s;"
                                onmouseover="this.style.color='#2d4373'" onmouseout="this.style.color='#3b5998'">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://www.instagram.com/gsb_seva_samiti/profilecard/?igsh=dHU2aWpiMDRlN3py"
                                target="_blank" style="color: #e4405f; transition: color 0.3s;"
                                onmouseover="this.style.color='#c13584'" onmouseout="this.style.color='#e4405f'">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="#" style="color: #0d6efd; transition: color 0.3s;"
                                onmouseover="this.style.color='#084298'" onmouseout="this.style.color='#0d6efd'">
                                <i class="bi bi-globe"></i>
                            </a>
                        </div>
                        <p style="font-family: Georgia; color:rgb(0, 7, 16); font-weight: 600; margin-bottom: 0;">
                            Ghurahupatti, Jogiyabari Forest Office Road,<br>
                            Mirzapur, Uttar Pradesh (231001)<br>
                            Mobile: 8707231388, 7388323796<br>
                            Email: <a href="mailto:Gsbssmirzapur@gmail.com"
                                style="color: #0d6efd;">Gsbssmirzapur@gmail.com</a>
                        </p>
                    </div>


                    <!-- Right Column - Contact Form -->
                    <div class="col-md-6">
                        <h4 class="mb-3 text-primary" style="font-weight: 600;">Contact Form</h4>
                        <form action="{{ route('contact.submit') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="name" class="form-label" style="font-weight: 500;">Name</label>
                                <input type="text"
                                    class="form-control form-control-sm @error('name') is-invalid @enderror" id="name"
                                    name="name" value="{{ old('name') }}">
                                @error('name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="email" class="form-label" style="font-weight: 500;">Email</label>
                                <input type="email"
                                    class="form-control form-control-sm @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}">
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="mobile" class="form-label" style="font-weight: 500;">Mobile</label>
                                <input type="text"
                                    class="form-control form-control-sm @error('mobile') is-invalid @enderror"
                                    id="mobile" name="mobile" value="{{ old('mobile') }}">
                                @error('mobile')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="feedback" class="form-label"
                                    style="font-weight: 500;">Message/Feedback</label>
                                <textarea class="form-control form-control-sm @error('feedback') is-invalid @enderror"
                                    id="feedback" name="feedback" rows="3">{{ old('feedback') }}</textarea>
                                @error('feedback')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm px-4">Send</button>
                        </form>
                    </div>


                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <div class="modal fade" id="donationModal" tabindex="-1" aria-labelledby="donationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title" id="donationModalLabel">Donate or Become a Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{route('donation')}}" enctype="multipart/form-data">
                    @csrf
                    <!-- @csrf (if using Laravel) -->
                    <div class="modal-body text-center">
                        <div class="mb-3">
                            <img src="{{ asset('adminQR/admin.jpg') }}" alt="QR Code"
                                style="max-width:100%; height: auto;">
                        </div>



                        <div class="mb-3 text-start">
                            <label for="paymentScreenshot" class="form-label">Payment Screenshot</label>
                            <input type="file" class="form-control" id="paymentScreenshot" name="screenshort" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label for="nameInput" class="form-label">Name</label>
                            <input type="text" class="form-control" id="nameInput" name="name" placeholder="Your Name"
                                required>
                            <input type="hidden" name="status" id="modalStatus">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="mobileInput" class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="mobileInput" name="mobile"
                                placeholder="Mobile Number" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="sevaType" class="form-label">Seva</label>
                            <select class="form-select" id="sevaType" name="seva" required>
                                <option selected disabled>Select Seva</option>
                                <option value="betiBachao">Poors Education Help</option>
                                <option value="poorGirlMarriage">Poor Girl Marriage Help</option>
                                <option value="bloodDonation">Blood Donation Help</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="amountInput" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="amountInput" name="amount"
                                placeholder="Donation Amount" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Donation Modal -->
    <footer id="footer" style="background-color: #0d6efd; color: white; padding: 40px 0; font-family: Georgia;">
        <div class="container">
            <div class="row gy-4 justify-content-center">

                <!-- About & Social Media Section -->
                <div class="col-md-6 text-center text-md-start">
                    <h3>GSB SEVA SAMITI</h3>
                    <p>
                        Dedicated to community service and welfare through education, health, and social awareness
                        programs.
                    </p>
                    <div class="social-links mt-3">
                        <a href="https://twitter.com" target="_blank" aria-label="Twitter" class="social-icon twitter">
                            <i class="bx bxl-twitter"></i>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=100007469025039&mibextid=ZbWKwL"
                            target="_blank" aria-label="Facebook" class="social-icon facebook">
                            <i class="bx bxl-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/gsb_seva_samiti/profilecard/?igsh=dHU2aWpiMDRlN3py"
                            target="_blank" aria-label="Instagram" class="social-icon instagram">
                            <i class="bx bxl-instagram"></i>
                        </a>
                        <a href="#" aria-label="Skype" class="social-icon skype">
                            <i class="bx bxl-skype"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="social-icon linkedin">
                            <i class="bx bxl-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Follow Us Social Icons -->
                <div class="col-md-4 text-center text-md-start">
                    <h4 class="text-light mb-3" style="font-weight: 600;">My Social Media</h4>
                    <div class="d-flex gap-4 fs-3 justify-content-center justify-content-md-start mb-3">
                        <a href="https://www.facebook.com/profile.php?id=100007469025039&mibextid=ZbWKwL"
                            target="_blank" class="social-icon facebook" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/gsb_seva_samiti/profilecard/?igsh=dHU2aWpiMDRlN3py"
                            target="_blank" class="social-icon instagram" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-icon globe" aria-label="Website">
                            <i class="bi bi-globe"></i>
                        </a>
                    </div>
                </div>

            </div>

            <hr style="border-color: rgba(255, 255, 255, 0.2);" />

            <div class="text-center" style="font-size: 0.9rem;">
                &copy; <strong>GSB SEVA SAMITI</strong>. All Rights Reserved.
                <br />
                Developed by
                <a href="https://bootstrapmade.com/" target="_blank" style="color: #ffc107; text-decoration: none;">GSB
                    SEVA SAMITI</a>
            </div>
        </div>
    </footer>


    <script>
    document.querySelectorAll('.openModalBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            const title = this.getAttribute('data-title');
            const status = this.getAttribute('data-status');

            // Update modal title
            document.getElementById('donationModalLabel').innerText = title;

            // Set hidden input value
            document.getElementById('modalStatus').value = status;
        });
    });
    </script>
    <!-- Bootstrap Bundle JS -->


</body>

</html>