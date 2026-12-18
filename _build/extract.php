<?php
/* يستخرج دالة بعينها من ملف القالب (لإعادة استخدامها دون تضمين الملف كله) */
function extract_func($file,$name){
  $t=token_get_all(file_get_contents($file)); $n=count($t);
  for($i=0;$i<$n;$i++){
    if(is_array($t[$i])&&$t[$i][0]===T_FUNCTION){
      $j=$i+1; while(is_array($t[$j])&&$t[$j][0]===T_WHITESPACE)$j++;
      if(is_array($t[$j])&&$t[$j][0]===T_STRING&&$t[$j][1]===$name){
        $src='';$depth=0;$started=false;
        for($k=$i;$k<$n;$k++){ $x=is_array($t[$k])?$t[$k][1]:$t[$k]; $src.=$x;
          if($x==='{'||(is_array($t[$k])&&in_array($t[$k][0],[T_CURLY_OPEN,T_DOLLAR_OPEN_CURLY_BRACES]))){$depth++;$started=true;}
          elseif($x==='}'){$depth--; if($started&&$depth===0)break;}
        }
        return $src;
      }
    }
  }
  return null;
}
