<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /current-system/");
    exit;
}

require_once __DIR__ . '/../../Models/ComplianceModel.php';
$db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '');
$complianceModel = new \App\Models\ComplianceModel($db);
$requestedRole = $_GET['role'] ?? null;
$application = $complianceModel->getApplicationByUserId($_SESSION['user_id'], $requestedRole);

if (!$application) {
    $redirectUrl = "/current-system/compliance";
    if ($requestedRole) {
        $redirectUrl .= "?role=" . urlencode($requestedRole);
    }
    header("Location: " . $redirectUrl);
    exit;
}

$status = $application['status'];
$adminNotes = $application['admin_notes'] ?? '';
$roleRequested = $application['role_requested'];
$roleDisplay = ($roleRequested === 'Supplier') ? 'Supplier' : 'Studio Owner';
$docs = json_decode($application['documents_json'], true);
$profile = json_decode($application['profile_json'] ?? '{}', true);

$badgeClass = 'badge-pending';
$statusText = 'Pending Review';
if ($status === 'approved') {
    $badgeClass = 'badge-approved';
    $statusText = 'Approved';
} elseif ($status === 'revision') {
    $badgeClass = 'badge-revision';
    $statusText = 'Revision Required';
} elseif ($status === 'rejected') {
    $badgeClass = 'badge-rejected';
    $statusText = 'Rejected';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status | Heartifact</title>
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
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .badge {
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-pending { background-color: #d29922; color: #ffffff; }
        .badge-approved { background-color: #238636; color: #ffffff; }
        .badge-revision { background-color: #da3633; color: #ffffff; }
        .badge-rejected { background-color: #21262d; color: #8b949e; }

        .notes-box {
            background-color: #4b1b1b;
            border: 1px solid #da3633;
            color: #ff7b72;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .notes-box strong {
            color: #ffffff;
            display: block;
            margin-bottom: 10px;
        }

        h3 {
            color: #ffffff;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 1px solid #30363d;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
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

        .text-input {
            width: 100%;
            padding: 12px;
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }
        .text-input:focus {
            outline: none;
            border-color: #58a6ff;
        }

        .file-upload span {
            color: #8b949e;
            font-size: 13px;
        }

        .file-upload.disabled {
            border-color: #21262d;
            background-color: #0d1117;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .file-upload.disabled input {
            cursor: not-allowed;
            pointer-events: none;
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
        
        button:disabled {
            background-color: #21262d;
            color: #8b949e;
            cursor: not-allowed;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #58a6ff;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .back-link {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>
                Application Status
                <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
            </h1>
            <a href="/current-system/homepage" style="color: #10b981; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 5px;">
                ← Back to Homepage
            </a>
        </div>
        
        <p style="color: #8b949e; font-size: 14px; margin-bottom: 30px;">Role Requested: <strong><?= htmlspecialchars($roleDisplay) ?></strong></p>

        <?php if ($status === 'revision' && !empty($adminNotes)): ?>
            <div class="notes-box">
                <strong>⚠️ Revision Required</strong>
                <?= nl2br(htmlspecialchars($adminNotes)) ?>
            </div>
        <?php endif; ?>

        <form id="revisionForm" enctype="multipart/form-data">
            <?php if ($status === 'revision'): ?>
                <h3>General Profile & Location</h3>
                <p style="font-size: 13px; color: #8b949e; margin-bottom: 20px;">
                    Update your business details below if requested by the Admin.
                </p>
                
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Contact Details</label>
                    <input type="text" name="contact_details" value="<?= htmlspecialchars($profile['contact_details'] ?? '') ?>" class="text-input">
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Business Name</label>
                    <input type="text" name="business_name" value="<?= htmlspecialchars($profile['business_name'] ?? '') ?>" class="text-input">
                </div>
                
                <div style="display:flex; gap:15px; margin-bottom:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Region</label>
                        <select id="region" name="region" class="text-input" onchange="loadProvinces()">
                            <option value="<?= htmlspecialchars($profile['region'] ?? '') ?>"><?= htmlspecialchars($profile['region'] ?? 'Select Region') ?></option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Province</label>
                        <select id="province" name="province" class="text-input" onchange="loadCities()">
                            <option value="<?= htmlspecialchars($profile['province'] ?? '') ?>"><?= htmlspecialchars($profile['province'] ?? 'Select Province') ?></option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; gap:15px; margin-bottom:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>City</label>
                        <select id="city" name="city" class="text-input" onchange="loadBarangays()">
                            <option value="<?= htmlspecialchars($profile['city'] ?? '') ?>"><?= htmlspecialchars($profile['city'] ?? 'Select City') ?></option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Barangay</label>
                        <select id="barangay" name="barangay" class="text-input">
                            <option value="<?= htmlspecialchars($profile['barangay'] ?? '') ?>"><?= htmlspecialchars($profile['barangay'] ?? 'Select Barangay') ?></option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; gap:15px; margin-bottom:15px;">
                    <div class="form-group" style="flex:0.4;">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code" value="<?= htmlspecialchars($profile['postal_code'] ?? '') ?>" class="text-input">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Street Address</label>
                        <input type="text" name="street_address" value="<?= htmlspecialchars($profile['street_address'] ?? '') ?>" class="text-input">
                    </div>
                </div>
            <?php else: ?>
                <h3>General Profile</h3>
                <div style="background-color: #0d1117; padding: 15px; border-radius: 6px; border: 1px solid #30363d; font-size: 14px; line-height: 1.6; margin-bottom:20px;">
                    <strong>Business Name:</strong> <?= htmlspecialchars($profile['business_name'] ?? 'N/A') ?><br>
                    <strong>Contact Details:</strong> <?= htmlspecialchars($profile['contact_details'] ?? 'N/A') ?><br>
                    <strong>Location:</strong> <?= htmlspecialchars(($profile['street_address'] ?? '') . ', ' . ($profile['barangay'] ?? '') . ', ' . ($profile['city'] ?? '') . ', ' . ($profile['province'] ?? '') . ', ' . ($profile['region'] ?? '') . ' ' . ($profile['postal_code'] ?? '')) ?>
                </div>
            <?php endif; ?>

            <h3>Legal Compliance Documents</h3>
            <p style="font-size: 13px; color: #8b949e; margin-bottom: 20px;">
                <?php if ($status === 'revision'): ?>
                    Please upload the corrected documents below. Leave the input blank if the previous document was acceptable.
                <?php else: ?>
                    Your documents are locked while in the "<?= $statusText ?>" state.
                <?php endif; ?>
            </p>

            <?php
            $fields = [
                'dti' => 'DTI Certificate',
                'mayors_permit' => "Mayor's Permit",
                'form_2303' => 'BIR Form 2303'
            ];
            $isDisabled = ($status !== 'revision');
            
            foreach ($fields as $key => $label): ?>
            <div class="form-group">
                <label><?= $label ?> (PDF, PNG, JPG)</label>
                <div class="file-upload <?= $isDisabled ? 'disabled' : '' ?>">
                    <input type="file" name="<?= $key ?>" accept="application/pdf,image/png,image/jpeg" <?= $isDisabled ? 'disabled' : '' ?> onchange="updateLabel(this)">
                    <span>
                        <?php if (isset($docs[$key])): ?>
                            Document submitted. <?= $isDisabled ? 'Locked.' : 'Click to replace.' ?>
                        <?php else: ?>
                            Click or drag to upload <?= $label ?>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if ($status === 'revision'): ?>
                <button type="button" onclick="submitRevisions()">Submit Revisions</button>
            <?php endif; ?>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('region')) {
                fetch('https://psgc.gitlab.io/api/regions')
                    .then(res => res.json())
                    .then(data => {
                        data.sort((a, b) => a.name.localeCompare(b.name));
                        const regionSelect = document.getElementById('region');
                        data.forEach(region => {
                            regionSelect.innerHTML += `<option value="${region.code}">${region.name}</option>`;
                        });
                    })
                    .catch(err => console.error('Error fetching regions:', err));
            }
        });

        function loadProvinces() {
            const regionCode = document.getElementById('region').value;
            const provinceSelect = document.getElementById('province');
            provinceSelect.innerHTML = '<option value="">Select Province</option>';
            document.getElementById('city').innerHTML = '<option value="">Select City</option>';
            document.getElementById('barangay').innerHTML = '<option value="">Select Barangay</option>';
            
            if (!regionCode || isNaN(regionCode)) return;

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
            
            if (!provinceCode || isNaN(provinceCode)) return;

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
            
            if (!cityCode || isNaN(cityCode)) return;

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

        async function submitRevisions() {
            const form = document.getElementById('revisionForm');
            const button = form.querySelector('button');
            const originalText = button.textContent;
            button.textContent = 'Submitting...';
            button.disabled = true;

            const formData = new FormData(form);
            
            // Convert PSGC numerical codes to actual textual names if the user selected a new location
            const regionSelect = document.getElementById('region');
            if (regionSelect && regionSelect.selectedIndex > 0) formData.set('region', regionSelect.options[regionSelect.selectedIndex].text);
            
            const provinceSelect = document.getElementById('province');
            if (provinceSelect && provinceSelect.selectedIndex > 0) formData.set('province', provinceSelect.options[provinceSelect.selectedIndex].text);
            
            const citySelect = document.getElementById('city');
            if (citySelect && citySelect.selectedIndex > 0) formData.set('city', citySelect.options[citySelect.selectedIndex].text);
            
            const barangaySelect = document.getElementById('barangay');
            if (barangaySelect && barangaySelect.selectedIndex > 0) formData.set('barangay', barangaySelect.options[barangaySelect.selectedIndex].text);

            // In a revision, they might only be updating the text fields. No need to mandate a file upload.

            try {
                const response = await fetch('/current-system/api/compliance/upload', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    alert(result.message);
                    window.location.reload();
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
