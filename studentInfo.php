<?php 
session_start();
include "server.php";

/* ---------- INSERT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname']) && isset($_POST['lrn']) && !isset($_POST['update_student_id'])) {
    $lrn = $_POST['lrn'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mname = $_POST['mname'];
    $sname = $_POST['sname'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $bday = $_POST['bday'];
    $bplace = $_POST['bplace'];
    $addr = $_POST['addr'];
    $fathersName = $_POST['fathersName'];
    $fatherOccupation = $_POST['fatherOccupation'];
    $mothersName = $_POST['mothersName'];
    $motherOccupation = $_POST['motherOccupation'];
    $Grdn = $_POST['Grdn'];
    $contactNo = $_POST['contactNo'];
    $religion = $_POST['religion'];
    $yearGrad = $_POST['yearGrad'];
    $lastSchoolAttanded = $_POST['lastSchoolAttanded'];
    $genAve = $_POST['genAve'];

    $student_id = 'STU-' . $lrn . '-' . time();

    $sql = "INSERT INTO students 
        (student_id, lrn, fname, lname, mname, sname, gender, age, bday, bplace, addr, fathersName, fatherOccupation, mothersName, motherOccupation, Grdn, contactNo, religion, yearGrad, lastSchoolAttanded, genAve, status)
        VALUES 
        ('$student_id', '$lrn', '$fname', '$lname', '$mname', '$sname', '$gender', '$age', '$bday', '$bplace', '$addr', '$fathersName', '$fatherOccupation', '$mothersName', '$motherOccupation', '$Grdn', '$contactNo', '$religion', '$yearGrad', '$lastSchoolAttanded', '$genAve', 'Enrolled')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student added successfully!'); window.location='studentInfo.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

/* ---------- UPDATE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student_id']) && !empty($_POST['update_student_id'])) {
    $student_id = intval($_POST['update_student_id']); // Convert to int to prevent SQL injection
    $new_lrn = $_POST['update_lrn'];
    $fname = $_POST['update_first_name'];
    $lname = $_POST['update_last_name'];
    $mname = $_POST['update_middle_name'];
    $sname = $_POST['update_suffix_name'];
    $gender = $_POST['update_gender'];
    $age = $_POST['update_age'];
    $addr = $_POST['update_address'];
    $contactNo = $_POST['update_contact_number'];
    $religion = $_POST['update_religion'];
    $yearGrad = $_POST['update_year_graduated'];
    $lastSchoolAttanded = $_POST['update_last_school_attended'];
    $genAve = $_POST['update_general_average'];
    $fathersName = $_POST['update_fathersName'];
    $fatherOccupation = $_POST['update_fatherOccupation'];
    $mothersName = $_POST['update_mothersName'];
    $motherOccupation = $_POST['update_motherOccupation'];
    $Grdn = $_POST['update_Grdn'];
    $bday = $_POST['update_bday'];
    $bplace = $_POST['update_bplace'];

    $check_sql = "SELECT lrn FROM students WHERE id = $student_id";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        $current_row = $check_result->fetch_assoc();
        $current_lrn = $current_row['lrn'];

        if ($new_lrn !== $current_lrn) {
            $duplicate_check = "SELECT id FROM students WHERE lrn = '$new_lrn' AND id != $student_id";
            $duplicate_result = $conn->query($duplicate_check);
            
            if ($duplicate_result && $duplicate_result->num_rows > 0) {
                echo "<script>alert('Error: LRN already exists for another student!'); window.location='studentInfo.php';</script>";
                exit();
            }
        }

        $sql = "UPDATE students SET 
            lrn='$new_lrn',
            fname='$fname', lname='$lname', mname='$mname', sname='$sname', gender='$gender', age='$age', addr='$addr', contactNo='$contactNo', religion='$religion', yearGrad='$yearGrad', lastSchoolAttanded='$lastSchoolAttanded', genAve='$genAve',
            fathersName='$fathersName', fatherOccupation='$fatherOccupation', mothersName='$mothersName', motherOccupation='$motherOccupation', Grdn='$Grdn', bday='$bday', bplace='$bplace'
            WHERE id = $student_id";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student updated successfully!'); window.location='studentInfo.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error: Student not found!'); window.location='studentInfo.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Information</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }

    .container { display: flex; height: 100vh; }
    .main { flex: 1; display: flex; flex-direction: column; background: #ffffff; }

    .header {
      background: linear-gradient(135deg, #37683f 0%, #2d5630 100%);
      color: white;
      display: flex;
      align-items: center;
      padding: 28px 20px;
      font-weight: bold;
      font-size: 22px;
      gap: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .content {
      width: 100%;
      flex: 1;
      padding: 25px 30px;
      background: #f9f9f9;
      overflow-y: auto;
    }

    .controls {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .controls input,
    .controls select,
    .controls button {
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 14px;
      font-family: inherit;
    }
    .controls input { flex: 1; min-width: 150px; }
    .controls select { min-width: 120px; }
    .controls button {
      background: #37683f;
      color: white;
      font-weight: 600;
      padding: 10px 18px;
      cursor: pointer;
      border: none;
      transition: all 0.3s ease;
    }
    .controls button:hover { background: #2d5630; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
    .controls button.add { background: #28a745; }
    .controls button.add:hover { background: #218838; }
    .controls button.update { background: #007bff; }
    .controls button.update:hover { background: #0069d9; }
    .controls button.refresh { background: #ffc107; color: #333; }
    .controls button.refresh:hover { background: #e0a800; }

    .table-wrapper {
      width: 100%;
      overflow: auto;
      max-height: 280px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }
    .studentTable {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    .studentTable th {
      background: #37683f;
      color: white;
      font-weight: 600;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 2px solid #2d5630;
      position: sticky;
      top: 0;
    }
    .studentTable td { 
      padding: 11px 14px; 
      border-bottom: 1px solid #eee; 
    }
    .studentTable tr:nth-child(even) { background: #f9f9f9; }
    .studentTable tr:hover { background: #f0f0f0; cursor: pointer; }
    .studentTable tr.selected { background: #d4e8ff !important; }

    .details-section {
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 20px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }

    .details-title {
      font-size: 16px;
      font-weight: 700;
      color: #37683f;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 2px solid #37683f;
    }

    .form-rows {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px 25px;
    }

    .form-row {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .form-row label {
      font-size: 13px;
      font-weight: 600;
      color: #555;
    }

    .form-row input {
      padding: 9px 11px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 13px;
      background: #f9f9f9;
      color: #333;
    }

    .form-row input:focus {
      outline: none;
      border-color: #37683f;
      background: white;
      box-shadow: 0 0 0 3px rgba(55, 104, 63, 0.1);
    }

    .form-row.col-span-2 { grid-column: 1 / -1; }

    .button-group {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      grid-column: 1 / -1;
    }

    .print-btn, .edit-btn {
      padding: 10px 18px;
      border: none;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .print-btn {
      background: #37683f;
      color: white;
    }
    .print-btn:hover { background: #2d5630; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .edit-btn {
      background: #007bff;
      color: white;
    }
    .edit-btn:hover { background: #0069d9; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal.show { display: flex; }
    .modal-content {
      background-color: white;
      padding: 25px;
      border-radius: 8px;
      width: 96%;
      max-width: 900px;
      max-height: 90vh;
      overflow: auto;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .modal-header { 
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #37683f;
    }
    .modal-title { font-size: 18px; font-weight: 700; color: #37683f; }
    .close { 
      color: #999; 
      font-size: 28px; 
      cursor: pointer; 
      line-height: 1;
      padding: 4px 8px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    .close:hover { background: #eee; color: #333; }
    .modal-action-btn {
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 11px 22px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 15px;
    }
    .modal-action-btn:hover { background: #218838; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
    .modal-cancel-btn {
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 11px 22px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 15px;
      margin-left: 10px;
    }
    .modal-cancel-btn:hover { background: #b52a37; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .no-selection {
      color: #999;
      font-style: italic;
      padding: 20px;
      text-align: center;
    }

    /* ===== FORM 137 PRINT STYLES ===== */
    @media print {
      body * { visibility: hidden; }
      #printContainer, #printContainer * { visibility: visible; }
      #printContainer { position: static; width: 100%; background: white; margin: 0; }
      .print-btn, .edit-btn, .action-buttons, .search-section, #noSelection { display: none !important; }
      .form137-page { page-break-after: always; }
      .form137-page:last-child { page-break-after: avoid; }
    }

    #printContainer {
      display: none;
      background: white;
      font-family: Arial, sans-serif;
      font-size: 11pt;
      line-height: 1.4;
    }

    #printContainer.show { display: block; }

    .form137-page {
      padding: 40px;
      background: white;
      page-break-after: always;
      box-sizing: border-box;
    }

    .form137-page:last-child {
      page-break-after: avoid;
    }

    /* static image pages inserted for print preview */
    .static-page img {
      width: 100%;
      height: auto;
      display: block;
    }

    .form137-header {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #000;
      padding-bottom: 15px;
    }

    .form137-header .logo-section {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-bottom: 10px;
    }

    .form137-header .logo-section img {
      width: 60px;
      height: 60px;
    }

    .form137-header h2 {
      margin: 0;
      font-size: 12pt;
      font-weight: bold;
    }

    .form137-header p {
      margin: 3px 0;
      font-size: 11pt;
    }

    .form137-section {
      margin-bottom: 20px;
    }

    .form137-section-title {
      background: #f0f0f0;
      padding: 6px 8px;
      font-weight: bold;
      font-size: 10pt;
      border: 1px solid #000;
      margin-bottom: 10px;
    }

    .form137-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 15px;
    }

    .form137-info-item {
      display: flex;
      flex-direction: column;
    }

    .form137-info-label {
      font-weight: bold;
      font-size: 10pt;
      margin-bottom: 2px;
      color: #333;
    }

    .form137-info-value {
      padding: 4px 6px;
      border: 1px solid #ccc;
      min-height: 18px;
      font-size: 10pt;
      background: white;
    }

    .form137-table {
      width: 100%;
      border-collapse: collapse;
      margin: 15px 0;
      font-size: 10pt;
    }

    .form137-table th {
      background: #d3d3d3;
      border: 1px solid #000;
      padding: 5px;
      text-align: left;
      font-weight: bold;
    }

    .form137-table td {
      border: 1px solid #ccc;
      padding: 5px;
      height: 25px;
    }

    .form137-remarks {
      border: 1px solid #000;
      padding: 10px;
      margin-top: 20px;
      min-height: 80px;
      font-size: 10pt;
    }

    .form137-footer {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
      margin-top: 30px;
      font-size: 10pt;
    }

    .form137-signature-line {
      text-align: center;
      border-top: 1px solid #000;
      padding-top: 5px;
      min-height: 60px;
    }
    

    /* ===== FORM 137 PRINT STYLES ===== */
    @media print {
      body * { visibility: hidden; }
      #printContainer, #printContainer * { visibility: visible; }
      #printContainer { position: static; width: 100%; background: white; margin: 0; display: block !important; }
      .print-btn, .edit-btn, .action-buttons, .search-section, #noSelection { display: none !important; }
      .form137-page { page-break-after: always; }
      .form137-page:last-child { page-break-after: avoid; }
    }

    #printContainer {
      display: none;
      padding: 5px 10px;
      background: white;
      font-family: Arial, sans-serif;
      font-size: 9pt;
      line-height: 1.3;
      margin: 0;
    }

    #printContainer.show { display: block; }

    .form137-header {
      text-align: center;
      border-bottom: 2px solid #000;
      padding-bottom: 2px;
    }

    .form137-header .logo-section {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }

    .form137-header .logo-section img {
      width: 40px;
      height: 40px;
    }

    .form137-header h2 {
      margin: 0;
      font-size: 10pt;
      font-weight: bold;
    }

    .form137-header p {
      margin: 1px 0;
      font-size: 9pt;
    }

    /* .form137-section {
      margin-bottom: 2px;
    } */

    .form137-section-title {
      background: #f0f0f0;
      padding: 3px 4px;
      font-weight: bold;
      font-size: 8pt;
      border: 1px solid #000;
    }

    .form137-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px 10px;
    }

    .form137-info-item {
      display: flex;
      flex-direction: column;
    }

    .form137-info-label {
      font-weight: bold;
      font-size: 8pt;
      color: #333;
    }

    .form137-info-value {
      padding: 2px 3px;
      border: 1px solid #ccc;
      min-height: 14px;
      font-size: 8pt;
      background: white;
    }

    .form137-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8pt;
    }

    .form137-table th {
      background: #d3d3d3;
      border: 1px solid #000;
      padding: 2px 3px;
      text-align: left;
      font-weight: bold;
    }

    .form137-table td {
      border: 1px solid #ccc;
      padding: 2px 3px;
      height: auto;
    }

    .form137-remarks {
      border: 1px solid #000;
      padding: 4px;
      min-height: 40px;
      font-size: 8pt;
    }

    .form137-footer {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
      font-size: 10pt;
    }

    .form137-signature-line {
      text-align: center;
      border-top: 1px solid #000;
      padding-top: 5px;
      min-height: 60px;
    }
    
    /* static image pages inserted for print preview */
    .static-page img {
      width: 100%;
      height: auto;
      display: block;
    }

    .form137-title {
      font-weight: bold;
      font-size: 12pt;
      margin: 0;
    }

            #info {
            transform: scale(1.02);
            background-color: darkgreen;
            color: white;
        }
  </style>
