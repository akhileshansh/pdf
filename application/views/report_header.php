<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holistic Progress Card - Adarsh World School</title>
    <link href="https://fonts.googleapis.com/css2?family=Old+Standard+TT:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* ======================================================= */
        /* FIX 1: Apply background image to the body tag for multi-page support */
        /* ======================================================= */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            /* Apply padding to the body to define content area margin inside the border */
            padding: 70px 70px 60px 70px; 
            
            /* Border Image and settings applied to body */
            background-image: url('<?= base_url("uploads/bg.png") ?>'); 
            background-size: cover; 
            background-repeat: no-repeat;
            background-position: center center;
        }

        /* Dompdf specific CSS to repeat background on every page */
        @page {
            background: inherit; 
        }

        /* ======================================================= */
        /* FIX 2: Auto-Flow CSS */
        /* ======================================================= */
        /* Prevents content blocks (like tables) from splitting across pages */
        .content-block {
            page-break-inside: avoid;
            margin-bottom: 15px;
        }
        
        /* Manually force a new page for major sections (e.g., Self Assessment) */
        .new-section {
            page-break-before: always;
        }

        /* General Styling */
        .header { margin-top: 50px; text-align: center; margin-bottom: 20px; }
        .logo { max-width: 300px; height: auto; margin-bottom: 10px; margin-top: 30px; }
        .school-name { font-size: 45px; font-weight: bold; color: #18375d; font-family: "Old Standard TT", serif; }
        .school-slogan { font-size: 23px; color: #18375d; margin-bottom: 10px; font-family: "Old Standard TT", serif; font-weight: bold; }
        .titlename{ margin-bottom: 10px; margin-top: 30px; font-size: 40px; font-weight: bold; }
        .section_title { font-size: 35px; font-weight: bold; }
        
        .student_form_details {
            margin: 40px auto 0; width: 520px; background-color: #a8d4f0; 
            padding: 30px; border-bottom-left-radius: 30px; border-top-right-radius: 30px;
            font-family: Arial, sans-serif; font-size: 18px; line-height: 2.2em;
        }
        .student_form_details .row { display: flex; align-items: center; margin-bottom: 12px; }
        .student_form_details label { font-weight: bold; margin-right: 8px; white-space: nowrap; }
        .underline { flex: 1; border-bottom: 3px dashed #000; height: 1.9em; }
        .short { flex: 0 0 120px; }
        
        /* Table Styling */
        .subject-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 12px; }
        .subject-table th, .subject-table td { border: 1px solid #000; padding: 6px; text-align: left; vertical-align: top; }
        .subject-table th { background-color: #f2f2f2; }
        .subject-heading { font-size: 20px; font-weight: bold; margin-top: 20px; color: #18375d; }
    </style>
</head>
<body>