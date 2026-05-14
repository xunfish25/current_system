<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /current-system/");
    exit;
}

$db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '');
$stmt = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Read role from GET param if passed from the Dashboard
$requestedRole = $_GET['role'] ?? 'Studio_Owner';
$roleDisplay = ($requestedRole === 'Supplier') ? 'Supplier' : 'Studio Owner';

// Check if user already has an application FOR THIS ROLE
require_once __DIR__ . '/../../Models/ComplianceModel.php';
$complianceModel = new \App\Models\ComplianceModel($db);
$existingApp = $complianceModel->getApplicationByUserId($_SESSION['user_id'], $requestedRole);

if ($existingApp) {
    header("Location: /current-system/my-application?role=" . urlencode($requestedRole));
    exit;
}

$firstName = $user['first_name'] ?? '';
$lastName = $user['last_name'] ?? '';
$fullName = trim($firstName . ' ' . $lastName);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Ascension | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Inter', sans-serif;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 700px;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h1 {
            color: #ffffff;
            margin-top: 0;
            font-size: 24px;
        }

        h3 {
            color: #ffffff;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 1px solid #30363d;
            padding-bottom: 10px;
        }

        p.desc {
            color: #8b949e;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .form-row {
            display: flex;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 24px;
            flex: 1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"], select {
            width: 100%;
            padding: 12px;
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #58a6ff;
        }

        input[readonly] {
            background-color: #1c2128;
            color: #8b949e;
            cursor: not-allowed;
        }

        .file-upload {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 80px;
            border: 2px dashed #30363d;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.02);
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: #58a6ff;
            background-color: rgba(88, 166, 255, 0.05);
        }

        .file-upload input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload span {
            color: #8b949e;
            font-size: 13px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #238636;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 20px;
        }

        button:hover {
            background-color: #2ea043;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .back-link {
                font-size: 12px;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Apply as <?= htmlspecialchars($roleDisplay) ?></h1>
            <a href="/current-system/homepage" style="color: #10b981; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 5px;">
                ← Back to Homepage
            </a>
        </div>
        <p class="desc">To unlock the Management Command Center as a <?= htmlspecialchars($roleDisplay) ?>, please fill out your business profile and submit your legal compliance packet.</p>

        <form id="complianceForm" enctype="multipart/form-data">
            <!-- Hidden field strictly locks the role to whatever button they clicked -->
            <input type="hidden" name="role_requested" value="<?= htmlspecialchars($requestedRole) ?>">

            <h3>General Profile</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($fullName) ?>" readonly autocomplete="name">
                </div>
                <div class="form-group">
                    <label for="contact_details">Contact Details</label>
                    <input type="text" id="contact_details" name="contact_details" required placeholder="e.g. +63 912 345 6789" autocomplete="tel">
                </div>
            </div>

            <div class="form-group">
                <label for="business_name">Business Name</label>
                <input type="text" id="business_name" name="business_name" required placeholder="Registered Business Name" autocomplete="organization">
            </div>

            <h3>Business Address</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="region">Region</label>
                    <select id="region" name="region" required onchange="loadProvinces()" autocomplete="off">
                        <option value="">Select Region</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="province">Province</label>
                    <select id="province" name="province" required onchange="loadCities()" autocomplete="off">
                        <option value="">Select Province</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="city">City/Municipality</label>
                    <select id="city" name="city" required onchange="loadBarangays()" autocomplete="off">
                        <option value="">Select City</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="barangay">Barangay</label>
                    <select id="barangay" name="barangay" required autocomplete="off">
                        <option value="">Select Barangay</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 0.4;">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" required autocomplete="postal-code">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="street_address">Street Name, Building, House No. (Optional)</label>
                    <input type="text" id="street_address" name="street_address" placeholder="e.g. Unit 4, Building 5, Acme Street" autocomplete="street-address">
                </div>
            </div>

            <h3>Legal Compliance Documents</h3>
            <div class="form-group">
                <label for="dti">DTI Certificate (PDF, PNG, JPG)</label>
                <div class="file-upload">
                    <input type="file" id="dti" name="dti" accept="application/pdf,image/png,image/jpeg" required onchange="updateLabel(this)">
                    <span>Click or drag to upload DTI</span>
                </div>
            </div>

            <div class="form-group">
                <label for="mayors_permit">Mayor's Permit (PDF, PNG, JPG)</label>
                <div class="file-upload">
                    <input type="file" id="mayors_permit" name="mayors_permit" accept="application/pdf,image/png,image/jpeg" required onchange="updateLabel(this)">
                    <span>Click or drag to upload Mayor's Permit</span>
                </div>
            </div>

            <div class="form-group">
                <label for="form_2303">BIR Form 2303 (PDF, PNG, JPG)</label>
                <div class="file-upload">
                    <input type="file" id="form_2303" name="form_2303" accept="application/pdf,image/png,image/jpeg" required onchange="updateLabel(this)">
                    <span>Click or drag to upload Form 2303</span>
                </div>
            </div>

            <button type="button" onclick="submitPacket()">Submit Application</button>
        </form>
    </div>

    <script>
        // Use the official Philippine Standard Geographic Code (PSGC) API
        document.addEventListener('DOMContentLoaded', () => {
            fetch('https://psgc.gitlab.io/api/regions')
                .then(response => response.json())
                .then(data => {
                    // Sort regions alphabetically
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    const regionSelect = document.getElementById('region');
                    data.forEach(region => {
                        regionSelect.innerHTML += `<option value="${region.code}">${region.name}</option>`;
                    });
                })
                .catch(err => console.error('Error fetching regions:', err));
        });

        function loadProvinces() {
            const regionCode = document.getElementById('region').value;
            const provinceSelect = document.getElementById('province');
            provinceSelect.innerHTML = '<option value="">Select Province</option>';
            document.getElementById('city').innerHTML = '<option value="">Select City</option>';
            document.getElementById('barangay').innerHTML = '<option value="">Select Barangay</option>';
            
            if (!regionCode) return;

            fetch(`https://psgc.gitlab.io/api/regions/${regionCode}/provinces`)
                .then(res => res.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    data.forEach(prov => {
                        provinceSelect.innerHTML += `<option value="${prov.code}">${prov.name}</option>`;
                    });
                });
        }

        function loadCities() {
            const provinceCode = document.getElementById('province').value;
            const citySelect = document.getElementById('city');
            citySelect.innerHTML = '<option value="">Select City</option>';
            document.getElementById('barangay').innerHTML = '<option value="">Select Barangay</option>';
            
            if (!provinceCode) return;

            fetch(`https://psgc.gitlab.io/api/provinces/${provinceCode}/cities-municipalities`)
                .then(res => res.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    data.forEach(city => {
                        citySelect.innerHTML += `<option value="${city.code}">${city.name}</option>`;
                    });
                });
        }

        function loadBarangays() {
            const cityCode = document.getElementById('city').value;
            const barangaySelect = document.getElementById('barangay');
            barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
            
            if (!cityCode) return;

            fetch(`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays`)
                .then(res => res.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    data.forEach(brgy => {
                        barangaySelect.innerHTML += `<option value="${brgy.code}">${brgy.name}</option>`;
                    });
                });
        }

        function updateLabel(input) {
            const fileName = input.files[0]?.name;
            if (fileName) {
                input.nextElementSibling.textContent = fileName;
                input.nextElementSibling.style.color = '#58a6ff';
            }
        }

        async function submitPacket() {
            const form = document.getElementById('complianceForm');
            if(!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const button = form.querySelector('button');
            const originalText = button.textContent;
            button.textContent = 'Submitting...';
            button.disabled = true;

            const formData = new FormData(form);
            
            // Convert PSGC numerical codes to actual textual names
            const regionSelect = document.getElementById('region');
            if (regionSelect.selectedIndex > 0) formData.set('region', regionSelect.options[regionSelect.selectedIndex].text);
            
            const provinceSelect = document.getElementById('province');
            if (provinceSelect.selectedIndex > 0) formData.set('province', provinceSelect.options[provinceSelect.selectedIndex].text);
            
            const citySelect = document.getElementById('city');
            if (citySelect.selectedIndex > 0) formData.set('city', citySelect.options[citySelect.selectedIndex].text);
            
            const barangaySelect = document.getElementById('barangay');
            if (barangaySelect.selectedIndex > 0) formData.set('barangay', barangaySelect.options[barangaySelect.selectedIndex].text);

            try {
                const response = await fetch('/current-system/api/compliance/upload', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    window.location.href = result.redirect;
                } else {
                    alert('Error: ' + result.message);
                    button.textContent = originalText;
                    button.disabled = false;
                }
            } catch (err) {
                alert('An error occurred during submission.');
                console.error(err);
                button.textContent = originalText;
                button.disabled = false;
            }
        }
    </script>
</body>
</html>