</head>
<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>

    <div class="main">
      <div class="header">📋 Student Information</div>

      <div class="content">
        <!-- Simplified controls with search functionality -->
        <div class="controls">
          <select id="searchField">
            <option value="lrn">LRN</option>
            <option value="fname">First Name</option>
            <option value="lname">Last Name</option>
            <option value="contactNo">Contact</option>
          </select>
          <input type="text" id="searchInput" placeholder="Search...">
          <button onclick="searchStudents()">Search</button>
          <button class="add">Add Student</button>
          <button class="update">Update</button>
          <button class="refresh">Refresh</button>
        </div>

        <!-- Reduced table to show only essential columns -->
        <div class="table-wrapper">
          <table class="studentTable">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
<?php
$sql = "SELECT id, lrn, fname, lname, mname, sname, gender, age, bday, bplace, addr, fathersName, fatherOccupation, mothersName, motherOccupation, Grdn, contactNo, religion, yearGrad, lastSchoolAttanded, genAve, status FROM students WHERE status = 'Enrolled'";
$result = $conn->query($sql); 

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr 
      data-id='{$row['id']}'
      data-lrn='{$row['lrn']}'
      data-lname='{$row['lname']}'
      data-fname='{$row['fname']}'
      data-mname='{$row['mname']}'
      data-sname='{$row['sname']}'
      data-gender='{$row['gender']}'
      data-age='{$row['age']}'
      data-bday='{$row['bday']}'
      data-bplace='{$row['bplace']}'
      data-addr='{$row['addr']}'
      data-fathersname='{$row['fathersName']}'
      data-fatheroccupation='{$row['fatherOccupation']}'
      data-mothersname='{$row['mothersName']}'
      data-motheroccupation='{$row['motherOccupation']}'
      data-grdn='{$row['Grdn']}'
      data-contactno='{$row['contactNo']}'
      data-religion='{$row['religion']}'
      data-yeargrad='{$row['yearGrad']}'
      data-lastschoolattanded='{$row['lastSchoolAttanded']}'
      data-genave='{$row['genAve']}'
    >
      <td>{$row['lrn']}</td>
      <td>{$row['lname']}</td>
      <td>{$row['fname']}</td>
      <td>{$row['gender']}</td>
      <td>{$row['age']}</td>
      <td>{$row['contactNo']}</td>
      <td><span style='background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: 600;'>{$row['status']}</span></td>
    </tr>";
  }
}
?>
            </tbody>
          </table>
        </div>

        <!-- Improved details section with better layout -->
        <div class="details-section">
          <div class="details-title">Student Details</div>
          <div id="studentForm" class="form-rows">
            <div class="form-row">
              <label>LRN</label>
              <input type="text" id="lrn" readonly>
            </div>
            <div class="form-row">
              <label>First Name</label>
              <input type="text" id="first_name" readonly>
            </div>
            <div class="form-row">
              <label>Middle Name</label>
              <input type="text" id="middle_name" readonly>
            </div>

            <div class="form-row">
              <label>Suffix Name</label>
              <input type="text" id="suffix_name" readonly>
            </div>
            <div class="form-row">
              <label>Gender</label>
              <input type="text" id="gender" readonly>
            </div>

            <div class="form-row">
              <label>Age</label>
              <input type="text" id="age" readonly>
            </div>
            <div class="form-row">
              <label>Birth Date</label>
              <input type="text" id="birth_date" readonly>
            </div>

            <div class="form-row">
              <label>Birth Place</label>
              <input type="text" id="birth_place" readonly>
            </div>
            <div class="form-row">
              <label>Address</label>
              <input type="text" id="address" readonly>
            </div>

            <div class="form-row">
              <label>Contact Number</label>
              <input type="text" id="contact_number" readonly>
            </div>
            <div class="form-row">
              <label>Religion</label>
              <input type="text" id="religion" readonly>
            </div>

            <div class="form-row">
              <label>Father's Name</label>
              <input type="text" id="father_name" readonly>
            </div>
            <div class="form-row">
              <label>Father's Occupation</label>
              <input type="text" id="father_occupation" readonly>
            </div>

            <div class="form-row">
              <label>Mother's Name</label>
              <input type="text" id="mother_name" readonly>
            </div>
            <div class="form-row">
              <label>Mother's Occupation</label>
              <input type="text" id="mother_occupation" readonly>
            </div>

            <div class="form-row">
              <label>Guardian</label>
              <input type="text" id="guardian" readonly>
            </div>
            <div class="form-row">
              <label>Year Graduated</label>
              <input type="text" id="year_graduated" readonly>
            </div>

            <div class="form-row">
              <label>General Average</label>
              <input type="text" id="general_average" readonly>
            </div>
            <div class="form-row col-span-2">
              <label>Last School Attended</label>
              <input type="text" id="last_school_attended" readonly>
            </div>

            <!-- Added button group with Edit and Print buttons -->
            <div class="button-group">
              <button class="edit-btn" type="button" onclick="editStudentInfo()">✏️ Edit in Students Page</button>
              <button class="print-btn" type="button" onclick="printStudentInfo()">🖨️ Print</button>
            </div>
          </div>

          <div id="noSelection" class="no-selection">Select a student from the table to view details</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form 137 Print Container -->
  <div id="printContainer">
    <!-- PAGE 1 - SCHOLASTIC RECORD (1ST & 2ND SEM) -->
    <div class="form137-page">
      <table style="width:100%;border-collapse:collapse;font-size:8pt;margin-bottom:5px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;width:33%;">LRN: <span id="print-lrn"></span></td>
          <td style="border:1px solid #000;padding:2px;width:33%;">Name: <span id="print-name"></span></td>
          <td style="border:1px solid #000;padding:2px;width:34%;">Date of Birth: <span id="print-bday"></span></td>
        </tr>
      </table>

      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">SCHOOL: _________________________ &nbsp;&nbsp;&nbsp; SCHOOL ID: __________ &nbsp;&nbsp;&nbsp; GRADE LEVEL: _______ &nbsp;&nbsp;&nbsp; SY: _______ &nbsp;&nbsp;&nbsp; SEM: 1ST &nbsp;&nbsp;&nbsp; SECTION: __________</div>
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">TRACK/STRAND: ____________________________</div>
    <div class="form137-page">
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">SCHOOL: _________________________ &nbsp;&nbsp;&nbsp; SCHOOL ID: __________ &nbsp;&nbsp;&nbsp; GRADE LEVEL: _______ &nbsp;&nbsp;&nbsp; SY: _______ &nbsp;&nbsp;&nbsp; SEM: 1ST &nbsp;&nbsp;&nbsp; SECTION: __________</div>
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">TRACK/STRAND: ____________________________</div>

      <!-- SCHOLASTIC RECORD (1ST SEM) -->
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">SCHOLASTIC RECORD (1ST SEM)</div>
      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:7pt;margin-bottom:0px;">
        <tr style="background:#d3d3d3;">
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:5%;">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:50%;">SUBJECTS</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:9%;">1ST</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:9%;">2ND</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:12%;">SEM FINAL GRADE</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:15%;">ACTION TAKEN</td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Core</td>
          <td style="border:1px solid #000;padding:2px;">21st Century Literature from the Philippines and the World</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Core</td>
          <td style="border:1px solid #000;padding:2px;">Physical Education and Health</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Applied</td>
          <td style="border:1px solid #000;padding:2px;">Empowerment Technologies</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Applied</td>
          <td style="border:1px solid #000;padding:2px;">Entrepreneurship</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Applied</td>
          <td style="border:1px solid #000;padding:2px;">Filipino sa Piling Larangan</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Specialized</td>
          <td style="border:1px solid #000;padding:2px;">Cookery (NC II)</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
      </table>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:8pt;margin-top:3px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:30%;">REMARKS:</td>
          <td style="border:1px solid #000;padding:2px;width:40%;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:15%;">General Ave. for the Semester:</td>
          <td style="border:1px solid #000;padding:2px;width:15%;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Prepared by:</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Certified True and Correct:</td>
          <td style="border:1px solid #000;padding:2px;">Date Checked (MM/DD/YYYY): __________</td>
        </tr>
        <tr>
          <td colspan="4" style="border:1px solid #000;padding:2px;height:30px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;font-size:7pt;">Signature of Adviser over Printed Name</td>
          <td style="border:1px solid #000;padding:2px;font-size:7pt;">Signature of Authorized Person over Printed Name, Designation</td>
          <td colspan="2" style="border:1px solid #000;padding:2px;"></td>
        </tr>
      </table>

      <!-- REMEDIAL CLASSES -->
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-top:8px;margin-bottom:1px;">REMEDIAL CLASSES Conducted from (MM/DD/YYYY): __________ to (MM/DD/YYYY): __________ SCHOOL: _________________ SCHOOL ID: _________</div>
      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:7pt;margin-bottom:0px;">
        <tr style="background:#d3d3d3;">
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:5%;">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:50%;">SUBJECTS</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:12%;">SEM FINAL GRADE</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:12%;">REMEDIAL CLASS MARK</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:12%;">RECOMPUTED FINAL GRADE</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:9%;">ACTION TAKEN</td>
        </tr>
        <tr><td style="border:1px solid #000;padding:2px;height:20px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td></tr>
        <tr><td style="border:1px solid #000;padding:2px;height:20px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td></tr>
        <tr><td style="border:1px solid #000;padding:2px;height:20px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td><td style="border:1px solid #000;padding:2px;"></td></tr>
      </table>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:8pt;margin-top:3px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Name of Teacher/Adviser:</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Signature: _______________</td>
        </tr>
      </table>

      <!-- SCHOLASTIC RECORD (2ND SEM) -->
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-top:8px;margin-bottom:1px;">SCHOOL: _________________________ &nbsp;&nbsp;&nbsp; SCHOOL ID: __________ &nbsp;&nbsp;&nbsp; GRADE LEVEL: _______ &nbsp;&nbsp;&nbsp; SY: _______ &nbsp;&nbsp;&nbsp; SEM: 2ND &nbsp;&nbsp;&nbsp; SECTION: __________</div>
      <div style="font-weight:bold;font-size:8pt;background:#ccc;border:1px solid #000;padding:2px;margin-bottom:1px;">TRACK/STRAND: ____________________________</div>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:7pt;margin-bottom:0px;">
        <tr style="background:#d3d3d3;">
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:5%;">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:50%;">SUBJECTS</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:9%;">3RD</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:9%;">4TH</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:12%;">SEM FINAL GRADE</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:15%;">ACTION TAKEN</td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Core</td>
          <td style="border:1px solid #000;padding:2px;">Contemporary Philippine Arts from the Regions</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Core</td>
          <td style="border:1px solid #000;padding:2px;">Media and Information Literacy</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Core</td>
          <td style="border:1px solid #000;padding:2px;">Physical Education and Health</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Applied</td>
          <td style="border:1px solid #000;padding:2px;">English for Academic and Professional Purposes</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Applied</td>
          <td style="border:1px solid #000;padding:2px;">Inquiries, Investigations and Immersion</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Specialized</td>
          <td style="border:1px solid #000;padding:2px;">Cookery (NC II)</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;">Specialized</td>
          <td style="border:1px solid #000;padding:2px;">Work Immersion/Research/Career Advocacy</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
      </table>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:8pt;margin-top:3px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:30%;">Track/Strand Accomplished:</td>
          <td style="border:1px solid #000;padding:2px;width:35%;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:15%;">SHS General Average:</td>
          <td style="border:1px solid #000;padding:2px;width:20%;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Awards/Honors Received:</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Graduated:</td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Date of SHS Graduation (MM/DD/YYYY):</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Certified by:</td>
          <td style="border:1px solid #000;padding:2px;"></td>
        </tr>
      </table>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:8pt;margin-top:3px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Place School Seal Here:</td>
          <td style="border:1px solid #000;padding:2px;width:30%;"></td>
        </tr>
      </table>

      <table style="width:100%;border-collapse:collapse;border:1px solid #000;font-size:8pt;margin-top:3px;">
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:40%;">Signature of School Head over Printed Name</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:20%;">Date</td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;width:40%;">Remarks: (Please indicate the purpose for which this pertinent record will be used)</td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;height:30px;"></td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;height:30px;"></td>
        </tr>
        <tr>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Date Issued (MM/DD/YYYY):</td>
          <td style="border:1px solid #000;padding:2px;"></td>
          <td style="border:1px solid #000;padding:2px;font-weight:bold;">Remarks:</td>
        </tr>
      </table>

    </div>
  </div>

  <!-- Add Student Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add New Student</div>
        <span class="close" onclick="closeAddModal()">&times;</span>
      </div>

      <form id="addStudentForm" method="POST" class="form-rows">
        <div class="form-row"><label>LRN:</label><input type="text" name="lrn" required></div>
        <div class="form-row"><label>First Name:</label><input type="text" name="fname" required></div>

        <div class="form-row"><label>Last Name:</label><input type="text" name="lname" required></div>
        <div class="form-row"><label>Middle Name:</label><input type="text" name="mname" required></div>

        <div class="form-row"><label>Suffix Name:</label><input type="text" name="sname" required></div>
        <div class="form-row"><label>Gender:</label><input type="text" name="gender" required></div>

        <div class="form-row"><label>Age:</label><input type="number" name="age" required></div>
        <div class="form-row"><label>Birthday:</label><input type="date" name="bday" required></div>

        <div class="form-row"><label>Birth Place:</label><input type="text" name="bplace" required></div>
        <div class="form-row"><label>Address:</label><input type="text" name="addr" required></div>

        <div class="form-row"><label>Contact No.:</label><input type="text" name="contactNo" required></div>
        <div class="form-row"><label>Religion:</label><input type="text" name="religion" required></div>

        <div class="form-row"><label>Father's Name:</label><input type="text" name="fathersName" required></div>
        <div class="form-row"><label>Father's Occupation:</label><input type="text" name="fatherOccupation"></div>

        <div class="form-row"><label>Mother's Name:</label><input type="text" name="mothersName"></div>
        <div class="form-row"><label>Mother's Occupation:</label><input type="text" name="motherOccupation"></div>

        <div class="form-row"><label>Guardian:</label><input type="text" name="Grdn" required></div>
        <div class="form-row"><label>Year Graduated:</label><input type="text" name="yearGrad" required></div>

        <div class="form-row"><label>General Average:</label><input type="text" name="genAve" required></div>
        <div class="form-row col-span-2"><label>Last School Attended:</label><input type="text" name="lastSchoolAttanded" required></div>

        <div class="form-row col-span-2">
          <button type="submit" class="modal-action-btn">Add Student</button>
          <button type="button" class="modal-cancel-btn" onclick="closeAddModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Update Student Modal -->
  <div id="updateModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Update Student Information</div>
        <span class="close" onclick="closeUpdateModal()">&times;</span>
      </div>

      <form id="updateStudentForm" method="POST" class="form-rows" onsubmit="return validateUpdateForm()">
        <input type="hidden" id="update_student_id" name="update_student_id" value="">

        <div class="form-row"><label>LRN:</label><input type="text" id="update_lrn" name="update_lrn" required></div>
        <div class="form-row"><label>First Name:</label><input type="text" id="update_first_name" name="update_first_name" required></div>

        <div class="form-row"><label>Last Name:</label><input type="text" id="update_last_name" name="update_last_name" required></div>
        <div class="form-row"><label>Middle Name:</label><input type="text" id="update_middle_name" name="update_middle_name" required></div>

        <div class="form-row"><label>Suffix Name:</label><input type="text" id="update_suffix_name" name="update_suffix_name" required></div>
        <div class="form-row"><label>Gender:</label><input type="text" id="update_gender" name="update_gender" required></div>

        <div class="form-row"><label>Age:</label><input type="number" id="update_age" name="update_age" required></div>
        <div class="form-row"><label>Birth Date:</label><input type="date" id="update_bday" name="update_bday" required></div>

        <div class="form-row"><label>Birth Place:</label><input type="text" id="update_bplace" name="update_bplace" required></div>
        <div class="form-row"><label>Address:</label><input type="text" id="update_address" name="update_address" required></div>

        <div class="form-row"><label>Contact No.:</label><input type="text" id="update_contact_number" name="update_contact_number" required></div>
        <div class="form-row"><label>Religion:</label><input type="text" id="update_religion" name="update_religion" required></div>

        <div class="form-row"><label>Father's Name:</label><input type="text" id="update_fathersName" name="update_fathersName" required></div>
        <div class="form-row"><label>Father's Occupation:</label><input type="text" id="update_fatherOccupation" name="update_fatherOccupation" required></div>

        <div class="form-row"><label>Mother's Name:</label><input type="text" id="update_mothersName" name="update_mothersName" required></div>
        <div class="form-row"><label>Mother's Occupation:</label><input type="text" id="update_motherOccupation" name="update_motherOccupation" required></div>

        <div class="form-row"><label>Guardian:</label><input type="text" id="update_Grdn" name="update_Grdn" required></div>
        <div class="form-row"><label>Year Graduated:</label><input type="text" id="update_year_graduated" name="update_year_graduated" required></div>

        <div class="form-row"><label>General Average:</label><input type="text" id="update_general_average" name="update_general_average" required></div>
        <div class="form-row col-span-2"><label>Last School Attended:</label><input type="text" id="update_last_school_attended" name="update_last_school_attended" required></div>

        <div class="form-row col-span-2">
          <button type="submit" class="modal-action-btn">Update Student</button>
          <button type="button" class="modal-cancel-btn" onclick="closeUpdateModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let selectedRowData = null;

    function openAddModal() { document.getElementById('addModal').classList.add('show'); }
    function closeAddModal() { document.getElementById('addModal').classList.remove('show'); }
    document.querySelector('.add').addEventListener('click', openAddModal);
    document.getElementById('addModal').addEventListener('click', function(e){ if(e.target === this) closeAddModal(); });

    document.querySelectorAll('.studentTable tbody tr').forEach(function(row) {
      row.addEventListener('click', function() {
        document.querySelectorAll('.studentTable tbody tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
        selectedRowData = this.dataset;

        document.getElementById('studentForm').style.display = 'grid';
        document.getElementById('noSelection').style.display = 'none';

        document.getElementById('lrn').value = this.dataset.lrn || '';
        document.getElementById('last_name').value = this.dataset.lname || '';
        document.getElementById('first_name').value = this.dataset.fname || '';
        document.getElementById('middle_name').value = this.dataset.mname || '';
        document.getElementById('suffix_name').value = this.dataset.sname || '';
        document.getElementById('gender').value = this.dataset.gender || '';
        document.getElementById('age').value = this.dataset.age || '';
        document.getElementById('address').value = this.dataset.addr || '';
        document.getElementById('contact_number').value = this.dataset.contactno || '';
        document.getElementById('religion').value = this.dataset.religion || '';
        document.getElementById('year_graduated').value = this.dataset.yeargrad || '';
        document.getElementById('last_school_attended').value = this.dataset.lastschoolattanded || '';
        document.getElementById('general_average').value = this.dataset.genave || '';
        document.getElementById('father_name').value = this.dataset.fathersname || '';
        document.getElementById('father_occupation').value = this.dataset.fatheroccupation || '';
        document.getElementById('mother_name').value = this.dataset.mothersname || '';
        document.getElementById('mother_occupation').value = this.dataset.motheroccupation || '';
        document.getElementById('guardian').value = this.dataset.grdn || '';
        document.getElementById('birth_date').value = this.dataset.bday || '';
        document.getElementById('birth_place').value = this.dataset.bplace || '';
      });
    });

    function validateUpdateForm() {
      const studentId = document.getElementById('update_student_id').value;
      if (!studentId || studentId === '') {
        alert('Error: Student ID not found. Please select a student and try again.');
        return false;
      }
      return true;
    }

    function openUpdateModal() {
      if (!selectedRowData) { alert('Please select a student row first.'); return; }
      
      const studentId = selectedRowData.id || '';
      if (!studentId) {
        alert('Error: Could not retrieve student ID. Please try again.');
        return;
      }

      document.getElementById('update_student_id').value = studentId;
      document.getElementById('update_lrn').value = selectedRowData.lrn || '';
      document.getElementById('update_first_name').value = selectedRowData.fname || '';
      document.getElementById('update_last_name').value = selectedRowData.lname || '';
      document.getElementById('update_middle_name').value = selectedRowData.mname || '';
      document.getElementById('update_suffix_name').value = selectedRowData.sname || '';
      document.getElementById('update_gender').value = selectedRowData.gender || '';
      document.getElementById('update_age').value = selectedRowData.age || '';
      document.getElementById('update_address').value = selectedRowData.addr || '';
      document.getElementById('update_contact_number').value = selectedRowData.contactno || '';
      document.getElementById('update_religion').value = selectedRowData.religion || '';
      document.getElementById('update_year_graduated').value = selectedRowData.yeargrad || '';
      document.getElementById('update_last_school_attended').value = selectedRowData.lastschoolattanded || '';
      document.getElementById('update_general_average').value = selectedRowData.genave || '';
      document.getElementById('update_fathersName').value = selectedRowData.fathersname || '';
      document.getElementById('update_fatherOccupation').value = selectedRowData.fatheroccupation || '';
      document.getElementById('update_mothersName').value = selectedRowData.mothersname || '';
      document.getElementById('update_motherOccupation').value = selectedRowData.motheroccupation || '';
      document.getElementById('update_Grdn').value = selectedRowData.grdn || '';
      document.getElementById('update_bday').value = selectedRowData.bday || '';
      document.getElementById('update_bplace').value = selectedRowData.bplace || '';
      document.getElementById('updateModal').classList.add('show');
    }
    function closeUpdateModal() { document.getElementById('updateModal').classList.remove('show'); }

    document.querySelector('.update').addEventListener('click', openUpdateModal);
    document.getElementById('updateModal').addEventListener('click', function(e){ if(e.target === this) closeUpdateModal(); });

    function editStudentInfo() {
      if (!selectedRowData) { alert('Please select a student first.'); return; }
      window.location.href = 'students.php?edit=' + selectedRowData.id;
    }

    function printStudentInfo() {
      console.log('printStudentInfo called', selectedRowData);
      if (!selectedRowData) {
        alert('Please select a student first.');
        return;
      }

      // helper for safe assignment
      const setText = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
        else console.warn('Element not found:', id);
      };

      // Populate print header fields
      setText('print-lrn', selectedRowData.lrn || '');
      setText('print-name', `${selectedRowData.fname || ''} ${selectedRowData.mname || ''} ${selectedRowData.lname || ''}`.trim());
      setText('print-bday', selectedRowData.bday || '');
      setText('print-date', new Date().toLocaleDateString());

      // Show print container and trigger print
      document.getElementById('printContainer').classList.add('show');
      setTimeout(() => {
        window.print();
        document.getElementById('printContainer').classList.remove('show');
      }, 250);
    }

    function searchStudents() {
      const searchField = document.getElementById('searchField').value;
      const searchInput = document.getElementById('searchInput').value.toLowerCase();
      const rows = document.querySelectorAll('.studentTable tbody tr');

      rows.forEach(row => {
        let cellValue = '';
        if (searchField === 'lrn') cellValue = row.dataset.lrn;
        else if (searchField === 'fname') cellValue = row.dataset.fname;
        else if (searchField === 'lname') cellValue = row.dataset.lname;
        else if (searchField === 'contactNo') cellValue = row.dataset.contactno;

        if (cellValue.toLowerCase().includes(searchInput)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    document.querySelector('.refresh').addEventListener('click', function() { window.location.reload(); });

    // also bind print button in case inline handler fails
    const printBtnEl = document.querySelector('.print-btn');
    if (printBtnEl) {
      printBtnEl.addEventListener('click', printStudentInfo);
    }

    // Initialize
    document.getElementById('studentForm').style.display = 'none';
  </script>
</body>
</html>
