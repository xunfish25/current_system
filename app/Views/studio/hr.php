<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR & Staffing | My Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0d1117; color: #c9d1d9; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: #161b22; padding: 20px 40px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #58a6ff; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; display: flex; gap: 30px; }
        .col-left { flex: 1; }
        .col-right { flex: 2; }
        .panel { background-color: #161b22; border: 1px solid #30363d; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .panel h2 { margin-top: 0; font-size: 18px; border-bottom: 1px solid #30363d; padding-bottom: 10px; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #8b949e; }
        .form-group input, .form-group textarea { width: 100%; box-sizing: border-box; padding: 10px; background-color: #0d1117; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px; font-family: inherit; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .btn { background-color: #238636; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.2s; }
        .btn:hover { background-color: #2ea043; }

        /* Multi-section form styles */
        .form-section {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .form-section legend {
            font-size: 14px;
            font-weight: 600;
            color: #58a6ff;
            padding: 0 10px;
            background: #161b22;
        }
        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .form-group.half { flex: 1 1 48%; }
        .form-group.third { flex: 1 1 30%; }
        .form-group.quarter { flex: 1 1 22%; }
        .form-group select[multiple] { overflow-y: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #30363d; }
        th { color: #8b949e; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-open { background-color: #2ea043; color: white; }
        .badge-closed { background-color: #da3633; color: white; }
        .badge-pending { background-color: #d29922; color: white; }
        .badge-hired { background-color: #2ea043; color: white; }
        .badge-interview { background-color: #0369a1; color: white; }
        .badge-invited { background-color: #7c3aed; color: white; }
        .badge-interviewing { background-color: #0891b2; color: white; }

        .btn-sm { padding: 4px 8px; font-size: 12px; border-radius: 4px; border: none; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-hire { background-color: #238636; color: white; }
        .btn-hire:hover { background-color: #2ea043; }
        .btn-view { background-color: #21262d; border: 1px solid #363f4a; color: #c9d1d9; }
        .btn-view:hover { background-color: #30363d; }
        .hidden { display: none; }
        .block { display: block; }
        .toast { position: fixed; bottom: 20px; right: 20px; background-color: #2ea043; color: white; padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.5); transform: translateY(100px); opacity: 0; transition: all 0.3s ease; z-index: 1000; }
        .toast.show { transform: translateY(0); opacity: 1; }
    </style>
</head>
<body>

    <div class="header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <h1>HR & Staffing Management</h1>
            <span class="badge badge-open"><?= isset($entityData['jobs']) ? count($entityData['jobs']) : 0 ?> Active Postings</span>
        </div>
        <div style="display: flex; align-items: center; gap: 20px;">
            <a href="/current-system/studio/dashboard">&larr; Back to Dashboard</a>
            <button id="headerCreateBtn" class="btn" style="width: auto; background-color: #10b981;" onclick="showJobForm()">+ Create New Job</button>
        </div>
    </div>

    <div id="toast" class="toast">Job posted successfully!</div>

    <div class="container block" id="hr-dashboard">
        <div style="width: 100%;">
            <div class="panel">
                <h2>Active Postings</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Applicants</th>
                            <th>Closing Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($entityData['jobs']) && !empty($entityData['jobs'])): ?>
                            <?php foreach ($entityData['jobs'] as $job): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #c9d1d9;"><?= htmlspecialchars($job['title']) ?></div>
                                        <div style="font-size: 12px; color: #8b949e; margin-top: 4px;">
                                            <?= htmlspecialchars($job['openings']) ?> opening(s) • 
                                            <?= htmlspecialchars($job['pay_period']) ?>
                                            <?php if ($job['hide_pay'] == 0): ?>
                                                • ₱<?= number_format($job['min_pay'], 0) ?> - ₱<?= number_format($job['max_pay'], 0) ?>
                                            <?php else: ?>
                                                • Pay Undisclosed
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #238636; color: white;">
                                            <?= (int)$job['applicant_count'] ?> Applicants
                                        </span>
                                    </td>
                                    <td>
                                        <?= date('M j, Y', strtotime($job['closing_date'])) ?>
                                        <div style="font-size: 12px; color: #8b949e;">
                                            <?= $job['display_status'] ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        if ($job['display_status'] === 'Open') {
                                            $statusClass = 'badge-open';
                                        } elseif ($job['display_status'] === 'Closed') {
                                            $statusClass = 'badge-closed';
                                        } elseif ($job['display_status'] === 'Closing Today') {
                                            $statusClass = 'badge-pending';
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= $job['display_status'] ?></span>
                                    </td>
                                    <td>
                                        <button class="btn-sm btn-view" onclick="editJob(<?= $job['id'] ?>)">Edit</button>
                                        <button class="btn-sm" style="background-color: #21262d; border: 1px solid #363f4a; color: #c9d1d9; margin-left: 5px;" onclick="toggleJobStatus(<?= $job['id'] ?>, '<?= $job['status'] === 'Open' ? 'Closed' : 'Open' ?>')">
                                            <?= $job['status'] === 'Open' ? 'Close' : 'Reopen' ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 60px 20px;">
                                    <div style="color: #8b949e; font-size: 16px;">No active job postings found. Start by creating one!</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="applications-section">
                    <h2>Job Applications</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Candidate</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Applied</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (isset($entityData['applications']) && !empty($entityData['applications'])): ?>
                            <?php foreach ($entityData['applications'] as $application): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #c9d1d9;"><?= htmlspecialchars($application['full_name']) ?></div>
                                        <div style="font-size: 12px; color: #8b949e;"><?= htmlspecialchars($application['email']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($application['job_title']) ?></td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        switch (strtolower($application['status'])) {
                                            case 'pending':
                                                $statusClass = 'badge-pending';
                                                break;
                                            case 'hired':
                                                $statusClass = 'badge-hired';
                                                break;
                                            case 'invited':
                                                $statusClass = 'badge-invited';
                                                break;
                                            case 'interviewing':
                                                $statusClass = 'badge-interviewing';
                                                break;
                                            default:
                                                $statusClass = 'badge-pending';
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($application['status']) ?></span>
                                    </td>
                                    <td><?= date('M j, Y', strtotime($application['created_at'])) ?></td>
                                    <td>
                                        <button class="btn-sm btn-view" onclick="viewCandidateDetails(<?= $application['id'] ?>)">View</button>
                                        <?php 
                                        // Debug: Show current status
                                        echo "<!-- Status: '" . $application['status'] . "' -->";
                                        
                                        // Case-insensitive status check
                                        $currentStatus = $application['status'];
                                        $allowedStatuses = ['Pending', 'Invited', 'Interviewing', 'pending', 'invited', 'interviewing'];
                                        
                                        if (in_array($currentStatus, $allowedStatuses)): 
                                        ?>
                                            <?php if (strcasecmp($currentStatus, 'Pending') === 0): ?>
                                                <button class="btn-sm btn-hire" style="margin-left: 5px;" onclick="openInterviewModal(<?= $application['id'] ?>)">Interview</button>
                                            <?php endif; ?>
                                            <button class="btn-sm btn-hire" style="margin-left: 5px;" onclick="hireCandidate(<?= $application['id'] ?>)">Hire</button>
                                            <button class="btn-sm" style="margin-left: 5px; background-color: #da3633; color: white;" onclick="rejectCandidate(<?= $application['id'] ?>)">Reject</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center; color: #8b949e; padding: 20px;">No applications yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                    </table>
                </div>
            </div>

            <!-- Employee List Section -->
            <div class="panel" style="margin-top: 30px;">
                <h2>Employee List</h2>
                <div class="employee-section">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Date Hired</th>
                                <th>Status</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (isset($entityData['employees']) && !empty($entityData['employees'])): ?>
                            <?php foreach ($entityData['employees'] as $employee): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #c9d1d9;"><?= htmlspecialchars($employee['full_name']) ?></div>
                                        <div style="font-size: 12px; color: #8b949e;"><?= htmlspecialchars($employee['email']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($employee['job_title']) ?></td>
                                    <td><?= date('M j, Y', strtotime($employee['hired_at'])) ?></td>
                                    <td><span class="badge badge-hired">Active</span></td>
                                    <td>
                                        <button class="btn-sm btn-view" onclick="openPermissionsModal(<?= $employee['user_id'] ?>, '<?= htmlspecialchars($employee['full_name'], ENT_QUOTES) ?>')">Manage</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center; color: #8b949e; padding: 20px;">No employees yet. Hire candidates from the applications above.</td></tr>
                        <?php endif; ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container" id="job-form" style="display: none;">
        <div style="width: 100%; max-width: 900px; margin: 0 auto;">
            <button class="btn btn-view" style="width: auto; margin-bottom: 20px;" onclick="showDashboard()">&larr; Back to HR Dashboard</button>
            <div class="panel">
                <h2 id="jobFormTitle">Post a New Job</h2>
                <form id="jobCreateForm" class="grid-form">
                    <input type="hidden" id="jobId" name="id">
                    
                    <fieldset class="form-section">
                        <legend>Section A: Basic Information</legend>
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="title">Job Title</label>
                                <input type="text" id="title" placeholder="e.g., Lead Photographer" required>
                            </div>
                            <div class="form-group quarter">
                                <label for="openings">Openings</label>
                                <input type="number" id="openings" value="1" min="1" required>
                            </div>
                            <div class="form-group quarter">
                                <label for="closing_date">Closing Date</label>
                                <input type="date" id="closing_date" required>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Section B: Compensation & Schedule</legend>
                        <div class="form-row">
                            <div class="form-group third">
                                <label for="min_pay">Min Pay (₱)</label>
                                <input type="number" id="min_pay" step="0.01" min="0" required>
                            </div>
                            <div class="form-group third">
                                <label for="max_pay">Max Pay (₱)</label>
                                <input type="number" id="max_pay" step="0.01" min="0" required>
                            </div>
                            <div class="form-group third">
                                <label for="pay_period">Pay Period</label>
                                <select id="pay_period" required>
                                    <option>Hour</option>
                                    <option>Day</option>
                                    <option>Week</option>
                                    <option selected>Month</option>
                                    <option>Year</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #30363d;">
                            <div class="form-group" style="width: 100%; margin-bottom: 0;">
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                    <input type="checkbox" id="hide_pay" value="1">
                                    Do not show pay to job seeker (Pay will be shown as 'Undisclosed')
                                </label>
                            </div>
                        </div>
                        <div class="form-row" style="margin-top: 15px;">
                            <div class="form-group third">
                                <label>Workweek</label>
                                <div style="display: flex; gap: 10px; margin-top: 5px;">
                                    <label><input type="checkbox" id="workweek_full" name="workweek" value="Full-Time" checked> Full-Time</label>
                                    <label><input type="checkbox" id="workweek_part" name="workweek" value="Part-Time"> Part-Time</label>
                                </div>
                            </div>
                            <div class="form-group third">
                                <label for="shift">Shift</label>
                                <select id="shift" multiple size="3" style="height: 60px;">
                                    <option value="Day" selected>Day</option>
                                    <option value="Evening">Evening</option>
                                    <option value="Night">Night</option>
                                    <option value="Weekend">Weekend</option>
                                    <option value="Varied">Varied</option>
                                </select>
                            </div>
                            <div class="form-group third">
                                <label>Duration</label>
                                <div style="display: flex; flex-direction: column; gap: 5px; margin-top: 5px;">
                                    <label><input type="radio" id="duration_regular" name="duration" value="Regular Hire" checked> Regular Hire</label>
                                    <label><input type="radio" id="duration_temp" name="duration" value="Temp to Hire"> Temp to Hire</label>
                                    <label><input type="radio" id="duration_temporary" name="duration" value="Temporary"> Temporary</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Section C: Qualifications & Requirements</legend>
                        <div class="form-row">
                            <div class="form-group third">
                                <label for="min_education">Minimum Education</label>
                                <select id="min_education">
                                    <option>High School</option>
                                    <option>Associate Degree</option>
                                    <option selected>Bachelor's Degree</option>
                                    <option>Master's Degree</option>
                                </select>
                            </div>
                            <div class="form-group third">
                                <label>Experience Needed</label>
                                <div style="display: flex; gap: 5px;">
                                    <div style="width:50%;">
                                        <label for="exp_years" style="font-size: 12px; margin-bottom: 2px; display: block;">Years</label>
                                        <input type="number" id="exp_years" placeholder="Yrs" min="0" style="width:100%;">
                                    </div>
                                    <div style="width:50%;">
                                        <label for="exp_months" style="font-size: 12px; margin-bottom: 2px; display: block;">Months</label>
                                        <input type="number" id="exp_months" placeholder="Mos" min="0" max="11" style="width:100%;">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group third">
                                <label for="supervisory">Supervisory Exp?</label>
                                <select id="supervisory">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 15px;">
                            <label for="license">License / Certification</label>
                            <input type="text" id="license" placeholder="e.g. Certified Professional Photographer (CPP)">
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Section D: Job Description & Responsibilities</legend>
                        <div class="form-group">
                            <label for="description" style="margin-bottom: 8px;">Job Description (Overview)</label>
                            <textarea id="description" placeholder="Provide a high-level overview of the role and the studio environment..." required style="min-height: 80px;"></textarea>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label style="margin-bottom: 8px;">Key Responsibilities</label>
                            <div id="responsibilities_container">
                                <div class="resp-item" style="display: flex; gap: 10px; margin-bottom: 10px;">
                                    <input type="text" class="resp-input" placeholder="e.g. Conduct professional portrait sessions" required>
                                    <button type="button" class="btn-sm btn-view" style="color: #da3633; border-color: #da3633; padding: 0 12px;" onclick="this.parentElement.remove()">X</button>
                                </div>
                            </div>
                            <button type="button" class="btn-sm" style="background-color: #21262d; border: 1px solid #363f4a; color: #c9d1d9; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-top: 5px;" onclick="addResponsibility()">+ Add Responsibility</button>
                        </div>
                    </fieldset>

                    <button type="submit" class="btn" style="background-color: #10b981;">Publish Job Posting</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        
        function showJobForm() {
            document.getElementById("hr-dashboard").style.display = "none";
            document.getElementById("job-form").style.display = "block";
            document.getElementById("headerCreateBtn").style.display = "none";
        }
        
        function showDashboard() {
            document.getElementById("hr-dashboard").style.display = "block";
            document.getElementById("job-form").style.display = "none";
            document.getElementById("headerCreateBtn").style.display = "inline-block";
        }
        
        function toggleView(viewId, reset = true) {
            var dashboard = document.getElementById('hr-dashboard');
            var form = document.getElementById('job-form');
            var headerBtn = document.getElementById('headerCreateBtn');
            
            if (viewId === 'job-form') {
                dashboard.style.display = 'none';
                form.style.display = 'block';
                headerBtn.style.display = 'none';
            } else {
                dashboard.style.display = 'block';
                form.style.display = 'none';
                headerBtn.style.display = 'inline-block';
                if (reset) resetJobForm();
            }
        }

        async function editJob(jobId) {
            try {
                const response = await fetch(`/current-system/api/studio/job/${jobId}`);
                const data = await response.json();
                
                if (data.success) {
                    const job = data.job;
                    
                    // Update form title
                    document.getElementById('jobFormTitle').textContent = 'Update Job Posting';
                    
                    // Fill form with job data
                    const jobIdEl = document.getElementById('jobId');
                    if (jobIdEl) jobIdEl.value = job.id;
                    
                    const titleEl = document.getElementById('title');
                    if (titleEl) titleEl.value = job.title;
                    
                    const openingsEl = document.getElementById('openings');
                    if (openingsEl) openingsEl.value = job.openings || 1;
                    
                    const closingDateEl = document.getElementById('closing_date');
                    if (closingDateEl) closingDateEl.value = job.closing_date || '';
                    
                    const minPayEl = document.getElementById('min_pay');
                    if (minPayEl) minPayEl.value = job.min_pay || '';
                    
                    const maxPayEl = document.getElementById('max_pay');
                    if (maxPayEl) maxPayEl.value = job.max_pay || '';
                    
                    const hidePayEl = document.getElementById('hide_pay');
                    if (hidePayEl) hidePayEl.checked = job.hide_pay == 1;
                    
                    const payPeriodEl = document.getElementById('pay_period');
                    if (payPeriodEl) payPeriodEl.value = job.pay_period || 'Monthly';
                    
                    const durationEl = document.getElementById('duration');
                    if (durationEl) durationEl.value = job.duration || '';
                    
                    const minExpYearsEl = document.getElementById('min_experience_years');
                    if (minExpYearsEl) minExpYearsEl.value = job.min_experience_years || 0;
                    
                    const descriptionEl = document.getElementById('description');
                    if (descriptionEl) descriptionEl.value = job.description || '';
                    
                    // Handle workweek checkboxes
                    const workweekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                    workweekDays.forEach(day => {
                        const checkbox = document.getElementById(day);
                        if (checkbox) {
                            checkbox.checked = job.workweek && job.workweek.includes(day.charAt(0).toUpperCase() + day.slice(1));
                        }
                    });
                    
                    // Handle shift checkboxes
                    const shifts = ['Day', 'Evening', 'Night', 'Weekend', 'Varied'];
                    shifts.forEach(shift => {
                        const checkbox = document.getElementById(shift.toLowerCase());
                        if (checkbox) {
                            checkbox.checked = job.shift && job.shift.includes(shift);
                        }
                    });
                    
                    // Handle responsibilities
                    const responsibilitiesContainer = document.getElementById('responsibilities_container');
                    responsibilitiesContainer.innerHTML = '';
                    
                    let responsibilities = [];
                    try {
                        responsibilities = JSON.parse(job.responsibilities || '[]');
                    } catch (e) {
                        responsibilities = job.responsibilities ? [job.responsibilities] : [];
                    }
                    
                    if (Array.isArray(responsibilities)) {
                        responsibilities.forEach(resp => {
                            const div = document.createElement('div');
                            div.className = 'resp-item';
                            div.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
                            div.innerHTML = `
                                <input type="text" class="resp-input" value="${resp.replace(/"/g, '&quot;')}" placeholder="Enter a responsibility..." required>
                                <button type="button" class="btn-sm btn-view" style="color: #da3633; border-color: #da3633; padding: 0 12px;" onclick="this.parentElement.remove()">X</button>
                            `;
                            responsibilitiesContainer.appendChild(div);
                        });
                    }
                    
                    // Show form
                    toggleView('job-form', false);
                    
                } else {
                    alert('Failed to load job data');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to load job data');
            }
        }

        function resetJobForm() {
            document.getElementById('jobCreateForm').reset();
            document.getElementById('jobId').value = '';
            document.getElementById('jobFormTitle').textContent = 'Post a New Job';
            
            // Reset responsibilities
            const responsibilitiesContainer = document.getElementById('responsibilities_container');
            responsibilitiesContainer.innerHTML = `
                <div class="resp-item" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" class="resp-input" placeholder="e.g. Conduct professional portrait sessions" required>
                    <button type="button" class="btn-sm btn-view" style="color: #da3633; border-color: #da3633; padding: 0 12px;" onclick="this.parentElement.remove()">X</button>
                </div>
            `;
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => { toast.classList.remove('show'); }, 3000);
        }

        function addResponsibility() {
            const container = document.getElementById('responsibilities_container');
            const div = document.createElement('div');
            div.className = 'resp-item';
            div.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
            div.innerHTML = `
                <input type="text" class="resp-input" placeholder="Enter a responsibility..." required>
                <button type="button" class="btn-sm btn-view" style="color: #da3633; border-color: #da3633; padding: 0 12px;" onclick="this.parentElement.remove()">X</button>
            `;
            container.appendChild(div);
        }

        document.addEventListener("DOMContentLoaded", () => {
            const today = new Date();
            today.setDate(today.getDate() + 1); // 24 hours from now
            document.getElementById('closing_date').min = today.toISOString().split('T')[0];
        });

        document.getElementById('jobCreateForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const minPay = parseFloat(document.getElementById('min_pay').value);
            const maxPay = parseFloat(document.getElementById('max_pay').value);
            if (maxPay < minPay) {
                alert("Maximum pay must be greater than or equal to minimum pay.");
                return;
            }

            const btn = e.target.querySelector('button[type="submit"]');
            const isEdit = document.getElementById('jobId').value !== '';
            const originalText = btn.textContent;
            
            btn.textContent = isEdit ? 'Updating...' : 'Publishing...';
            btn.disabled = true;

            const workweekChecked = Array.from(document.querySelectorAll('input[name="workweek"]:checked')).map(cb => cb.value);
            const shifts = Array.from(document.getElementById('shift').selectedOptions).map(opt => opt.value);
            const duration = document.querySelector('input[name="duration"]:checked').value;
            const responsibilities = Array.from(document.querySelectorAll('.resp-input')).map(input => input.value).filter(val => val.trim() !== '');

            const payload = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                responsibilities: responsibilities,
                openings: parseInt(document.getElementById('openings').value),
                closing_date: document.getElementById('closing_date').value,
                min_pay: minPay,
                max_pay: maxPay,
                hide_pay: document.getElementById('hide_pay').checked ? 1 : 0,
                pay_period: document.getElementById('pay_period').value,
                workweek: workweekChecked,
                shift: shifts,
                duration: duration,
                min_education: document.getElementById('min_education').value,
                min_experience_years: parseInt(document.getElementById('exp_years').value) || 0,
                min_experience_months: parseInt(document.getElementById('exp_months').value) || 0,
                license_certification: document.getElementById('license').value,
                supervisory_experience: parseInt(document.getElementById('supervisory').value)
            };

            // Add job ID for editing
            const jobId = document.getElementById('jobId').value;
            if (jobId) {
                payload.id = jobId;
            }

            try {
                const url = isEdit ? '/current-system/api/studio/job/update' : '/current-system/api/studio/job/create';
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await res.json();
                if (result.status === 'success') {
                    showToast(isEdit ? 'Job updated successfully!' : 'Job posted successfully!');
                    // Removed automatic reload to prevent interference
                } else {
                    alert(result.message);
                    btn.textContent = originalText;
                    btn.disabled = false;
                }
            } catch (err) {
                alert("An error occurred");
                btn.textContent = originalText;
                btn.disabled = false;
            }
        });

        async function hireCandidate(appId) {
            if (confirm("Are you sure you want to hire this candidate? This will assign them to your Studio entity.")) {
                const btn = event.target;
                btn.textContent = 'Hiring...';
                btn.disabled = true;

                const res = await fetch('/current-system/api/studio/application/hire', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ application_id: appId })
                });

                const result = await res.json();
                if (result.success) {
                    alert(result.message);
                    // Removed automatic reload to prevent interference
                } else {
                    alert(result.message);
                    btn.textContent = 'Hire';
                    btn.disabled = false;
                }
            }
        }

        let currentApplicationId = null;

        async function viewCandidateDetails(applicationId) {
            currentApplicationId = applicationId;
            
            try {
                const response = await fetch(`/current-system/api/studio/application/${applicationId}`);
                const data = await response.json();
                
                if (data.success) {
                    const app = data.application;
                    
                    // Build candidate details HTML
                    const detailsHtml = `
                        <div class="candidate-info">
                            <h3>Candidate Information</h3>
                            <p><strong>Name:</strong> ${app.full_name}</p>
                            <p><strong>Email:</strong> ${app.email}</p>
                            <p><strong>Phone:</strong> ${app.phone || 'Not provided'}</p>
                            <p><strong>Applied For:</strong> ${app.job_title}</p>
                            <p><strong>Application Date:</strong> ${new Date(app.created_at).toLocaleDateString()}</p>
                            <p><strong>Status:</strong> <span class="badge badge-${app.status.toLowerCase()}">${app.status}</span></p>
                        </div>
                        
                        <div class="candidate-info">
                            <h3>Resume</h3>
                            ${app.resume_path ? 
                                `<iframe src="/current-system/${app.resume_path}" class="pdf-viewer" title="Resume"></iframe>
                                 <p style="margin-top: 10px;">
                                     <a href="/current-system/${app.resume_path}" target="_blank" class="btn btn-view">Download Resume</a>
                                 </p>` : 
                                '<p>No resume uploaded</p>'
                            }
                        </div>
                    `;
                    
                    document.getElementById('candidateDetails').innerHTML = detailsHtml;
                    document.getElementById('candidateModal').style.display = 'block';
                } else {
                    alert('Failed to load candidate details');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to load candidate details');
            }
        }

        function closeCandidateModal() {
            document.getElementById('candidateModal').style.display = 'none';
        }

        function openInterviewModal(applicationId) {
            currentApplicationId = applicationId;
            document.getElementById('interviewApplicationId').value = applicationId;
            document.getElementById('interviewForm').reset();
            document.getElementById('interviewModal').style.display = 'block';
        }

        function scheduleInterviewFromDetails() {
            if (currentApplicationId) {
                openInterviewModal(currentApplicationId);
            } else {
                alert('No application selected. Please select an application first.');
            }
        }

        function closeInterviewModal() {
            document.getElementById('interviewModal').style.display = 'none';
        }

        function submitInterviewForm() {
            if (currentApplicationId) {
                scheduleInterview(currentApplicationId);
            } else {
                alert('No application selected');
            }
        }

        async function toggleJobStatus(jobId, newStatus) {
            if (confirm(`Are you sure you want to ${newStatus.toLowerCase()} this job posting?`)) {
                try {
                    const response = await fetch('/current-system/api/studio/job/toggle-status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: jobId, status: newStatus })
                    });

                    const result = await response.json();
                    if (result.success) {
                        showToast(`Job ${newStatus.toLowerCase()}d successfully!`);
                        // Reload the page to show updated status
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    alert('An error occurred while updating job status');
                }
            }
        }

        async function scheduleInterview(applicationId) {
            try {
                console.log('Scheduling interview for application:', applicationId);
                
                // Client-side validation
                const interviewDate = document.getElementById('interviewDate').value;
                const platform = document.getElementById('platform').value;
                
                if (!interviewDate) {
                    alert('Please select an interview date and time');
                    return;
                }
                
                if (!platform) {
                    alert('Please select a platform');
                    return;
                }
                
                const interviewData = {
                    application_id: applicationId,
                    interview_date: interviewDate,
                    platform: platform,
                    meeting_link: document.getElementById('meetingLink').value,
                    meeting_password: document.getElementById('meetingPassword').value,
                    interview_notes: document.getElementById('interviewNotes').value
                };
                
                console.log('Interview data:', interviewData);
                
                const response = await fetch('/current-system/api/studio/interview/schedule', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(interviewData)
                });
                
                console.log('Response status:', response.status);
                console.log('Response headers:', Object.fromEntries(response.headers.entries()));
                
                const responseText = await response.text();
                console.log('Raw response:', responseText);
                
                let result;
                try {
                    result = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('JSON parse error:', parseError);
                    alert('Server returned invalid response. Check console for details.');
                    return;
                }
                
                console.log('Parsed result:', result);
                
                if (result.success) {
                    alert('Interview scheduled successfully! Email sent to candidate.');
                    closeInterviewModal();
                    // Reload page to show updated status
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('Error: ' + (result.message || 'Failed to schedule interview'));
                }
            } catch (error) {
                console.error('Network error:', error);
                alert('Error: Failed to connect to server - ' + error.message);
            }
        }

        function rescheduleInterview(applicationId) {
            // Use the same modal as schedule interview but populate with existing data
            // For now, just open the schedule modal
            openInterviewModal(applicationId);
        }

        async function updateApplicationStatus(applicationId, newStatus) {
            if (confirm(`Update application status to "${newStatus}"?`)) {
                try {
                    const response = await fetch('/current-system/api/studio/application/update-status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ application_id: applicationId, status: newStatus })
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        window.location.reload();
                    } else {
                        alert('Error: ' + (result.message || 'Failed to update status'));
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error: Failed to update status');
                }
            }
        }

        async function rejectCandidate(applicationId) {
            if (confirm("Are you sure you want to reject this candidate? This action cannot be undone.")) {
                try {
                    const response = await fetch('/current-system/api/studio/application/reject', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ application_id: applicationId })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showToast('Candidate rejected successfully!');
                        // Removed automatic reload to prevent interference
                    } else {
                        alert('Error: ' + (result.message || 'Failed to reject candidate'));
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error: Failed to reject candidate');
                }
            }
        }
    </script>

    <!-- Candidate Details Modal -->
    <div id="candidateModal" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h2>Candidate Details</h2>
                <button class="close-btn" onclick="closeCandidateModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="candidateDetails">
                    <!-- Candidate details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeCandidateModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Interview Scheduling Modal -->
    <div id="interviewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Schedule Interview</h2>
                <button class="close-btn" onclick="closeInterviewModal()">&times;</button>
            </div>
            <form id="interviewForm">
                <input type="hidden" id="interviewApplicationId" name="application_id">
                
                <div class="form-group">
                    <label for="interviewDate">Interview Date & Time *</label>
                    <input type="datetime-local" id="interviewDate" name="interview_date" required>
                </div>

                <div class="form-group">
                    <label for="platform">Platform *</label>
                    <select id="platform" name="platform" required>
                        <option value="">Select Platform</option>
                        <option value="Zoom">Zoom</option>
                        <option value="Skype">Skype</option>
                        <option value="Google Meet">Google Meet</option>
                        <option value="Microsoft Teams">Microsoft Teams</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="meetingLink">Meeting Link</label>
                    <input type="url" id="meetingLink" name="meeting_link" placeholder="https://zoom.us/... (optional)">
                </div>

                <div class="form-group">
                    <label for="meetingPassword">Meeting Password (Optional)</label>
                    <input type="text" id="meetingPassword" name="meeting_password" placeholder="Optional password">
                </div>

                <div class="form-group">
                    <label for="interviewNotes">Additional Notes (Optional)</label>
                    <textarea id="interviewNotes" name="interview_notes" rows="3" placeholder="Any additional information for the candidate (e.g., what to prepare, documents to bring, etc.)"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeInterviewModal()">Cancel</button>
                    <button type="button" class="btn btn-hire" onclick="submitInterviewForm()">Send Interview Invite</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Permissions Modal -->
    <div id="permissionsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Set Employee Permissions</h2>
                <button class="close-btn" onclick="closePermissionsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Manage module access for <strong id="permissionsEmployeeName"></strong></p>
                
                <input type="hidden" id="permissionsUserId" name="user_id">
                
                <form id="permissionsForm">
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Financial Management"> Financial Management</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Access ledgers, record transactions, view financial reports</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="HR & Staffing"> HR & Staffing</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Post jobs, review applications, hire candidates, manage employees</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Booking & Pipeline Management"> Booking & Pipeline Management</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Manage reservation calendar, track booking pipeline, handle manual entries</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Equipment & Inventory"> Equipment & Inventory</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Track gear condition, manage stock levels, sync with marketplace deliveries</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Equipment Marketplace"> Equipment Marketplace</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Browse suppliers, place orders, manage deliveries and returns</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Product Recommendations"> Product Recommendations</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Review equipment recommendations, provide feedback on product evaluations</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Service Catalog & Packages"> Service Catalog & Packages</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Define photography packages, set pricing, manage service inclusions</small>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="permissions[]" value="Production & Fulfillment"> Production & Fulfillment</label>
                        <small style="color: #8b949e; display: block; margin-top: 4px;">Upload media, track production pipeline, audit final outputs</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closePermissionsModal()">Cancel</button>
                <button type="button" class="btn btn-hire" onclick="savePermissions()">Save Permissions</button>
            </div>
        </div>
    </div>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            background-color: #0d1117;
            margin: 5% auto;
            padding: 0;
            border: 1px solid #30363d;
            border-radius: 6px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #30363d;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            color: #c9d1d9;
        }

        .close-btn {
            background: none;
            border: none;
            color: #8b949e;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #c9d1d9;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid #30363d;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #c9d1d9;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            background-color: #0d1117;
            border: 1px solid #30363d;
            border-radius: 6px;
            color: #c9d1d9;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #58a6ff;
            box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn-secondary {
            background-color: #21262d;
            color: #c9d1d9;
            border: 1px solid #30363d;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-secondary:hover {
            background-color: #30363d;
        }

        .btn-hire {
            background: #10b981;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-reject:hover {
            background: #dc2626;
        }

        .pdf-viewer {
            width: 100%;
            height: 600px;
            border: 1px solid #30363d;
            border-radius: 6px;
        }

        .candidate-info {
            background-color: #161b22;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .candidate-info h3 {
            margin: 0 0 12px 0;
            color: #c9d1d9;
        }

        .candidate-info p {
            margin: 6px 0;
            color: #8b949e;
        }

        .candidate-info strong {
            color: #c9d1d9;
        }

        .permission-checkboxes {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            padding: 12px;
            background: #21262d;
            border: 1px solid #363f4a;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .checkbox-label:hover {
            background: #30363d;
        }
        
        .checkbox-label input[type="checkbox"] {
            margin-right: 12px;
            width: 16px;
            height: 16px;
        }
        
        .checkbox-label span {
            font-weight: 500;
        }
    </style>

    <script>
        let currentPermissionsUserId = null;

        function openPermissionsModal(userId, employeeName) {
            currentPermissionsUserId = userId;
            document.getElementById('permissionsUserId').value = userId;
            document.getElementById('permissionsEmployeeName').textContent = employeeName;
            
            // Load current permissions
            loadPermissions(userId);
            
            document.getElementById('permissionsModal').style.display = 'block';
        }

        function closePermissionsModal() {
            document.getElementById('permissionsModal').style.display = 'none';
            document.getElementById('permissionsForm').reset();
            currentPermissionsUserId = null;
        }

        async function loadPermissions(userId) {
            try {
                const response = await fetch('/current-system/api/studio/permissions/get', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId })
                });
                
                const result = await response.json();
                if (result.success && result.permissions) {
                    // Clear all checkboxes first
                    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
                    
                    // Check the allowed permissions
                    result.permissions.forEach(permission => {
                        const checkbox = document.querySelector(`input[name="permissions[]"][value="${permission}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            } catch (error) {
                console.error('Error loading permissions:', error);
            }
        }

        async function savePermissions() {
            if (!currentPermissionsUserId) return;
            
            const checkboxes = document.querySelectorAll('input[name="permissions[]"]:checked');
            const permissions = Array.from(checkboxes).map(cb => cb.value);
            
            try {
                const response = await fetch('/current-system/api/studio/permissions/save', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        user_id: currentPermissionsUserId,
                        permissions: permissions
                    })
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Permissions saved successfully!');
                    closePermissionsModal();
                } else {
                    alert('Error: ' + (result.message || 'Failed to save permissions'));
                }
            } catch (error) {
                console.error('Error saving permissions:', error);
                alert('Error: Failed to save permissions');
            }
        }
    </script></body>
</html>
