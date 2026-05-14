<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production & Fulfillment | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0d1117; color: #c9d1d9; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: #161b22; padding: 20px 40px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #58a6ff; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        .panel { background-color: #161b22; border: 1px solid #30363d; border-radius: 8px; padding: 20px; margin-bottom: 30px; }
        .panel h2 { margin-top: 0; font-size: 18px; border-bottom: 1px solid #30363d; padding-bottom: 10px; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #8b949e; }
        .form-group select, .form-group input { width: 100%; box-sizing: border-box; padding: 10px; background-color: #0d1117; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px; font-family: inherit; }
        
        .btn { background-color: #238636; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: 600; display: inline-block; }
        .btn:hover { background-color: #2ea043; }

        .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .media-card { background-color: #0d1117; border: 1px solid #30363d; border-radius: 8px; overflow: hidden; }
        .media-preview { height: 150px; background-color: #21262d; display: flex; align-items: center; justify-content: center; color: #8b949e; }
        .media-preview img { width: 100%; height: 100%; object-fit: cover; }
        .media-info { padding: 15px; }
        .media-info h4 { margin: 0 0 5px 0; color: #ffffff; font-size: 14px; }
        .media-info p { margin: 0 0 10px 0; color: #8b949e; font-size: 12px; }
        
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; margin-bottom: 10px;}
        .stage-Raw { background-color: #30363d; }
        .stage-Edited { background-color: #d29922; color: #ffffff; }
        .stage-Audited { background-color: #8957e5; color: #ffffff; }
        .stage-Published { background-color: #2ea043; color: #ffffff; }

        .stage-select { width: 100%; padding: 5px; background-color: #161b22; color: #c9d1d9; border: 1px solid #30363d; border-radius: 4px; margin-top: 10px;}
    </style>
</head>
<body>

    <div class="header">
        <h1>Production Pipeline</h1>
        <a href="/current-system/studio/dashboard">&larr; Back to Dashboard</a>
    </div>

    <div class="container">
        
        <div class="panel">
            <h2>Upload Media (Lead Photographers & Editors)</h2>
            <form id="uploadForm">
                <div class="form-group">
                    <label>Select Booking</label>
                    <select id="booking_id" required>
                        <?php foreach ($bookings as $b): ?>
                            <option value="<?= $b['id'] ?>">
                                <?= htmlspecialchars($b['package_name'] ?: 'Custom') ?> - <?= htmlspecialchars($b['client_name']) ?> (<?= date('M d', strtotime($b['shoot_date'])) ?>)
                            </option>
                        <?php endforeach; ?>
                        <?php if(empty($bookings)): ?>
                            <option value="">No active bookings available</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>File Upload</label>
                    <input type="file" id="media_file" required>
                </div>
                <div class="form-group">
                    <label>Upload Stage</label>
                    <select id="stage" required>
                        <option value="Raw">Raw (Unedited)</option>
                        <option value="Edited">Edited (For Audit)</option>
                    </select>
                </div>
                <button type="submit" class="btn" <?= empty($bookings) ? 'disabled' : '' ?>>Upload File</button>
            </form>
        </div>

        <div class="panel">
            <h2>Media Audit & Publishing</h2>
            <div class="media-grid">
                <?php if (empty($mediaFiles)): ?>
                    <p style="color: #8b949e;">No media uploaded yet.</p>
                <?php else: ?>
                    <?php foreach ($mediaFiles as $media): ?>
                        <div class="media-card">
                            <div class="media-preview">
                                <?php 
                                    $ext = strtolower(pathinfo($media['file_path'], PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                        echo '<img src="/current-system/' . htmlspecialchars($media['file_path']) . '" alt="Preview">';
                                    } else {
                                        echo 'File: ' . htmlspecialchars(basename($media['file_path']));
                                    }
                                ?>
                            </div>
                            <div class="media-info">
                                <h4><?= htmlspecialchars($media['package_name']) ?></h4>
                                <span class="badge stage-<?= $media['stage'] ?>"><?= $media['stage'] ?></span>
                                <p>Uploaded by: <?= htmlspecialchars($media['uploader_first']) ?><br>
                                <?= date('M d, Y', strtotime($media['created_at'])) ?></p>
                                
                                <select class="stage-select" onchange="updateStage(<?= $media['id'] ?>, this.value)">
                                    <option value="Raw" <?= $media['stage'] === 'Raw' ? 'selected' : '' ?>>Raw</option>
                                    <option value="Edited" <?= $media['stage'] === 'Edited' ? 'selected' : '' ?>>Edited</option>
                                    <option value="Audited" <?= $media['stage'] === 'Audited' ? 'selected' : '' ?>>Audited (Approved)</option>
                                    <option value="Published" <?= $media['stage'] === 'Published' ? 'selected' : '' ?>>Published (Client Gallery)</option>
                                </select>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        document.getElementById('uploadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            btn.textContent = 'Uploading...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('booking_id', document.getElementById('booking_id').value);
            formData.append('stage', document.getElementById('stage').value);
            formData.append('media', document.getElementById('media_file').files[0]);

            const res = await fetch('/current-system/api/studio/production/upload', {
                method: 'POST',
                body: formData
            });

            const result = await res.json();
            if (result.status === 'success') {
                window.location.reload();
            } else {
                alert(result.message || 'Upload failed');
                btn.textContent = 'Upload File';
                btn.disabled = false;
            }
        });

        async function updateStage(mediaId, newStage) {
            const res = await fetch('/current-system/api/studio/production/update-stage', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ media_id: mediaId, stage: newStage })
            });
            const result = await res.json();
            if (result.status === 'success') window.location.reload();
            else alert('Failed to update stage');
        }
    </script>
</body>
</html>
