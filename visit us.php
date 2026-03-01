<?php include 'header.php'; ?>

<section style="padding: 60px 30px; max-width: 1200px; margin: auto; font-family: 'Poppins', sans-serif;">
  <h2 style="text-align: center; font-size: 42px; margin-bottom: 30px; color: #333;">Visit Our Store</h2>
  <p style="text-align: center; font-size: 18px; color: #666; max-width: 800px; margin: 0 auto 50px;">
    Discover our exclusive in-store collection and experience premium service in a beautiful setting. 
    Come visit us and find your perfect piece!
  </p>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
    <!-- Store Image 1 -->
    <div style="overflow: hidden; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
      <img src="https://mir-s3-cdn-cf.behance.net/project_modules/1400_opt_1/8fa07b8721327.5e20690507ce3.jpeg" alt="Store Interior" style="width: 100%; height: 250px; object-fit: cover;">
    </div>

    <!-- Store Image 2 -->
    <div style="overflow: hidden; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
      <img src="https://i.pinimg.com/originals/3d/86/6e/3d866ef771f4dc8aae7053e018bc00c6.jpg" alt="Store Display" style="width: 100%; height: 250px; object-fit: cover;">
    </div>

    <!-- Store Details -->
    <div style="grid-column: span 2; background: #fdf8f2; padding: 40px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
      <h3 style="font-size: 28px; margin-bottom: 20px; color: #333;">Store Details</h3>
      <p style="font-size: 16px; color: #555; margin-bottom: 10px;"><strong>Address:</strong> 215 Jewel Street, Mumbai City, Maharashtra, India</p>
      <p style="font-size: 16px; color: #555; margin-bottom: 10px;"><strong>Phone:</strong> +91 98765 43210</p>
      <p style="font-size: 16px; color: #555; margin-bottom: 20px;"><strong>Opening Hours:</strong> Mon - Sat: 10:00 AM - 8:00 PM</p>
      <a href="contact.php" style="display: inline-block; background: #d4af37; color: #fff; text-decoration: none; padding: 12px 30px; border-radius: 50px; font-weight: 500; transition: background 0.3s;">Contact Us</a>
    </div>
  </div>

  <!-- Google Map -->
  <div style="margin-top: 50px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.759684513901!2d72.87765581535228!3d19.076095287095846!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c90c5c67461f%3A0xf0a5e372a0d2063a!2sDiamond%20Market!5e0!3m2!1sen!2sin!4v1600000000000!5m2!1sen!2sin" 
      width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
  </div>
</section>

<?php include 'footer.php'; ?>