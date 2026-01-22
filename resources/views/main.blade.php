<!DOCTYPE html>
<html lang="vi">
  <head>
        @include('parts.head')
  </head>
  <body>
    <!-- header -->
        @include('parts.header')

    {{-- content --}}
        @yield('content')

    <!-- hotproduct -->
        @include('parts.hotproduct')
      

    <!-- foooter -->
        @include('parts.footer')
  
  </body>
</html>
