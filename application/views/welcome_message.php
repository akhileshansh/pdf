<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Holistic Progress Card - Adarsh World School</title>

<link href="https://fonts.googleapis.com/css2?family=Old+Standard+TT:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

<style>

* {

box-sizing: border-box;

margin: 0;

padding: 0;

font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

}

body {

font-family: Arial, sans-serif;

margin: 0;

padding: 0;

background-color: #f0f0f0;

}



/* The outer container acts as the 'paper' */

.report-card-container {

width: 210mm; /* A4 width */

height: 297mm; /* A4 height */

margin: 0px auto;

box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);

position: relative;

/* Use the provided image as the border background */

background-image: url('<?= base_url("uploads/bg.png") ?>');

background-size: cover;

background-repeat: no-repeat;

}



/* The inner content area corresponds to the white space in the image */

.report-card-content {

position: absolute;

top: 60px;  /* Adjust these values to match the white box position in your image */

bottom: 60px;

left: 50px;

right: 50px;

background-color: transparent; /* The content background */

padding: 20px;

 

overflow: auto; /* In case content is long */

}



/* Styling for the school logo and header */

.header {

margin-top: 100px;

text-align: center;

margin-bottom: 20px;

}

.logo {

max-width: 300px;

height: auto;

margin-bottom: 10px;

margin-top: 30px;

}

.school-name {

font-size: 45px;

font-weight: bold;

color: #18375d;

font-family: "Old Standard TT", serif;

}

.school-slogan {

font-size: 23px;

color: #18375d;

margin-bottom: 10px;

font-family: "Old Standard TT", serif;

font-weight: bold;

}

.titlename{

margin-bottom: 10px;

margin-top: 30px;

font-size: 40px;

font-weight: bold;

}

.section_title {

font-size: 35px;

font-weight: bold;

}

.details-table {

width: 100%;

border-collapse: collapse;

margin-bottom: 20px;

}

.details-table td {

padding: 5px 0;

font-size: 14px;

}

.details-table .label {

font-weight: bold;

width: 30%;

}

 .student_form_details {

margin: 0 auto;

width: 620px;

background-color: #a8d4f0;  

padding: 30px;

border-bottom-left-radius: 30px;

border-top-right-radius: 30px;

font-family: Arial, sans-serif;

font-size: 18px;

line-height: 2.2em;

}



 /* Flex layout so underline spans stretch */

 .student_form_details .row {

display: flex;

align-items: center;

margin-bottom: 12px;

 }



 .student_form_details label {

font-weight: bold;

margin-right: 8px;

white-space: nowrap;  /* keep label on one line */

 }



 .underline {

flex: 1;  /* take remaining space */

border-bottom: 3px dashed #000;

height: 1.9em;

 }



 /* Short fields still get some room */

 .short {

flex: 0 0 120px;

 }

</style>

</head>

<body>



<div class="report-card-container">

<div class="report-card-content">

 

<div class="header">

<div class="school-name">ADARSH WORLD SCHOOL</div>

<div class="school-slogan">Sec-12, Dwarka</div>

<div class="titlename">Holistic Progress Card</div>

<div class="section_title">Session:2025-26</div>

<img src="<?= base_url("uploads/logo.png") ?>" alt="Adarsh World School Logo" class="logo">

</div>

<div class="student_form_details">

<div class="row">

<label>Name :</label>

<span class="underline">Akhilesh kumar</span>

</div>



<div class="row">

<label>Class :</label>

<span class="underline short">I</span>

<label style="margin-left:20px;">Roll No.:</label>

<span class="underline short"></span>

</div>



<div class="row">

<label>Father’s Name :</label>

<span class="underline"></span>

</div>



<div class="row">

<label>Mother’s Name :</label>

<span class="underline"></span>

</div>



<div class="row">

<label>D.O.B :</label>

<span class="underline short"></span>

<label style="margin-left:20px;">Adm No.:</label>

<span class="underline short"></span>

</div>

</div>

</div>

</body>