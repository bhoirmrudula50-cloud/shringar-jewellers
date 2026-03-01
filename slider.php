<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shringar Slider</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    .swiper {
      width: 100%;
      height: 95vh;
    }
    .swiper-slide {
      background-size: cover;
      background-position: center;
      position: relative;
    }
    .overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);
    }
    .slide-content {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      opacity: 0;
      color: #fff;
    }
    .slide-content.animate {
      animation: fadeUp 1s forwards;
    }
    .slide-content h1 {
      font-size: 4rem;
      margin: 0 0 1rem;
      font-family: 'Cinzel', serif;
      letter-spacing: 2px;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
      background: linear-gradient(to right, gold, #f7c544);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .slide-content p {
      font-size: 1.4rem;
      margin-bottom: 2rem;
      font-family: 'Playfair Display', serif;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.6);
    }
    .slide-content a {
      padding: 14px 40px;
      background: gold;
      color: #111;
      text-decoration: none;
      border-radius: 50px;
      font-weight: bold;
      font-family: 'Cinzel', serif;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .slide-content a:hover {
      background: #ffd700;
      transform: translateY(-2px);
    }
    @keyframes fadeUp {
      from {opacity: 0; transform: translate(-50%, -40%);}
      to {opacity: 1; transform: translate(-50%, -50%);}
    }
    .swiper-button-next, .swiper-button-prev {
      color: gold;
      width: 50px;
      height: 50px;
    }
    .swiper-button-next:after, .swiper-button-prev:after {
      font-size: 22px;
    }
    .swiper-pagination-bullet {
      background: gold;
      opacity: 0.8;
    }
    .swiper-pagination-bullet-active {
      background: #fff;
      width: 12px;
      height: 12px;
    }
  </style>
</head>
<body>

<div class="swiper">
  <div class="swiper-wrapper">

    <div class="swiper-slide" style="background-image: url('https://img.freepik.com/premium-photo/meenakari-jewelry-isolated-transparent-background_842983-12820.jpg');">
      <div class="overlay"></div>
      <div class="slide-content">
        <h1>Exquisite Collections</h1>
        <p>Celebrate your beauty with Shringar Jewels</p>
        <a href="categories.php">shop Now</a>
      </div>
    </div>

    <div class="swiper-slide" style="background-image: url('https://img.freepik.com/premium-photo/delicate-craftsmanship-jeweler-s-precision-tools-used-create-exquisite-jewelry_1044970-1615.jpg');">
      <div class="overlay"></div>
      <div class="slide-content">
        <h1>Timeless Craftsmanship</h1>
        <p>Where tradition meets modern elegance</p>
        <a href="about.php">Our Story</a>
      </div>
    </div>

    <div class="swiper-slide" style="background-image: url('https://www.krishnajewellers.com/blog/wp-content/uploads/2021/10/3.jpg');">
      <div class="overlay"></div>
      <div class="slide-content">
        <h1>Bridal Jewels</h1>
        <p>Make your special day truly radiant</p>
        <a href="contact.php">Book an Appointment</a>
      </div>
    </div>

  </div>
  <div class="swiper-pagination"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper('.swiper', {
    effect: 'fade',
    loop: true,
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    on: {
      slideChangeTransitionStart: function () {
        document.querySelectorAll('.slide-content').forEach(content => {
          content.classList.remove('animate');
        });
      },
      slideChangeTransitionEnd: function () {
        const activeSlide = document.querySelector('.swiper-slide-active .slide-content');
        activeSlide.classList.add('animate');
      },
    },
  });

  window.onload = () => {
    const firstContent = document.querySelector('.swiper-slide-active .slide-content');
    firstContent.classList.add('animate');
  };
</script>
</body>
</html>
