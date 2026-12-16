<?php 
function utilDate(string $rawString): string
{
  $arr = explode("-", $rawString);
  $months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  $index = ((int) $arr[1]) - 1;
  $month = $months[$index];
  return $month . " " . $arr[2];
}

function utilPrize(string $rawString): string
{
  return trim(strrev(chunk_split(strrev($rawString), 3, ' ')));
}
?>