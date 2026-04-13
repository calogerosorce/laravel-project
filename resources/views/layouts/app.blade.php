<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>


    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar {
            border-bottom: 2px solid #6a00ff !important;
            box-shadow: 0 10px 12px rgba(71, 2, 99, 0.856) !important;
        }

        .jumbotron {
            background-color: rgb(6, 0, 14) !important;
        }

        .container {
            color: gray !important;

            a {
                text-decoration: none !important;
            }

            .card.s {
                background-color: rgb(6, 0, 14) !important;
                border: 2px solid #6a00ff !important;
                color: gray !important;
                box-shadow: 0 10px 15px rgba(54, 2, 177, 0.377) !important;


                &:hover {
                    scale: 1.02 !important;
                }

                height: 614.19px !important;


                img {
                    height: 495px !important;
                }
            }

            .card {
                background-color: rgb(6, 0, 14) !important;
                border: 2px solid #6a00ff !important;
                color: gray !important;
                box-shadow: 0 10px 15px rgba(54, 2, 177, 0.377) !important;



                img {
                    height: 495px !important;
                }
            }

            .btn {
                background-color: transparent !important;
                color: gray !important;

                &:hover {
                    background-color: #6413c0 !important;
                    color: #c0a013 !important;
                }
            }

            .mdf {
                border: 1px solid #c0a013 !important;
                color: #c0a013 !important;
            }

            .elm {
                border: 1px solid #dc3545 !important;
                color: #dc3545 !important;
            }

            .image {
                img {
                    min-width: 320px !important;
                    height: 495px !important;
                }
            }
        }

        .content {
            background-color: rgb(6, 0, 14) !important;
            min-height: 90vh !important;
        }
    </style>

    <!-- Usando Vite -->
    @vite(['resources/js/app.js'])
</head>

<body>
    <div id="app">

        @include('partials.header')

        <main>
            @yield('content')
        </main>

    </div>
</body>

</html>
