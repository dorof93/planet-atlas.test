<!DOCTYPE html>
<html lang="ru">
   <head>
      <title>{{ $title }}</title>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
      @vite(['resources/css/default.scss'])
      @isset($js)
         @vite(['resources/js/' . $js])
      @endisset
   </head>
   <body>
      {{ $slot }}


   </body>
</html>