<?php
  namespace App\Helpers;
  use Illuminate\Support\Facades\DB;
   class EnumHelper{
     public static function getEnumValue(string $table, string $column){
       $type= DB::select("SHOW COLUMNS FROM `$table` WHERE Field = '$column' ")[0]->Type;
       preg_match("/^enum\('(.*)'\)$/",$type,$matches);
       return explode("','",$matches[1]);
     }
   }

?>
