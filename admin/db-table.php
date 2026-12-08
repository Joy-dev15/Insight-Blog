<?php
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

include ("db_connect.php");
global $connect;

$query1= "create table if not exists category(
id int primary key not null auto_increment,
name varchar (255) not null
)";
mysqli_query($connect,"$query1") or
die ('could not create category'. mysqli_error($connect));
if($query1){ echo "category successfully created. <br>";}


$query2= "create table if not exists news(
id int primary key not null auto_increment,
kicker varchar (255) not null,
title varchar (255) not null,
cat_id varchar (255) not null,
content longtext not null,
picture varchar (255) not null,
date DATETIME
)";
mysqli_query($connect,"$query2") or
die ('could not create news'. mysqli_error($connect));
if($query2){ echo "news successfully created. <br>";}


$query3= "create table if not exists visitors(
visit_date DATE not null,
page_visited varchar (191) not null,
page_views BIGINT UNSIGNED not null default 0,
primary key (visit_date, page_visited)
)";

mysqli_query($connect,"$query3") or
die ('could not create visitors'. mysqli_error($connect));
if($query3){ echo "visitors successfully created. <br>";}

$query4= "create table if not exists logo(
id int primary key not null auto_increment,
picture varchar (255) not null
)";
mysqli_query($connect, "$query4") or
die("could not create logo ". mysqli_error($connect));
if($query4){ echo "logo successfully created. <br>";}

$query5= "create table if not exists favicon(
id int primary key not null auto_increment,
picture varchar (255) not null
)";
mysqli_query($connect, "$query5") or
die("could not create favicon ". mysqli_error($connect));
if($query5){ echo "favicon created successfully.<br>";}

$createComments = "CREATE TABLE IF NOT EXISTS post_comments (
  id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  news_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  comment TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (news_id)
)";
mysqli_query($connect, $createComments) or
die("could not create post_comments ". mysqli_error($connect));
if($createComments){ echo "post_comments created successfully.<br>";}

$createLikes = "CREATE TABLE IF NOT EXISTS post_likes (
  id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  news_id INT NOT NULL,
  visitor_token CHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_post_like (news_id, visitor_token),
  INDEX (news_id)
)";
mysqli_query($connect, $createLikes) or
die("could not create post_likes ". mysqli_error($connect));
if($createLikes){ echo "post_likes created successfully.<br>";}

$query= "create table if not exists admin(
id int primary key not null auto_increment,
username varchar (255) not null,
password varchar (255) not null
)";

mysqli_query($connect,"$query") or
die ('could not create admin'. mysqli_error($connect));
if($query){ echo "admin successfully created. <br>";}

?>