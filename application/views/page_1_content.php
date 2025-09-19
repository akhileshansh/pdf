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
        <span class="underline"><?= $student_data['name'] ?></span>
    </div>
    <div class="row">
        <label>Class :</label>
        <span class="underline short"><?= $student_data['class'] ?></span>
        <label style="margin-left:20px;">Roll No.:</label>
        <span class="underline short"><?= $student_data['roll_no'] ?></span>
    </div>
    <div class="row">
        <label>Father’s Name :</label>
        <span class="underline"><?= $student_data['father_name'] ?></span>
    </div>
    <div class="row">
        <label>Mother’s Name :</label>
        <span class="underline"><?= $student_data['mother_name'] ?></span>
    </div>
    <div class="row">
        <label>D.O.B :</label>
        <span class="underline short"><?= $student_data['dob'] ?></span>
        <label style="margin-left:20px;">Adm No.:</label>
        <span class="underline short"><?= $student_data['adm_no'] ?></span>
    </div>
</div>