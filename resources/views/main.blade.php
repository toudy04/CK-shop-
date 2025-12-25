<!DOCTYPE html>
<html lang="en">
<head>
   @include('parts.head')
</head>
<body>
     <!--header-->
        @include('parts.header')
      <!--content-->
      @yield('content')
     <!--product-->
       @include('parts.product_main')
      <!--footer-->
      @include('parts.footer')
 
</body>
</html>