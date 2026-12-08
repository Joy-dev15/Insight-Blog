<?php
function post_time(string $dateTime)
{
  $timestamp = strtotime($dateTime);
  $diff = time() - $timestamp;

  if ($diff < 60) {
    return "just now";
  } elseif ($diff < 3600) {
    $mins = floor($diff / 60);
    return $mins . ($mins == 1 ? "minute ago" : "minutes ago");
  } elseif ($diff < 86400) {
    $hours = floor($diff / 3600);
    return $hours . ($hours == 1 ? "hour ago" : "hours ago");
  } elseif ($diff < 604800) {
    $days = floor($diff / 86400);
    return $days . ($days == 1 ? "day ago" : "days ago");
  } elseif ($diff < 2592000) {
    $weeks = floor($diff / 604800);
    return $weeks . ($weeks == 1 ? "week ago" : "weeks ago");
  } elseif ($diff < 31536000) {
    $months = floor($diff / 2592000);
    return $months . ($months == 1 ? "month ago" : "months ago");
  } else {
    $years = floor($diff / 31536000);
    return $years . ($years == 1 ? "year ago" : "years ago");
  }
}