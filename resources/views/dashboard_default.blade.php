  @extends('user.navbar')

  @section('title', 'Dashboard')

  @section('styles')
      <style>
      body {
        font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f8f8;
      }

      /* Navbar */
      nav {
        background-color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 40px;
        box-shadow: 0 4px 5px rgba(34, 30, 30, 0.1);
      }

      nav .logo img {
        height: 100px;
        width: auto;
        object-fit: contain;
      }

      nav .menu {
        display: flex;
        gap: 20px;
        align-items: center;
      }

      nav .menu a {
        color: rgb(12, 12, 12);
        text-decoration: none;
        padding: 14px 8px;
        transition: background 0.3s, color 0.3s;
        font-size: 18px;
      }

      nav .menu a:hover {
        background-color: #ddd;
        color: black;
        border-radius: 4px;
      }

      /* Hero Section */
      .hero {
        background: url({{ asset('images/banner.png') }}) no-repeat center center;
        background-size:cover;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        position: relative;
      }
      .hero::before {
        content: "";
        position: absolute;
        top:0; left:0;
        width:100%; height:100%;
        background: rgba(0,0,0,0.4);
      }
      .hero-content {
        position: relative;
        z-index: 1;  
      }
      .hero-content img {
        position: relative;
        top:0px;
      }
      .hero-content h1 {
        font-size: 50px;
        margin-bottom: 10px;
      }
      .hero-content p {
        font-size: 20px;
        margin-bottom: 20px;
      }
      .hero-content a {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
      }
      .hero-content a:hover {
        background-color: #45a049;
      }

      /* Featured Categories */
      .section {
        position: relative;
        padding: 50px 40px;
        text-align: center;
        
      }
      .section h2 {
        font-size: 32px;
        margin-bottom: 30px;
        color: #333;
      }
      /* slider container */
      .categories-slider {
        display: flex;
        overflow-x: auto;
        scroll-behavior: smooth;
        gap: 20px;
        padding: 20px 0;
      }
      .categories-slider::-webkit-scrollbar {
        display: none;
      }

      /* cards */
      .category-card {
        flex: 0 0 200px; /* fixed width for each card */
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        text-decoration: none;
        color: #333;
        transition: transform 0.3s;
      }
      .category-card:hover {
        transform: translateY(-5px);
      }
      .category-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
      }

      /* buttons */
      .prev, .next {
        position: absolute;
        top: 55%;
        transform: translateY(-50%);
        background-color: rgba(0,0,0,0.5);
        color: white;
        border: none;
        font-size: 30px;
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 50%;
      }
      .prev { left: 10px; }
      .next { right: 10px; }
      .prev:hover, .next:hover {
        background-color: rgba(0,0,0,0.8);
      }
      .categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
      }
      .category-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        text-decoration: none;
        color: #333;
      }
      .category-card:hover {
        transform: translateY(-5px);
      }
      .category-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
      }

      /* Footer */
      footer {
        background-color: #333;
        color: #fff;
        text-align: center;
        padding: 20px;
      }

      /* Responsive */
      @media(max-width:768px){
        .hero-content h1 {
          font-size: 32px;
        }
        .hero-content p {
          font-size: 16px;
        }
        nav {
          flex-direction: column;
          align-items: flex-start;
        }
        nav .menu {
          flex-direction: column;
          width: 100%;
          gap: 10px;
        }
        nav .menu a {
          width: 100%;
          text-align: left;
        }
      }
    </style>
    @endsection 
  @section('content')
          <div id="navbar"></div>
    <!-- Hero Section -->
    <div class="hero">
      <div class="hero-content">
          <!-- <img src="images/360_F_335510693_HY7mLg3ARdLccKoXk3m66NLDpJRJh51p.jpg" alt=""> -->
          <!-- <img src="images/BURGER.jpeg" alt=""> -->
        <h1>Welcome to Our Store</h1>
        <p>Shop the best products at unbeatable prices</p>
        <a href="products.html">Shop Now</a>
      </div>
    </div>

    <!-- Featured Categories Slider -->
  <div class="section">
    <h2>Shop by Categories</h2>

    <!-- Buttons -->
    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>

    <div class="categories-slider" id="categorySlider">
    @foreach ($categories as $category)
      {{-- <a href="{{ route('user.products.byCategory', $category->slug) }}" class="category-card">   --}}
    <a href="#" class="category-card">
          <img src="{{ $category->image ? asset('storage/'.$category->image) : asset('images/default-category.jpg') }}" alt="{{ $category->name }}">
          <h3>{{ $category->name }}</h3>
      </a>
    @endforeach
  </div>

  </div>
  @endsection
  <script>
      const slider = document.getElementById('categorySlider');
      const next = document.querySelector('.next');
      const prev = document.querySelector('.prev');

      next.addEventListener('click', () => {
        slider.scrollBy({ left: 220, behavior: 'smooth' }); // 220px scroll next
      });

      prev.addEventListener('click', () => {
        slider.scrollBy({ left: -220, behavior: 'smooth' }); // 220px scroll back
      });
      </script>