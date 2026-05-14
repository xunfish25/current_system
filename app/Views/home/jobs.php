<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Marketplace | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #050505;
            --surface: rgba(22, 22, 26, 0.85);
            --border: rgba(255, 255, 255, 0.1);
            --text-main: #f0f0f0;
            --text-muted: #9ca3af;
            --accent: #10b981;
            --accent-hover: #059669;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-left { display: flex; align-items: center; gap: 40px; flex: 1; }
        
        .brand {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(to right, var(--accent), var(--accent-hover));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: color 0.2s;
        }
        .nav-link:hover { color: var(--text-main); }

        .portal-btn {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            border: 1px solid var(--accent);
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .portal-btn:hover {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .marketplace-header {
            margin-bottom: 40px;
        }
        .marketplace-header h1 {
            font-size: 32px;
            margin: 0 0 10px 0;
            font-weight: 600;
        }
        .marketplace-header p {
            color: var(--text-muted);
            margin: 0;
            font-size: 16px;
        }

        .job-card {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s, border-color 0.2s;
        }
        .job-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .job-info h3 { 
            margin: 0 0 5px 0; 
            color: #fff; 
            font-size: 18px;
        }
        .job-studio { 
            color: var(--accent); 
            font-size: 14px; 
            margin-bottom: 10px; 
        }
        .job-meta { 
            color: var(--text-muted); 
            font-size: 13px; 
            display: flex; 
            gap: 15px; 
            flex-wrap: wrap; 
        }
        .job-meta span { 
            background: rgba(255,255,255,0.05); 
            padding: 4px 8px; 
            border-radius: 4px; 
        }

        .filter-bar {
            display: flex; gap: 15px; margin-bottom: 20px;
        }
        .filter-bar select {
            padding: 8px 15px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-main);
            border-radius: 6px;
            outline: none;
        }

        .btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn:hover {
            background: var(--accent-hover);
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            color: var(--text-muted);
        }
        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <a href="/current-system/homepage" class="brand">Heartifact</a>
        </div>
        <div class="navbar-right">
            <a href="/current-system/bookings" class="nav-link">My Bookings</a>
            <a href="/current-system/jobs" class="nav-link">Job Marketplace</a>
            <a href="/current-system/portal/gatekeeper?role=Studio_Owner" class="portal-btn">Studio Portal</a>
            <a href="/current-system/portal/gatekeeper?role=Supplier" class="portal-btn">Supplier Portal</a>
            <a href="/current-system/" class="nav-link" style="margin-left: 10px;">Sign Out</a>
        </div>
    </nav>

    <div class="container">
        <div class="marketplace-header">
            <h1>Job Marketplace</h1>
            <p>Find your next role in the creative industry.</p>
        </div>

        <div class="filter-bar">
            <select id="filterShift" onchange="filterJobs()">
                <option value="">All Shifts</option>
                <option value="Day">Day</option>
                <option value="Evening">Evening</option>
                <option value="Night">Night</option>
                <option value="Weekend">Weekend</option>
                <option value="Varied">Varied</option>
            </select>
            <select id="filterExp" onchange="filterJobs()">
                <option value="">All Experience Levels</option>
                <option value="0">Entry Level (0 yrs)</option>
                <option value="1">1+ Years</option>
                <option value="3">3+ Years</option>
                <option value="5">5+ Years</option>
            </select>
        </div>

        <div id="jobList">
            <?php if (empty($marketplaceJobs)): ?>
                <div class="empty-state">
                    <h3>No Active Job Listings</h3>
                    <p>There are currently no open positions. Check back later for new opportunities.</p>
                </div>
            <?php else: ?>
                <?php foreach ($marketplaceJobs as $job): ?>
                    <div class="job-card" data-shift="<?= htmlspecialchars($job['shift']) ?>" data-exp="<?= $job['min_experience_years'] ?>">
                        <div class="job-info">
                            <h3><?= htmlspecialchars($job['title']) ?></h3>
                            <div class="job-studio"><?= htmlspecialchars($job['studio_name']) ?></div>
                            <div class="job-meta">
                                <?php if (!empty($job['hide_pay'])): ?>
                                    <span>Undisclosed Pay</span>
                                <?php else: ?>
                                    <span>₱<?= number_format($job['min_pay'], 0) ?> - ₱<?= number_format($job['max_pay'], 0) ?> / <?= htmlspecialchars($job['pay_period']) ?></span>
                                <?php endif; ?>
                                <span><?= htmlspecialchars($job['workweek']) ?></span>
                                <span><?= htmlspecialchars($job['shift']) ?> Shift</span>
                                <span><?= $job['min_experience_years'] ?> Yrs Exp</span>
                            </div>
                        </div>
                        <div>
                            <button class="btn" onclick="showJobDetails(<?= htmlspecialchars($job['id']) ?>)">View Details</button>
                            <?php if ($job['has_applied']): ?>
                                <span class="badge-applied">Applied</span>
                            <?php elseif ($isEmployed): ?>
                                <button class="btn btn-disabled" disabled>Employed by <?= htmlspecialchars($employerStudio) ?></button>
                            <?php else: ?>
                                <button class="btn btn-primary" onclick="showApplicationFormForJob(<?= htmlspecialchars($job['id']) ?>)">Apply</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Job Details Modal -->
    <div id="jobModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalJobTitle"></h2>
                <button class="close-btn" onclick="closeJobModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="job-meta-detail">
                    <span class="studio-name" id="modalStudioName"></span>
                    <div class="meta-grid">
                        <div class="meta-item">
                            <strong>Salary:</strong>
                            <span id="modalSalary"></span>
                        </div>
                        <div class="meta-item">
                            <strong>Shift:</strong>
                            <span id="modalShift"></span>
                        </div>
                        <div class="meta-item">
                            <strong>Work Week:</strong>
                            <span id="modalWorkWeek"></span>
                        </div>
                        <div class="meta-item">
                            <strong>Experience:</strong>
                            <span id="modalExperience"></span>
                        </div>
                    </div>
                </div>
                
                <div class="job-description">
                    <h3>Job Description</h3>
                    <div id="modalDescription"></div>
                </div>

                <div class="job-requirements">
                    <h3>Key Responsibilities</h3>
                    <div id="modalRequirements"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeJobModal()">Close</button>
                <?php if ($isEmployed): ?>
                <button class="btn-disabled" disabled>Employed by <?= htmlspecialchars($employerStudio) ?></button>
            <?php else: ?>
                <button class="btn-primary" onclick="showApplicationForm()">Apply for this Position</button>
            <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Application Form Modal -->
    <div id="applicationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Apply for Position</h2>
                <button class="close-btn" onclick="closeApplicationModal()">&times;</button>
            </div>
            <form id="applicationForm" enctype="multipart/form-data">
                <input type="hidden" id="applicationJobId" name="job_id">
                
                <div class="form-group">
                    <label for="fullName">Full Name *</label>
                    <input type="text" id="fullName" name="full_name" required readonly>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required readonly>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="+63 XXX XXX XXXX">
                </div>

                <div class="form-group">
                    <label for="resume">Resume (PDF/DOCX) *</label>
                    <input type="file" id="resume" name="resume" accept=".pdf,.docx" required>
                    <small>Maximum file size: 5MB. Accepted formats: PDF, DOCX</small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeApplicationModal()">Cancel</button>
                    <button type="submit" class="btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Notification -->
    <div id="successNotification" class="notification">
        <div class="notification-content">
            <div class="notification-icon">✓</div>
            <div class="notification-message">
                <strong>Application Submitted!</strong>
                <p>Your application has been successfully submitted. The employer will review your resume.</p>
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
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            margin: 5% auto;
            padding: 0;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid var(--border);
        }

        .modal-header h2 {
            margin: 0;
            color: var(--text-main);
        }

        .close-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 28px;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-main);
        }

        .modal-body {
            padding: 24px;
        }

        .job-meta-detail {
            margin-bottom: 24px;
        }

        .studio-name {
            color: var(--accent);
            font-size: 16px;
            font-weight: 600;
            display: block;
            margin-bottom: 12px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .meta-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px;
            border-radius: 8px;
        }

        .meta-item strong {
            display: block;
            color: var(--text-muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .job-description, .job-requirements {
            margin-bottom: 24px;
        }

        .job-description h3, .job-requirements h3 {
            color: var(--text-main);
            margin-bottom: 12px;
        }

        .job-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .badge-applied {
            background-color: #10b981;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #10b981;
            display: inline-block;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding: 24px;
            border-top: 1px solid var(--border);
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
        }

        .btn-disabled {
            background: #374151;
            color: #9ca3af;
            cursor: not-allowed;
            border-color: #4b5563;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-main);
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-main);
            font-family: inherit;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent);
        }

        .form-group small {
            display: block;
            margin-top: 4px;
            color: var(--text-muted);
            font-size: 12px;
        }

        .notification {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 2000;
            max-width: 400px;
        }

        .notification-content {
            background: var(--accent);
            color: white;
            padding: 16px;
            border-radius: 8px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .notification-icon {
            background: rgba(255, 255, 255, 0.2);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notification-message strong {
            display: block;
            margin-bottom: 4px;
        }

        .notification-message p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .modal-content {
                margin: 10px;
                width: calc(100% - 20px);
            }
            
            .meta-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .notification {
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }
    </style>

    <script>
        let currentJobId = null;
        const jobsData = <?= json_encode($marketplaceJobs) ?>;

        function filterJobs() {
            const shiftFilter = document.getElementById('filterShift').value.toLowerCase();
            const expFilter = parseInt(document.getElementById('filterExp').value) || 0;
            
            const jobs = document.querySelectorAll('.job-card');
            jobs.forEach(job => {
                const shift = job.dataset.shift.toLowerCase();
                const exp = parseInt(job.dataset.exp) || 0;
                
                let show = true;
                if (shiftFilter && !shift.includes(shiftFilter)) show = false;
                if (expFilter > 0 && exp < expFilter) show = false;
                
                job.style.display = show ? 'flex' : 'none';
            });
        }

        function showJobDetails(jobId) {
            const job = jobsData.find(j => j.id == jobId);
            if (!job) return;

            currentJobId = jobId;

            document.getElementById('modalJobTitle').textContent = job.title;
            document.getElementById('modalStudioName').textContent = job.studio_name;
            
            if (job.hide_pay) {
                document.getElementById('modalSalary').textContent = 'Undisclosed Pay';
            } else {
                document.getElementById('modalSalary').textContent = `₱${parseInt(job.min_pay).toLocaleString()} - ₱${parseInt(job.max_pay).toLocaleString()} / ${job.pay_period}`;
            }
            
            document.getElementById('modalShift').textContent = job.shift;
            document.getElementById('modalWorkWeek').textContent = job.workweek;
            document.getElementById('modalExperience').textContent = `${job.min_experience_years}+ years`;
            
            document.getElementById('modalDescription').innerHTML = job.description ? job.description.replace(/\n/g, '<br>') : 'No description provided.';
            
            // Format responsibilities as bullet points
            let responsibilitiesHtml = 'No specific responsibilities listed.';
            if (job.responsibilities) {
                try {
                    const responsibilities = JSON.parse(job.responsibilities);
                    if (Array.isArray(responsibilities) && responsibilities.length > 0) {
                        responsibilitiesHtml = '<ul style="margin: 0; padding-left: 20px;">';
                        responsibilities.forEach(resp => {
                            responsibilitiesHtml += `<li style="margin-bottom: 8px;">${resp}</li>`;
                        });
                        responsibilitiesHtml += '</ul>';
                    } else if (typeof job.responsibilities === 'string') {
                        // Handle case where responsibilities are stored as string
                        const lines = job.responsibilities.split('\n').filter(line => line.trim());
                        if (lines.length > 0) {
                            responsibilitiesHtml = '<ul style="margin: 0; padding-left: 20px;">';
                            lines.forEach(line => {
                                responsibilitiesHtml += `<li style="margin-bottom: 8px;">${line.trim()}</li>`;
                            });
                            responsibilitiesHtml += '</ul>';
                        }
                    }
                } catch (e) {
                    // If JSON parsing fails, treat as plain text with line breaks
                    const lines = job.responsibilities.split('\n').filter(line => line.trim());
                    if (lines.length > 0) {
                        responsibilitiesHtml = '<ul style="margin: 0; padding-left: 20px;">';
                        lines.forEach(line => {
                            responsibilitiesHtml += `<li style="margin-bottom: 8px;">${line.trim()}</li>`;
                        });
                        responsibilitiesHtml += '</ul>';
                    }
                }
            }
            document.getElementById('modalRequirements').innerHTML = responsibilitiesHtml;

            document.getElementById('jobModal').style.display = 'block';
        }

        function closeJobModal() {
            document.getElementById('jobModal').style.display = 'none';
        }

        function showApplicationForm() {
            document.getElementById('jobModal').style.display = 'none';
            document.getElementById('applicationJobId').value = currentJobId;
            
            // Fetch user data to pre-fill form
            fetch('/current-system/api/user/profile')
                .then(response => response.json())
                .then(data => {
                    console.log('User profile data:', data); // Debug log
                    if (data.status === 'success') {
                        const fullNameEl = document.getElementById('fullName');
                        const emailEl = document.getElementById('email');
                        const phoneEl = document.getElementById('phone');
                        
                        if (fullNameEl) fullNameEl.value = data.full_name || '';
                        if (emailEl) emailEl.value = data.email || '';
                        if (phoneEl) phoneEl.value = data.phone || '';
                        
                        console.log('Email field set to:', data.email); // Debug log
                    } else {
                        console.error('Profile API error:', data.message);
                    }
                })
                .catch(error => console.log('Could not fetch user data'));
            
            document.getElementById('applicationModal').style.display = 'block';
        }

        function showApplicationFormForJob(jobId) {
            currentJobId = jobId;
            document.getElementById('applicationJobId').value = jobId;
            
            // Fetch user data to pre-fill form
            fetch('/current-system/api/user/profile')
                .then(response => response.json())
                .then(data => {
                    console.log('User profile data:', data); // Debug log
                    if (data.status === 'success') {
                        const fullNameEl = document.getElementById('fullName');
                        const emailEl = document.getElementById('email');
                        const phoneEl = document.getElementById('phone');
                        
                        if (fullNameEl) fullNameEl.value = data.full_name || '';
                        if (emailEl) emailEl.value = data.email || '';
                        if (phoneEl) phoneEl.value = data.phone || '';
                        
                        console.log('Email field set to:', data.email); // Debug log
                    } else {
                        console.error('Profile API error:', data.message);
                    }
                })
                .catch(error => console.log('Could not fetch user data'));
            
            document.getElementById('applicationModal').style.display = 'block';
        }

        function closeApplicationModal() {
            document.getElementById('applicationModal').style.display = 'none';
            document.getElementById('applicationForm').reset();
        }

        function showSuccessNotification() {
            const notification = document.getElementById('successNotification');
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.display = 'none';
                closeApplicationModal();
            }, 3000);
        }

        // Handle form submission
        document.getElementById('applicationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/current-system/api/job/apply', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccessNotification();
                } else {
                    alert('Error: ' + (data.message || 'Application could not be submitted'));
                }
            })
            .catch(error => {
                alert('Error: Application could not be submitted');
            });
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const jobModal = document.getElementById('jobModal');
            const applicationModal = document.getElementById('applicationModal');
            
            if (event.target == jobModal) {
                closeJobModal();
            }
            if (event.target == applicationModal) {
                closeApplicationModal();
            }
        }
    </script>
</body>
</html>
