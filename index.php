<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1f2937;
            padding: 24px;
        }

        .container {
            max-width: 950px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 24px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 15px;
            opacity: 0.95;
        }

        form {
            padding: 24px;
        }

        .section {
            margin-bottom: 28px;
        }

        .section h2 {
            font-size: 20px;
            margin-bottom: 16px;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 16px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #f9fafb;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        input:focus {
            border-color: #2563eb;
        }

        .btn {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .note {
            font-size: 14px;
            color: #6b7280;
            margin-top: 8px;
        }

        @media (max-width: 768px) {
            .grid,
            .course-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Registration System</h1>
            <p>Fill in your details and register for exactly 5 courses for the semester.</p>
        </div>

        <form action="register.php" method="POST">
            <div class="section">
                <h2>Personal Details</h2>
                <div class="grid">
                    <div class="field">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>

                    <div class="field">
                        <label for="student_id">Student ID</label>
                        <input type="text" id="student_id" name="student_id" required>
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="field">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>

                    <div class="field" style="grid-column: 1 / -1;">
                        <label for="semester">Semester</label>
                        <input type="text" id="semester" name="semester" placeholder="e.g. Fall 2025" required>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>Course Registration (Exactly 5 Courses)</h2>

                <div class="course-grid">
                    <div class="field">
                        <label for="course1_name">Course 1 Name</label>
                        <input type="text" id="course1_name" name="course1_name" required>
                    </div>
                    <div class="field">
                        <label for="course1_code">Course 1 Code</label>
                        <input type="text" id="course1_code" name="course1_code" required>
                    </div>
                </div>

                <div class="course-grid">
                    <div class="field">
                        <label for="course2_name">Course 2 Name</label>
                        <input type="text" id="course2_name" name="course2_name" required>
                    </div>
                    <div class="field">
                        <label for="course2_code">Course 2 Code</label>
                        <input type="text" id="course2_code" name="course2_code" required>
                    </div>
                </div>

                <div class="course-grid">
                    <div class="field">
                        <label for="course3_name">Course 3 Name</label>
                        <input type="text" id="course3_name" name="course3_name" required>
                    </div>
                    <div class="field">
                        <label for="course3_code">Course 3 Code</label>
                        <input type="text" id="course3_code" name="course3_code" required>
                    </div>
                </div>

                <div class="course-grid">
                    <div class="field">
                        <label for="course4_name">Course 4 Name</label>
                        <input type="text" id="course4_name" name="course4_name" required>
                    </div>
                    <div class="field">
                        <label for="course4_code">Course 4 Code</label>
                        <input type="text" id="course4_code" name="course4_code" required>
                    </div>
                </div>

                <div class="course-grid">
                    <div class="field">
                        <label for="course5_name">Course 5 Name</label>
                        <input type="text" id="course5_name" name="course5_name" required>
                    </div>
                    <div class="field">
                        <label for="course5_code">Course 5 Code</label>
                        <input type="text" id="course5_code" name="course5_code" required>
                    </div>
                </div>

                <p class="note">All fields are required before submission.</p>
            </div>

            <button type="submit" class="btn">Submit Registration</button>
        </form>
    </div>
</body>
</html>
