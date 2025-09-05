<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Landing Page</title>
    <link rel="stylesheet" href="main.css" />
    
  </head>
  <body>
    <section>
      <div class="container">
        <header>
          <a href="#"  class="logo">Fresh Fruit Store</a>
          <div class="ul">
          <ul>
            <li style="--clr:#00ade1">
              <a href="3index.html" data-text="home">Home</a>
            </li>
            <li style="--clr:#ff6492">
              <a href="3index.html" data-text="about">About</a>
            </li>
            <li style="--clr:#ffdd1c">
              <a href="3index.html" data-text="project">Project</a>
            </li>
            <li style="--clr:#dc00d4">
              <a href="4index.html" data-text="contect">Contact</a>
            </li>
          </ul>
          </div>
        </header>
        <div class="content">
          <h2>Hello ! This is my Fruit Shop</h2>
          <h4>we test for create an smalles website<h4>
            <button class="login-btn rey">Click here to buy Fruit</button> 
        </div>
        <div class="card">
            <img src="fruit-and-vegetables.jpg">
            <div class="card__content">
              <p class="card__title">Card Title
              </p><p class="card__description">Fresh Harvest Selection

Indulge in our vibrant assortment of fresh, organic fruits, handpicked to deliver exquisite taste and unbeatable quality. Whether you're craving juicy oranges, crisp apples, or sweet berries, our selection promises to satisfy. Taste the difference of farm-fresh produce today!
          </div>
        <ul class="icon">
          <li>
            <a href="#"><img src="instagram (1).png" /></a>
          </li>
          <li>
            <a href="#"><img src="fb.png "/></a>
          </li>
          <li>
            <a href="#"><img src="tik-tok.png" /></a>
          </li>
        </ul>
        <div class="notes"></div>
      </div>
    </section>

<div class="blur-bg-overlay"></div>
<div class="form-popup">
<span class="close-btn material-symbols-rounded">close</span>
<div class="form-box login">
    <div class="form-details">
        <h2>Welcome Back</h2>
        <p>Please log in using your personal information to stay connected with us.</p>
    </div>
    <div class="form-content">
        <h2>LOGIN</h2>
        <form action="body.html" method="get">
            <div class="input-field">
                <input type="text" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="password" required>
                <label>Password</label>
            </div>
            <a href="#" class="forgot-pass-link">Forgot password?</a>
            <button type="submit">Log In</button>
        </form>
        <div class="bottom-link">
            Don't have an account?
            <a href="#" id="signup-link">Signup</a>
        </div>
    </div>
</div>
<div class="form-box signup">
    <div class="form-details">
        <h2>Create Account</h2>
        <p>To become a part of our community, please sign up using your personal information.</p>
    </div>
    <div class="form-content">
        <h2>SIGNUP</h2>
        <form action="#">
            <div class="input-field">
                <input type="text" required>
                <label>Enter your email</label>
            </div>
            <div class="input-field">
                <input type="password" required>
                <label>Create password</label>
            </div>
            <div class="policy-text">
                <input type="checkbox" id="policy">
                <label for="policy">
                    I agree the
                    <a href="#" class="option">Terms & Conditions</a>
                </label>
            </div>
            <button type="submit">Sign Up</button>
        </form>
        <div class="bottom-link">
            Already have an account? 
            <a href="#" id="login-link">Login</a>
        </div>
    </div>
    </div>
    </div>
    <script src="main.js"></script>
    </body>

  
</html>