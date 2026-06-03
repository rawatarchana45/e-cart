   <section class="compact">
       <div class="login-page">
           <h1>Exclusiv</h1>

       </div>
       <nav>
           <a href="{{ route('pages.home') }}">Home</a>
           <a href="">Contact</a>
           <a href="">About</a>

           @if (!auth()->guard('web')->check())
               <a href="{{ route('auth.register') }}" class="headerlogin">Sign up</a> |
               <a href="{{ route('auth.login') }}" class="headerlogin">login</a>
           @endif

           @if (auth()->guard('web')->check())
               <i class="fa-solid fa-user"></i>
               <a href="{{ route('pages.dashborad') }}" class="dashboard">Dashboard</a>
               |<a href="{{ route('pages.cart') }}">
                   <i class="fa-solid fa-cart-shopping"></i>
               </a>
           @endif

       </nav>
       <div class="input-area">
           <div class="header">
               <input type="text" placeholder="what are you looking for?">
               <span><i class="fa-solid fa-magnifying-glass"></i></span>
           </div>
       </div>


   </section>
   <hr>
