
<?php

 if (!function_exists('shouldShowDesign')) {
   function shouldShowDesign(){
    $routes = [
         'dashboard','posts*','categories*','comments*',
         'profile*','users*','register'
    ];
    foreach($routes as $route){
         if(request()->is($route)){
              return true;
          }
    }

   }
 }

?>
