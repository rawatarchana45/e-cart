<div class="sidenav-menu">
  <style>
    /* === Sidebar Overall === */
    .sidenav-menu {
      width: 260px;
      height: 100vh;
      background: linear-gradient(180deg, #111827, #1f2937);
      color: white;
      display: flex;
      flex-direction: column;
      padding-top: 30px;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.3);
      position: fixed;
      top: 0;
      left: 0;
    }

    /* === Logo / Title === */
    .e-com {
      color: #fff;
      font-size: 26px;
      font-weight: 700;
      text-align: center;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 40px;
      position: relative;
    }

    .e-com::after {
      content: "";
      display: block;
      width: 50px;
      height: 3px;
      background-color: #3b82f6;
      margin: 8px auto 0;
      border-radius: 3px;
    }

    /* === Sidebar Menu === */
    .sidebar {
      padding: 15px 25px;
      font-size: 17px;
      font-weight: 500;
      cursor: pointer;
      border-left: 4px solid transparent;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .sidebar a {
      color: inherit;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
    }

    .sidebar:hover {
      background-color: rgba(59, 130, 246, 0.15);
      border-left: 4px solid #3b82f6;
      color: #3b82f6;
    }

    /* === Active State === */
    .sidebar.active {
      background-color: rgba(59, 130, 246, 0.2);
      border-left: 4px solid #3b82f6;
      color: #3b82f6;
    }

    /* === Responsive === */
    @media (max-width: 768px) {
      .sidenav-menu {
        width: 100%;
        height: auto;
        flex-direction: row;
        justify-content: space-around;
        padding: 15px 0;
        position: relative;
      }
      .sidebar {
        padding: 10px;
        border: none;
      }
      .e-com::after {
        display: none;
      }
    }
  </style>

  <section>
    <div>
      <span class="e-com">Ecommerce</span>
    </div>

    <div class="sidebar active">
      <a href="{{route('categories.index')}}"> Categories</a>
    </div>

    <div class="sidebar">
      <a href="{{route('products.index')}}"> Products</a>
    </div>

    <div class="sidebar">
      <a href="{{route('user')}}"> Users</a>
    </div>

    <div class="sidebar">
      <a href="{{route('admin.order')}}"> Orders</a>
    </div>

  </section>
</div>
