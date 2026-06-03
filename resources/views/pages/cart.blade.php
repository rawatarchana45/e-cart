@extends('app.app')
@section('css')
    <style>
        .cart {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .carttable {
            /* height: 200px; */
            width: 100% important;
            border: 1px solid;
            flex-grow: 1;
        }

        .carttable {

            border-collapse: collapse;

            font-family: Arial, sans-serif;
            font-size: 14px;
            background: #fff;
            border: 1px solid #ddd;
        }

        .carttable th {
            background-color: #f2f2f2;
            padding: 10px;
            text-align: center;
        }

        .carttable td {
            padding: 10px;
            /* border: 1px solid #ddd; */

        }

        .cartdiv {
            display: flex;

        }

        .bottemcart {
            height: 290px;
            border: 2px solid black;


        }

        .cartheadings {
            margin: 20px;


        }

        .cartpera {
            margin-left: 280px;
            margin-top: -26px;
        }

        .cartmidddleheading {
            margin-top: 25px;
            /* border-bottom: 1px solid black; */
        }


        .bottemcartheading {
            margin-top: 25px;
        }

        .cartbuttonbottem {
            text-align: center;
            margin: 10px 0px;
            margin-top: 20px;
        }

        .cartbuttonbottem a {

            padding: 10px 20px;
            height: 45px;
            border: 1px solid;
            text-decoration: none;
            background: #006600;
            color: white;
            border-radius: 10px;
        }

        .firstbutton {
            margin: 20px 0;
        }

        .firstbutton button {
            background-color: #ff6600;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            font-size: 15px;


        }

        .firstbutton button:hover {
            background-color: #e05500;
            /* hover color */
            transform: translateY(-2px);
            /* halki lift animation */
        }
    </style>
@endsection
@section('content')
    @php
        $cartItems = $cart->items ?? [];
    @endphp

    <div class="container">
        <section
            style="display: flex; padding:
        20px 0px; width:100%;align-items-center;justify-content:space-between">
            <span>
                <p>home /cart</p>
            </span>
            <div class="firstbutton">
                <a href="{{ route('user.orders') }}"><button>My oders</button></a>
                <a href="{{ route('pages.home') }}"><button>Return To Shop</button></a>
            </div>

        </section>
        <section class="cart">
            @if ($cart && $cartItems->count() > 0)
                <table class="carttable">

                    <thead class="cartheading">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    @php
                        $subTotal = 0;
                    @endphp
                    <tbody class="cartdata">
                        @foreach ($cartItems as $item)
                            @php
                                $rowTotal = floatval($item->product->price ?? 0) * intval($item->quantity ?? 0);
                                $subTotal = $subTotal + $rowTotal;
                            @endphp
                            <tr>
                                <td style="display: flex; gap:2px ;align-items:center; font-size:20px;">
                                    <img style="width:50px;height:50px" src="{{ asset($item->product->image ?? '') }}"
                                        alt="">
                                    <span>{{ $item->product->name ?? '' }}</span>
                                </td>
                                <td>{{ $item->product->price ?? 0 }}</td>
                                <td>{{ $item->quantity ?? 0 }}</td>
                                <td>{{ $rowTotal }}</td>
                            </tr>
                        @endforeach

                    </tbody>


                </table>

                <div class="cartdiv">
                    <div class="bottemcart">
                        <div class="cartheadings">
                            <h3>Cart Total</h3>
                            <div class="cartmidddleheading">
                                <p>Subtotal</p>
                                <p class="cartpera">{{ $subTotal }}</p>
                            </div>
                            {{-- <hr> --}}
                            <div class="cartmidddleheading">
                                <p>Shipping</p>
                                <p class="cartpera">Free</p>
                            </div>
                            <div class="bottemcartheading">
                                <p>total</p>
                                <p class="cartpera">{{ $subTotal }}</p>
                            </div>
                            <div class="cartbuttonbottem">
                                <a href="{{ route('cart.checkout') }}">Process to checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <p style="text-align:center;padding:50px 0px; display:block">Your Cart is Empty</p>
            @endif

        </section>



    </div>
@endsection
@section('javascript')
    @if (session()->has('message'))
        <script>
            alert("{{ session()->get('message') }}");
        </script>
    @endif
@endsection
