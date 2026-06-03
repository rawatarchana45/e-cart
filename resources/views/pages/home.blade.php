@extends('app.app')
@section('content')
    <div class="container">



        <section class="product">
            <div class="product-sidebar">
                <ul>
                    @foreach ($categories as $category)
                        <li>{{ $category->name ?? '' }} </li>
                    @endforeach

                </ul>
            </div>
            <div class="productimage">
                <img src="{{ asset('web/images/productimage.png') }}" alt="">
            </div>
        </section>

        {{--
        <section class="bar">
            <div class="topheading">
                <p>Tody's</p>
            </div>

            <div class="heading">
                <div>
                    <h1>Flash Sales</h1>
                </div>
                <div>
                    <div class="settime">
                        <span>days</span>
                        <span>hours</span>
                        <span>minutes</span>
                        <span>seconds</span>
                    </div>

                    <div class="settime2">
                        <span>03</span>
                        <span>23</span>
                        <span>19</span>
                        <span class="six">56</span>
                    </div>

                </div>
                <div class="sidearrow">
                    <p class="leftarrow">-></p>
                    <p class="rightarrow"><- </p>
                </div>
            </div>

            <div class="sales-parent">
                <div class="saless">

                    <div class="salesimg">
                        <img src="{{ asset('web/images/sim1.png') }}" alt="">
                    </div>
                    <div class="salesdescribtion">
                        <h2>HAVIT HV-G92 Gamepad</h2>
                        <div>
                            <span class="numbervies"> $120</span>
                            <span> $160</span>
                        </div>

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <SPan>(88%)</SPan>
                    </div>
                </div>

                <div class="saless">

                    <div class="salesimg">
                        <img src="{{ asset('web/images/sim2.png') }}" alt="">
                    </div>

                    <div class="salesdescribtion">
                        <h2>AK-900 Wiredkeyborads</h2>
                        <div>
                            <span class="numbervies"> $90</span>
                            <span> $1160</span>

                        </div>

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <SPan>(75%)</SPan>
                    </div>
                </div>


                <div class="saless">
                    <div class="salesnumber">
                        <p></p>
                    </div>
                    <div class="salesimg">
                        <img src="{{ asset('web/images/sim3.png') }}" alt="">
                    </div>
                    <div class="salesdescribtion">
                        <h2>IPS LCD Gaming Moniter</h2>
                        <div>
                            <span class="numbervies"> $370</span>
                            <span> $400</span>
                        </div>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <SPan>(99%)</SPan>
                    </div>

                </div>
                <div class="saless">
                    <div class="salesnumber">
                        <p></p>

                    </div>
                    <div class="salesimg">
                        <img src="{{ asset('web/images/sim4.png') }}" alt="">
                    </div>

                    <div class="salesdescribtion">
                        <h2>S-series Comfort chair</h2>
                        <div>
                            <span class="numbervies"> $370</span>
                            <span> $400</span>
                        </div>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <SPan>(99%)</SPan>

                    </div>
                </div>
            </div>

            <div class="button">
                <button>View All products</button>
            </div>

        </section> --}}

        {{--
        <section class="">
            <div class="topheading">
                <p>categories</p>
            </div>
            <div class="category">
                <div>
                    <h1>Brows By Category</h1>
                </div>
                <div class="categorypera">
                    <p class="leftarrow">-></p>
                    <p class="leftarrow"><-</p>
                </div>
            </div>

            <div class="categoryimg">
                <div>
                    <img src="{{ asset('web/images/phone2.png') }}" alt="">

                </div>
                <div>

                    <img src="{{ asset('web/images/computer3.png') }}" alt="">

                </div>
                <div>
                    <img src="{{ asset('web/images/watch2.png') }}" alt="">

                </div>
                <div>
                    <img src="{{ asset('web/images/camera2.png') }}" alt="">

                </div>
                <div>
                    <img src="{{ asset('web/images/headphone2.png') }}" alt="">

                </div>
                <div>
                    <img src="{{ asset('web/images/gaming.png') }}" alt="">

                </div>
            </div>
    </div>
    </section> --}}


        <div class="const">
            <section>
                <div class="topheading">
                    <p>This month</p>
                </div>
                <div class="categorys">
                    <div>
                        <h1>Best Selling Product</h1>
                    </div>
                    <div>
                        <button>View all</button>
                    </div>
                </div>
                <div class="listimg">
                    @foreach ($products as $product)
                        <div>
                            <div>
                                <img src="{{ asset($product->image ?? '') }}" alt="" width="100%" height="200px">
                            </div>
                            <div>
                                <p>{{ $product->name }}</p>
                                <div>
                                    <span class="clode">{{ $product->price }}</span>
                                    <span>{{ $product->old_price }}</span>
                                </div>

                            </div>
                            <div class="add-cart" style="width: 100%;margin-top:20px">
                                <a href="{{ route('cart.add', $product->uuid) }}" class="add-cart-button"
                                    style="display: block;">Add to cart</a>
                            </div>
                        </div>
                    @endforeach

                </div>
            </section>


            <section class="lastslide">
                <div class="sideimage">
                    <img src="{{ asset('web/images/spicker.png') }}" alt="">
                </div>
                {{-- <div class="divbar">
                <p>1170*500</p>
            </div> --}}
            </section>
            {{--
        <section class="explorproduct">
            <div class="topheading">
                <p>our products</p>
            </div>
            <div class="ourproduct">
                <div>
                    <h1>Exploer Our Products</h1>
                </div>
                <div class="categorypera">
                    <p class="leftarrow">-></p>
                    <p class="rightarrow"><- </p>
                </div>
            </div>

            @foreach ($products as $product)
             <div class="ourimg">
                <div>
                    <div>
                        <img src="" alt="">
                    </div>

                    <div>
                        <p></p>
                    </div>
                    <div class="spantag">
                        <p class="doller">$100$</p>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>(35)</span>

                    </div>

            @endforeach





                </div>
            </div>

            <div>
            </div>

            <button>View All product</button>
    </div>
    </section> --}}

            {{-- </div> --}}


            <div class="contain">


                <section class="arrival">
                    <div class="topheading">
                        <p>Feature</p>
                    </div>
                    <div>
                        <h1>NEW Arrival</h1>
                    </div>

                    <div class="arrivalimg">
                        <img src="{{ asset('web/images/figma.png') }}" alt="">
                    </div>

                </section>

                {{-- <section class="maindiv">
            <div>
                <div>
                    <img src="{{ asset('web/images/service.png') }}" alt="">
                </div>
                <div class="mainlastdiv">
                    <h4>FREE AND FAST DELIVERY</h4>
                    <p>Free delivery for all oders over $140</p>
                </div>
            </div>
            <div>
                <div>
                    <img src="{{ asset('web/images/img.png') }}" alt="">
                </div>
                <div class="mainlastdiv">
                    <h4>FREE AND FAST DELIVERY</h4>
                    <p>Free delivery for all oders over $140</p>
                </div>
            </div>
            <div>
                <div>
                    <img src="{{ asset('web/images/repeet.png') }}" alt="">
                </div>
                <div class="mainlastdiv">
                    <h4>FREE AND FAST DELIVERY</h4>
                    <p>Free delivery for all oders over $140</p>
                </div>
            </div> --}}


                {{-- </section> --}}
            </div>



        </div>
    @endsection
    @section('javascript')
        @if (session()->has('message'))
            <script>
                alert("{{ session()->get('message') }}");
            </script>
        @endif
    @endsection
