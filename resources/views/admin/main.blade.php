<!DOCTYPE html>
<html lang="en">
<head>
   @include('admin.parts.head')
</head>
<body>
   <section class="admin">
    <div class="row-grid">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
             @include('admin.parts.sidebar')
        </aside>

        <!-- Header CONTENT -->
        <div class="admin-content">
           @include('admin.parts.header')
    </div>
   <!-- MAIN CONTENT -->
        <div class="admin-content__main">
         <div class="admin-content__title">
        <h1>{{isset($title)? $title : 'Dashboard' }}</h1>
        </div>
          @yield('content')
    </div>
 </div>
</section>
    <footer>
       @include('admin.parts.footer')
    </footer>
</body>
</html>