<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Builder - Placement Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="main.css">
    <style>
        .resume-container {
            display: flex;
            margin: 20px;
            gap: 20px;
        }
        .resume-form {
            flex: 1;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .resume-preview {
            flex: 1;
            padding: 20px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .section {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .section h3 {
            color: #333;
            margin-bottom: 10px;
        }
        button {
            background: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .resume-output {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .resume-output h1 {
            color: #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        .resume-output h2 {
            color: #3498db;
            border-bottom: 1px solid #3498db;
            padding-bottom: 5px;
        }
        .employment-entry {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px dashed #ccc;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="logo.jpeg" alt="Logo">
            <h1>PLACEMENT PORTAL</h1>
        </div>
        <nav>
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-menu">
                <li><a href="#">Home</a></li>
                <li><a href="Analysis.php">Analysis</a></li>
                <li><a href="test.php">Test</a></li>
                <li><a href="sprofile.php">Profile</a></li>
                <li><a href="request.php">Request</a></li>
                <li><a href="Scompany.php">Company</a></li>
                <li><a href="resume-builder.php">Resume Builder</a></li>
                <li><a href="welcome.php">Log Out</a></li>
            </ul>
        </nav>
    </header>

    <div class="resume-container">
        <div class="resume-form">
            <h2>Create Your Resume</h2>
            <form id="resumeForm">
                <div class="section">
                    <h3>Personal Information</h3>
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="section">
                    <h3>Profile Summary</h3>
                    <div class="form-group">
                        <label for="profile">Professional Summary</label>
                        <textarea id="profile" name="profile" rows="5" required></textarea>
                    </div>
                </div>

                <div class="section">
                    <h3>Employment History</h3>
                    <div id="employmentHistory">
                        <div class="employment-entry">
                            <div class="form-group">
                                <label for="jobTitle1">Job Title</label>
                                <input type="text" id="jobTitle1" name="jobTitle[]" required>
                            </div>
                            <div class="form-group">
                                <label for="company1">Company</label>
                                <input type="text" id="company1" name="company[]" required>
                            </div>
                            <div class="form-group">
                                <label for="jobDescription1">Description</label>
                                <textarea id="jobDescription1" name="jobDescription[]" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addEmployment">Add Another Position</button>
                </div>

                <div class="section">
                    <h3>Education</h3>
                    <div id="educationHistory">
                        <div class="education-entry">
                            <div class="form-group">
                                <label for="degree1">Degree</label>
                                <input type="text" id="degree1" name="degree[]">
                            </div>
                            <div class="form-group">
                                <label for="institution1">Institution</label>
                                <input type="text" id="institution1" name="institution[]">
                            </div>
                            <div class="form-group">
                                <label for="educationYear1">Year</label>
                                <input type="text" id="educationYear1" name="educationYear[]">
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addEducation">Add Another Education</button>
                </div>

                <div class="section">
                    <h3>Skills</h3>
                    <div id="skillsList">
                        <div class="form-group">
                            <label for="skills">List your skills (comma separated)</label>
                            <textarea id="skills" name="skills" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="resume-preview">
            <h2>Resume Preview</h2>
            <div class="resume-output" id="resumeOutput">
                <!-- Resume content will be generated here by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize with empty resume
            updateResumePreview();
            
            // Live preview updates
            document.getElementById('resumeForm').addEventListener('input', function() {
                updateResumePreview();
            });

            // Add employment history fields
            let employmentCount = 1;
            document.getElementById('addEmployment').addEventListener('click', function() {
                employmentCount++;
                const newEmployment = document.createElement('div');
                newEmployment.className = 'employment-entry';
                newEmployment.innerHTML = `
                    <div class="form-group">
                        <label for="jobTitle${employmentCount}">Job Title</label>
                        <input type="text" id="jobTitle${employmentCount}" name="jobTitle[]">
                    </div>
                    <div class="form-group">
                        <label for="company${employmentCount}">Company</label>
                        <input type="text" id="company${employmentCount}" name="company[]">
                    </div>
                    <div class="form-group">
                        <label for="jobDescription${employmentCount}">Description</label>
                        <textarea id="jobDescription${employmentCount}" name="jobDescription[]" rows="3"></textarea>
                    </div>
                `;
                document.getElementById('employmentHistory').appendChild(newEmployment);
            });

            // Add education fields
            let educationCount = 1;
            document.getElementById('addEducation').addEventListener('click', function() {
                educationCount++;
                const newEducation = document.createElement('div');
                newEducation.className = 'education-entry';
                newEducation.innerHTML = `
                    <div class="form-group">
                        <label for="degree${educationCount}">Degree</label>
                        <input type="text" id="degree${educationCount}" name="degree[]">
                    </div>
                    <div class="form-group">
                        <label for="institution${educationCount}">Institution</label>
                        <input type="text" id="institution${educationCount}" name="institution[]">
                    </div>
                    <div class="form-group">
                        <label for="educationYear${educationCount}">Year</label>
                        <input type="text" id="educationYear${educationCount}" name="educationYear[]">
                    </div>
                `;
                document.getElementById('educationHistory').appendChild(newEducation);
            });

            function updateResumePreview() {
                const fullName = document.getElementById('fullName').value || 'Your Name';
                const address = document.getElementById('address').value || '';
                const phone = document.getElementById('phone').value || '';
                const email = document.getElementById('email').value || '';
                const profile = document.getElementById('profile').value || 'Your professional summary will appear here.';
                
                // Employment History
                let employmentHtml = '';
                const jobTitles = document.getElementsByName('jobTitle[]');
                const companies = document.getElementsByName('company[]');
                const jobDescriptions = document.getElementsByName('jobDescription[]');
                
                for(let i = 0; i < jobTitles.length; i++) {
                    if(jobTitles[i].value || companies[i].value || jobDescriptions[i].value) {
                        employmentHtml += `
                            <div class="employment-entry">
                                <p><strong>${jobTitles[i].value || 'Job Title'}</strong>, ${companies[i].value || 'Company'}</p>
                                <p>${jobDescriptions[i].value || 'Job description'}</p>
                            </div>
                        `;
                    }
                }
                
                // Education
                let educationHtml = '';
                const degrees = document.getElementsByName('degree[]');
                const institutions = document.getElementsByName('institution[]');
                const educationYears = document.getElementsByName('educationYear[]');
                
                for(let i = 0; i < degrees.length; i++) {
                    if(degrees[i].value || institutions[i].value || educationYears[i].value) {
                        educationHtml += `
                            <div class="education-entry">
                                <p><strong>${degrees[i].value || 'Degree'}</strong>, ${institutions[i].value || 'Institution'} (${educationYears[i].value || 'Year'})</p>
                            </div>
                        `;
                    }
                }
                
                // Skills
                const skills = document.getElementById('skills').value || '';
                let skillsHtml = '';
                if(skills) {
                    skillsHtml = `
                        <h2>Skills</h2>
                        <ul>
                            ${skills.split(',').map(skill => `<li>${skill.trim()}</li>`).join('')}
                        </ul>
                    `;
                }
                
                // Build the complete resume
                document.getElementById('resumeOutput').innerHTML = `
                    <h1>${fullName}</h1>
                    <div class="contact-info">
                        ${address ? address + '<br>' : ''}
                        ${phone ? phone + '<br>' : ''}
                        ${email ? email : ''}
                    </div>
                    
                    <h2>Profile</h2>
                    <p>${profile.replace(/\n/g, '<br>')}</p>
                    
                    ${employmentHtml ? '<h2>Employment History</h2>' + employmentHtml : ''}
                    
                    ${educationHtml ? '<h2>Education</h2>' + educationHtml : ''}
                    
                    ${skillsHtml}
                `;
            }
        });
    </script>
</body>
</html>