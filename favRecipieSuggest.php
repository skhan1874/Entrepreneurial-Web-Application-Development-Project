<?php
// Made by Mehak Ahuja
header("Cache-Control: no-cache, must-revalidate");
 // Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");

// Fill up array with names
$a[]="Apple pie";
$a[]="Barbie-Q chicken";
$a[]="Caesar salad";
$a[]="Dal Makhni";
$a[]="Everything Bagel";
$a[]="Falafel";
$a[]="Garlic bred";
$a[]="Ham and swiss croissant";
$a[]="Iced lemon cake";
$a[]="Jalapeno baked bread";
$a[]="Kimchi";
$a[]="Lamb chops";
$a[]="Malai kofta";
$a[]="naan bread";
$a[]="Oatmeal cake";
$a[]="Pasta in arabita";
$a[]="Queso";
$a[]="Rissotto";
$a[]="Spaghetti";
$a[]="Tomoato mozaerella pannini";
$a[]="Udon noodles";
$a[]="Vanilla ice cream";
$a[]="Waffles";
$a[]="xacuti";
$a[]="yin yang soup";
$a[]="zuchini";
$a[]="shaksuka";
$a[]="dal tadka";
$a[]="jeera rice";
$a[]="Paneer butter masala";
$a[]="Rajma masala";

//get the uname parameter from URL
$q=$_POST["uname"];

//lookup all hints from array if length of q>0
if (strlen($q) > 0)
{
  $hint="";
  for($i=0; $i<count($a); $i++)
  {
  if (strtolower($q)==strtolower(substr($a[$i],0,strlen($q))))
    {
    if ($hint=="")
      {
         $hint=$a[$i];
      }
    else
      {
         $hint=$hint." , ".$a[$i];
      }
    }
  }
}

// Set output to "no suggestion" if no hint were found
// or to the correct values
if ($hint == "")
{
   $response="no suggestion";
}
else
{
   $response=$hint;
}

//output the response
echo $response;
?>