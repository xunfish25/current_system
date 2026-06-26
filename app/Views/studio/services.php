<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Catalog & Packages | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{background:#050505;color:#f0f0f0;font-family:'Inter',sans-serif;margin:0;padding:0}
        .header{background:rgba(22,22,26,.85);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.1);padding:20px 40px;display:flex;justify-content:space-between;align-items:center}
        .header h1{margin:0;font-size:20px;font-weight:600}
        .header a{color:#10b981;text-decoration:none;font-size:14px}
        .container{max-width:1400px;margin:40px auto;padding:0 20px}
        .section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}
        .section-header h2{margin:0;font-size:20px}
        .glass-panel{background:rgba(22,27,34,.6);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:20px;margin-bottom:30px}
        .btn{background:#10b981;color:#fff;border:none;padding:9px 18px;border-radius:6px;cursor:pointer;font-weight:600;font-size:13px;transition:background .2s}
        .btn:hover{background:#059669}
        .btn-outline{background:transparent;border:1px solid #10b981;color:#10b981}
        .btn-outline:hover{background:#10b981;color:#fff}
        .btn-danger{background:#dc2626;border-color:#dc2626;color:#fff}
        .btn-danger:hover{background:#b91c1c}
        .package-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px}
        .package-card{background:rgba(22,27,34,.85);border:1px solid rgba(255,255,255,.1);border-radius:12px;overflow:hidden;transition:transform .2s,border-color .2s}
        .package-card:hover{transform:translateY(-3px);border-color:#10b981}
        .pkg-images{width:100%;height:160px;object-fit:cover;display:block}
        .pkg-images-placeholder{width:100%;height:160px;background:rgba(255,255,255,.04);display:flex;align-items:center;justify-content:center;color:#4b5563;font-size:28px}
        .pkg-body{padding:18px}
        .pkg-cat{font-size:11px;text-transform:uppercase;color:#10b981;font-weight:600;margin-bottom:6px;letter-spacing:.5px}
        .pkg-name{font-size:17px;font-weight:700;margin:0 0 4px}
        .pkg-price{font-size:22px;font-weight:700;color:#10b981;margin:8px 0}
        .pkg-meta{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:12px}
        .pkg-meta span{font-size:12px;color:#8b949e;background:rgba(255,255,255,.05);padding:3px 8px;border-radius:4px}
        .pkg-desc{color:#9ca3af;font-size:13px;line-height:1.5;margin-bottom:10px}
        .inclusion-list{list-style:none;padding:0;margin:0 0 12px}
        .inclusion-list li{color:#9ca3af;font-size:12px;padding:2px 0 2px 16px;position:relative}
        .inclusion-list li:before{content:"✓";color:#10b981;position:absolute;left:0}
        .addon-tag{display:inline-block;background:rgba(96,165,250,.1);border:1px solid rgba(96,165,250,.2);color:#60a5fa;font-size:11px;padding:2px 8px;border-radius:4px;margin:2px}
        .pkg-actions{display:flex;gap:8px;padding:12px 18px;border-top:1px solid rgba(255,255,255,.07)}
        .pkg-actions .btn{flex:1;padding:6px;font-size:12px}
        .status-badge{display:inline-block;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;text-transform:uppercase}
        .status-active{background:#065f46;color:#34d399}
        .status-inactive{background:#451a03;color:#fbbf24}

        /* Modal */
        .modal{display:none;position:fixed;z-index:1000;inset:0;background:rgba(0,0,0,.75);overflow-y:auto}
        .modal-content{background:#0d1117;margin:30px auto;border-radius:14px;width:94%;max-width:760px;box-shadow:0 20px 60px rgba(0,0,0,.6)}
        .modal-header{background:rgba(22,27,34,.95);padding:20px 24px;border-radius:14px 14px 0 0;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(255,255,255,.08)}
        .modal-header h2{margin:0;font-size:18px}
        .close-btn{color:#8b949e;font-size:22px;cursor:pointer;background:none;border:none;line-height:1}
        .close-btn:hover{color:#fff}
        .modal-body{padding:24px;max-height:75vh;overflow-y:auto}
        .modal-footer{padding:16px 24px;border-top:1px solid rgba(255,255,255,.08);display:flex;justify-content:flex-end;gap:10px;position:sticky;bottom:0;background:#0d1117;border-radius:0 0 14px 14px}

        /* Form */
        .form-section-title{font-size:13px;font-weight:600;text-transform:uppercase;color:#8b949e;letter-spacing:.5px;margin:20px 0 12px;padding-bottom:6px;border-bottom:1px solid rgba(255,255,255,.07)}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-group{margin-bottom:14px}
        .form-group.full{grid-column:1/-1}
        .form-group label{display:block;margin-bottom:5px;color:#c9d1d9;font-size:13px;font-weight:500}
        .form-group input,.form-group select,.form-group textarea{width:100%;padding:10px 12px;background:#0d1117;border:1px solid #30363d;color:#c9d1d9;border-radius:8px;font-size:13px;font-family:inherit;transition:border-color .2s}
        .form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#10b981}
        .form-group textarea{resize:vertical;min-height:90px}
        .form-group select option{background:#0d1117}

        /* Upload area */
        .upload-area{border:2px dashed #30363d;border-radius:10px;padding:28px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s;position:relative}
        .upload-area:hover,.upload-area.dragover{border-color:#10b981;background:rgba(16,185,129,.05)}
        .upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
        .upload-area .icon{font-size:32px;margin-bottom:8px}
        .upload-area p{margin:4px 0;font-size:13px;color:#8b949e}
        .upload-area strong{color:#10b981}
        .image-previews{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
        .image-previews img{width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #30363d}
        .image-preview-wrap{position:relative}
        .image-preview-wrap .remove-img{position:absolute;top:-6px;right:-6px;background:#dc2626;color:#fff;border:none;border-radius:50%;width:18px;height:18px;font-size:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1}

        /* Add-ons */
        .addon-row{display:grid;grid-template-columns:1fr 140px 36px;gap:8px;align-items:center;margin-bottom:8px}
        .addon-row input{padding:9px 12px;background:#0d1117;border:1px solid #30363d;color:#c9d1d9;border-radius:8px;font-size:13px;width:100%}
        .addon-row input:focus{outline:none;border-color:#10b981}
        .remove-addon{background:#1f2937;border:1px solid #374151;color:#9ca3af;border-radius:6px;cursor:pointer;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-size:16px;transition:all .2s}
        .remove-addon:hover{background:#dc2626;border-color:#dc2626;color:#fff}
        .add-addon-btn{background:rgba(16,185,129,.1);border:1px dashed rgba(16,185,129,.4);color:#10b981;padding:8px 14px;border-radius:8px;cursor:pointer;font-size:13px;font-weight:500;width:100%;transition:all .2s;margin-top:4px}
        .add-addon-btn:hover{background:rgba(16,185,129,.2)}

        /* Stats */
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
        .stat-card{text-align:center;padding:20px;background:rgba(16,185,129,.08);border-radius:10px}
        .stat-value{font-size:26px;font-weight:700;color:#34d399}
        .stat-label{color:#8b949e;font-size:11px;text-transform:uppercase;margin-top:4px}

        /* Notification Toast */
        #studio-toast { position: fixed; top: 30px; left: 50%; transform: translate(-50%, -100px); padding: 16px 32px; border-radius: 50px; font-weight: 700; font-size: 15px; z-index: 10000; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 10px 30px rgba(0,0,0,0.3); pointer-events: none; opacity: 0; }
        #studio-toast.show { transform: translate(-50%, 0); opacity: 1; }
        #studio-toast.success { background: #10b981; color: #fff; }
        #studio-toast.error { background: #ef4444; color: #fff; }

        /* Profile Mirror Styles */
        .profile-mirror {
            --mirror-bg: #050505;
            --mirror-surface: rgba(22,22,26,0.9);
            --mirror-border: rgba(255,255,255,0.1);
            --mirror-muted: #9ca3af;
            --mirror-accent: #10b981;
            
            background: var(--mirror-bg);
            color: #f0f0f0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--mirror-border);
        }
        .mirror-hero {
            height: 240px;
            position: relative;
            display: flex;
            align-items: flex-end;
            background-size: cover;
            background-position: center;
        }
        .mirror-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(5,5,5,0.85) 0%, transparent 60%);
        }
        .mirror-hero-content {
            position: relative;
            z-index: 10;
            padding: 24px;
            width: 100%;
            display: flex;
            align-items: flex-end;
            gap: 20px;
        }
        .mirror-avatar {
            width: 80px;
            height: 80px;
            border-radius: 18px;
            background: #222;
            border: 3px solid var(--mirror-bg);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
            position: relative;
        }
        .mirror-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .mirror-meta h2 { font-size: 24px; margin: 0 0 4px; }
        .mirror-tagline { color: rgba(255,255,255,0.7); font-size: 13px; }
        
        .mirror-body { padding: 30px; display: grid; grid-template-columns: 2fr 1.2fr; gap: 30px; }
        .mirror-section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }
        .mirror-section-title::after { content: ''; flex: 1; height: 1px; background: var(--mirror-border); }
        
        .mirror-card {
            background: var(--mirror-surface);
            border: 1px solid var(--mirror-border);
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
        .edit-overlay {
            position: absolute;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s;
            cursor: pointer;
            z-index: 20;
        }
        .edit-overlay.banner-edit {
            top: 20px;
            right: 20px;
            width: auto;
            height: auto;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
        }
        .edit-overlay.avatar-edit {
            inset: 0;
            border-radius: 18px;
        }
        .mirror-hero:hover .banner-edit { opacity: 1; }
        .mirror-avatar:hover .avatar-edit { opacity: 1; }
        .edit-label {
            background: var(--mirror-accent);
            color: #fff;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .editable-input {
            width: 100%;
            background: transparent;
            border: 1px dashed transparent;
            color: inherit;
            font-family: inherit;
            padding: 4px;
            border-radius: 4px;
            transition: border-color 0.2s;
            cursor: text;
        }
        .editable-input:hover { border-color: var(--mirror-accent); }
        .editable-input:focus { border-color: var(--mirror-accent); outline: none; background: rgba(255,255,255,0.05); }
        
        .mirror-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }
        .mirror-gallery-item {
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            border: 1px solid var(--mirror-border);
            cursor: pointer;
        }
        .mirror-gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .mirror-gallery-item.pending-upload { border-style: dashed; opacity: 0.85; }
        .gallery-delete-btn {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 22px;
            height: 22px;
            border: none;
            border-radius: 50%;
            background: rgba(220, 38, 38, 0.92);
            color: #fff;
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.15s ease, transform 0.15s ease;
            z-index: 12;
        }
        .mirror-gallery-item:hover .gallery-delete-btn,
        .mirror-gallery-item:focus-within .gallery-delete-btn {
            opacity: 1;
            transform: scale(1);
        }
        .gallery-delete-btn:hover { background: #ef4444; }
        .mirror-gallery-add {
            aspect-ratio: 1;
            border-radius: 8px;
            border: 2px dashed var(--mirror-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--mirror-muted);
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .mirror-gallery-add:hover { border-color: var(--mirror-accent); color: var(--mirror-accent); background: rgba(16,185,129,0.05); }

        .gallery-inspect-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            z-index: 2100;
            align-items: center;
            justify-content: center;
            padding: 24px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }
        .gallery-inspect-overlay.open {
            display: flex;
            opacity: 1;
            visibility: visible;
        }
        .image-lightbox-close {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34d399;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s;
        }
        .image-lightbox-close:hover {
            background: rgba(16, 185, 129, 0.12);
            border-color: #34d399;
        }
        .package-modal-image {
            width: 100%;
            max-height: 100vh;
            object-fit: contain;
            background-color: #000000;
        }

        /* Deep view preview (gallery → package modal) */
        .deep-view-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.95);
            z-index: 2000;
            backdrop-filter: blur(10px);
            display: flex;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }
        .deep-view-overlay.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .deep-view-container { display: grid; grid-template-columns: 1.2fr 1fr; width: 100%; height: 100vh; overflow: hidden; }
        .deep-view-carousel {
            background: #000;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            min-height: 0;
            height: 100%;
        }
        .carousel-track { display: flex; height: 100%; width: 100%; transition: transform .5s cubic-bezier(0.4, 0, 0.2, 1); }
        .carousel-slide { min-width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .carousel-slide img.package-modal-image { pointer-events: none; }
        .carousel-nav { position: absolute; top: 50%; width: 100%; display: flex; justify-content: space-between; padding: 0 20px; transform: translateY(-50%); pointer-events: none; }
        .carousel-btn { width: 50px; height: 50px; border-radius: 50%; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; pointer-events: auto; backdrop-filter: blur(4px); transition: background .2s; }
        .carousel-btn:hover { background: rgba(255,255,255,.2); }
        .carousel-dots { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; }
        .carousel-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,.3); cursor: pointer; }
        .carousel-dot.active { background: #10b981; width: 24px; border-radius: 4px; }
        .deep-view-content { background: #111; padding: 60px; overflow-y: auto; position: relative; border-left: 1px solid rgba(16, 185, 129, 0.2); }
        .close-deep-view { position: absolute; top: 30px; right: 30px; background: none; border: none; color: #8b949e; font-size: 32px; cursor: pointer; transition: color .2s; }
        .close-deep-view:hover { color: #fff; }
        .dv-header { margin-bottom: 40px; }
        .dv-cat { font-size: 14px; color: #10b981; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .dv-title { font-size: 36px; font-weight: 800; letter-spacing: -1px; margin-bottom: 10px; color: #fff; }
        .dv-price { font-size: 28px; font-weight: 700; color: #fff; }
        .dv-section { margin-bottom: 32px; }
        .dv-section-title { font-size: 16px; font-weight: 700; color: #8b949e; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .dv-section-title::after { content: ''; flex: 1; height: 1px; background: rgba(16, 185, 129, 0.2); }
        .dv-inclusions { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 0; }
        .dv-inclusions li { display: flex; align-items: center; gap: 10px; font-size: 15px; color: #d1d5db; }
        .dv-inclusions li::before { content: '✓'; color: #10b981; font-weight: 900; }
        .dv-meta-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 40px; }
        .dv-meta-box { background: rgba(255,255,255,.05); padding: 16px; border-radius: 12px; text-align: center; border: 1px solid rgba(16, 185, 129, 0.2); }
        .dv-meta-val { display: block; font-size: 18px; font-weight: 700; color: #fff; }
        .dv-meta-lbl { font-size: 11px; color: #8b949e; text-transform: uppercase; margin-top: 4px; }
        .dv-actions { display: flex; gap: 16px; position: sticky; bottom: 0; background: #111; padding-top: 20px; margin-top: 20px; }
        .btn-deep-edit { flex: 1; padding: 16px; background: linear-gradient(to right, #10b981, #059669); color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 800; cursor: pointer; transition: transform .2s, opacity .2s; }
        .btn-deep-edit:hover { opacity: .9; transform: translateY(-2px); }
        .btn-deep-close { flex: 1; padding: 16px; background: rgba(255,255,255,.05); border: 1px solid rgba(16, 185, 129, 0.35); color: #34d399; border-radius: 12px; font-size: 15px; font-weight: 700; cursor: pointer; transition: background .2s; }
        .btn-deep-close:hover { background: rgba(16, 185, 129, 0.1); }

        .mirror-avatar img.logo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px;
        }
    </style>
</head>
<body>
<div class="header">
    <h1><?= htmlspecialchars($entity['name']) ?> | Service Catalog & Packages</h1>
    <a href="/current-system/studio/dashboard">← Back to Dashboard</a>
</div>

<div class="container">
    <!-- Integrated Studio Profile Editor -->
    <div class="section-header">
        <h2>Customize Studio Profile</h2>
        <button type="submit" form="profileForm" class="btn">Save Profile Changes</button>
    </div>
    <div class="glass-panel" style="padding: 0; overflow: hidden; margin-bottom: 50px;">
        <form id="profileForm" enctype="multipart/form-data">
            <div class="profile-mirror">
                <!-- Hero Section -->
                <div class="mirror-hero" id="mirror_hero_bg" style="<?= !empty($entity['cover_photo']) ? "background-image: url('{$entity['cover_photo']}')" : "background: linear-gradient(135deg, #1e3a8a, #3b82f6);" ?>">
                    <div class="mirror-hero-overlay"></div>
                    
                    <!-- Change Banner Button -->
                    <div class="edit-overlay banner-edit">
                        <span class="edit-label">📸 Change Banner</span>
                        <input type="file" id="cover_photo_input" accept="image/*" style="position:absolute; inset:0; opacity:0; cursor:pointer;" onchange="onCoverSelected(this)">
                    </div>

                    <div class="mirror-hero-content">
                        <div class="mirror-avatar" id="mirror_pfp">
                            <?php
                            $logoUrl = !empty($entity['studio_logo_url']) ? $entity['studio_logo_url'] : ($entity['profile_picture'] ?? '');
                            ?>
                            <?php if(!empty($logoUrl)): ?>
                                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" class="logo-preview" id="mirror_logo_img">
                            <?php else: ?>
                                <span id="mirror_logo_placeholder">📸</span>
                            <?php endif; ?>
                            
                            <!-- Change Logo Overlay -->
                            <div class="edit-overlay avatar-edit">
                                <span class="edit-label" style="font-size: 9px; padding: 2px 6px;">Change Logo</span>
                                <input type="file" id="profile_picture_input" accept="image/*" style="position:absolute; inset:0; opacity:0; cursor:pointer;" onchange="onLogoSelected(this)">
                            </div>
                        </div>
                        <div class="mirror-meta">
                            <h2 style="color: #fff; margin: 0;"><?= htmlspecialchars($entity['name']) ?></h2>
                            <div class="mirror-tagline">
                                <input type="text" name="categories" class="editable-input" value="<?= htmlspecialchars($entity['categories'] ?? 'Premium Photography Studio') ?>" placeholder="e.g. Portrait, Wedding, Product Photography">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mirror Body -->
                <div class="mirror-body">
                    <!-- Left Column -->
                    <div>
                        <div class="mirror-section-title">📖 Studio Story</div>
                        <textarea name="bio" class="editable-input" style="min-height: 120px; font-size: 14px; line-height: 1.6; border: 1px dashed var(--mirror-border); background: rgba(255,255,255,0.02);" placeholder="Tell your studio's story..."><?= htmlspecialchars($entity['bio'] ?? '') ?></textarea>
                        
                        <div class="mirror-section-title" style="margin-top: 30px;">🎨 The Visual Gallery</div>
                        <div class="mirror-gallery" id="mirror_gallery_previews">
                            <?php foreach ($galleryItems ?? [] as $item): ?>
                                <div class="mirror-gallery-item" data-gallery-id="<?= (int)$item['id'] ?>" onclick="handleGalleryClick(<?= htmlspecialchars(json_encode([
                                    'image_url' => $item['image_url'],
                                    'package_id' => $item['package_id'],
                                ]), ENT_QUOTES, 'UTF-8') ?>)">
                                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="Gallery">
                                    <button type="button" class="gallery-delete-btn" title="Delete image" onclick="deleteGalleryImage(event, <?= (int)$item['id'] ?>)">×</button>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="mirror-gallery-add">
                                <span style="font-size: 24px;">+</span>
                                <span style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Add Photo</span>
                                <input type="file" id="portfolio_gallery_input" multiple accept="image/*" style="position:absolute; inset:0; opacity:0; cursor:pointer;" onchange="previewMirrorGallery(this)">
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (Sidebar) -->
                    <div>
                        <div class="mirror-section-title">📍 Location</div>
                        <div class="mirror-card">
                            <input type="text" name="address" class="editable-input" value="<?= htmlspecialchars($entity['address'] ?? 'Davao City, Philippines') ?>" placeholder="Enter studio address">
                        </div>
                        
                        <div class="mirror-section-title">⏰ Operating Hours</div>
                        <div class="mirror-card" style="padding: 20px;">
                            <div id="operatingHoursScheduler">
                                <div style="margin-bottom: 20px;">
                                    <label style="display: block; font-size: 13px; font-weight: 600; color: #8b949e; margin-bottom: 12px;">Operating Days</label>
                                    <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px;">
                                        <?php
                                        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                                        $currentHours = !empty($entity['opening_hours']) ? json_decode($entity['opening_hours'], true) : ['days' => [1,2,3,4,5], 'start' => '09:00', 'end' => '18:00'];
                                        $selectedDays = $currentHours['days'] ?? [1,2,3,4,5];
                                        foreach ($days as $index => $day): ?>
                                            <label style="display: flex; flex-direction: column; align-items: center; gap: 6px; cursor: pointer;">
                                                <input type="checkbox" name="operating_days[]" value="<?= $index + 1 ?>" <?= in_array($index + 1, $selectedDays) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: #10b981;">
                                                <span style="font-size: 12px; font-weight: 600; color: #e5e7eb;"><?= $day ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                    <div>
                                        <label style="display: block; font-size: 13px; font-weight: 600; color: #8b949e; margin-bottom: 8px;">Opening Time</label>
                                        <input type="time" name="opening_time" value="<?= htmlspecialchars($currentHours['start'] ?? '09:00') ?>" class="editable-input" style="padding: 10px;">
                                    </div>
                                    <div>
                                        <label style="display: block; font-size: 13px; font-weight: 600; color: #8b949e; margin-bottom: 8px;">Closing Time</label>
                                        <input type="time" name="closing_time" value="<?= htmlspecialchars($currentHours['end'] ?? '18:00') ?>" class="editable-input" style="padding: 10px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Interactive Stat Boxes (Static Preview) -->
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; opacity: 0.6;">
                            <div class="stat-card" style="padding: 10px;"><div class="stat-value" style="font-size: 18px;">4.9</div><div class="stat-label">Rating</div></div>
                            <div class="stat-card" style="padding: 10px;"><div class="stat-value" style="font-size: 18px;">₱3,500</div><div class="stat-label">Starting</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="section-header">
        <h2>Service Packages</h2>
        <button class="btn" onclick="openCreateModal()">+ Create Package</button>
    </div>
    <div class="glass-panel">
        <?php if(empty($packages)): ?>
            <div style="text-align:center;padding:40px;color:#8b949e">
                <div style="font-size:48px;margin-bottom:16px">📦</div>
                <p style="margin:0 0 8px;font-size:16px">No service packages yet.</p>
                <p style="margin:0;font-size:13px">Click <strong>+ Create Package</strong> to add your first offering.</p>
            </div>
        <?php else: ?>
            <div class="package-grid">
                <?php foreach($packages as $pkg):
                    $imgs     = json_decode($pkg['sample_images'] ?? '[]', true) ?: [];
                    $incs     = json_decode($pkg['inclusions'] ?? '[]', true) ?: [];
                    $addons   = json_decode($pkg['add_ons'] ?? '[]', true) ?: [];
                ?>
                <div class="package-card">
                    <?php if($imgs): ?>
                        <img class="pkg-images" src="<?= htmlspecialchars($imgs[0]) ?>" alt="<?= htmlspecialchars($pkg['name']) ?>">
                    <?php else: ?>
                        <div class="pkg-images-placeholder">📷</div>
                    <?php endif; ?>
                    <div class="pkg-body">
                        <?php if($pkg['category']): ?><div class="pkg-cat"><?= htmlspecialchars($pkg['category']) ?></div><?php endif; ?>
                        <div style="display:flex;justify-content:space-between;align-items:start">
                            <div class="pkg-name"><?= htmlspecialchars($pkg['name']) ?></div>
                            <span class="status-badge status-<?= ($pkg['is_active'] ?? 0) ? 'active' : 'inactive' ?>"><?= ($pkg['is_active'] ?? 0) ? 'Active' : 'Inactive' ?></span>
                        </div>
                        <div class="pkg-price">₱<?= number_format($pkg['price'], 2) ?></div>
                        <div class="pkg-meta">
                            <?php if($pkg['duration']): ?><span>⏱ <?= htmlspecialchars($pkg['duration']) ?></span><?php endif; ?>
                            <?php if($pkg['pax']): ?><span>👥 <?= $pkg['pax'] ?> pax</span><?php endif; ?>
                            <?php if($pkg['turnaround_time']): ?><span>📅 <?= htmlspecialchars($pkg['turnaround_time']) ?></span><?php endif; ?>
                        </div>
                        <?php if($pkg['description']): ?><div class="pkg-desc"><?= nl2br(htmlspecialchars($pkg['description'])) ?></div><?php endif; ?>
                        <?php if($incs): ?>
                            <ul class="inclusion-list">
                                <?php foreach(array_slice($incs,0,4) as $inc): ?><li><?= htmlspecialchars($inc) ?></li><?php endforeach; ?>
                                <?php if(count($incs)>4): ?><li style="color:#10b981">+<?= count($incs)-4 ?> more...</li><?php endif; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if($addons): ?>
                            <div style="margin-bottom:8px">
                                <?php foreach($addons as $ao): ?><span class="addon-tag">+<?= htmlspecialchars($ao['desc']) ?> ₱<?= number_format($ao['price'],0) ?></span><?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="pkg-actions">
                        <button class="btn btn-outline" onclick="editPackage(<?= $pkg['id'] ?>)">Edit</button>
                        <button class="btn btn-outline" onclick="toggleStatus(<?= $pkg['id'] ?>, <?= ($pkg['is_active'] ?? 0) ? 0 : 1 ?>)"><?= ($pkg['is_active'] ?? 0) ? 'Deactivate' : 'Activate' ?></button>
                        <button class="btn btn-danger" onclick="deletePackage(<?= $pkg['id'] ?>)">Delete</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="section-header"><h2>Statistics</h2></div>
    <div class="glass-panel">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-value"><?= count($packages) ?></div><div class="stat-label">Total Packages</div></div>
            <div class="stat-card" style="background:rgba(96,165,250,.08)"><div class="stat-value" style="color:#60a5fa"><?= count(array_filter($packages, fn($p) => ($p['is_active'] ?? 0))) ?></div><div class="stat-label">Active</div></div>
            <div class="stat-card" style="background:rgba(251,191,36,.08)"><div class="stat-value" style="color:#fbbf24">₱<?= $packages ? number_format(max(array_column($packages,'price')),0) : 0 ?></div><div class="stat-label">Highest Price</div></div>
            <div class="stat-card" style="background:rgba(248,113,113,.08)"><div class="stat-value" style="color:#f87171">₱<?= $packages ? number_format(min(array_column($packages,'price')),0) : 0 ?></div><div class="stat-label">Lowest Price</div></div>
        </div>
    </div>
</div>

<div id="studio-toast"></div>

<!-- Create / Edit Modal -->
<div id="packageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Create Service Package</h2>
            <button class="close-btn" onclick="closeModal()">&#x2715;</button>
        </div>
        <form id="packageForm" enctype="multipart/form-data">
            <input type="hidden" id="pkg_id" name="package_id" value="">
            <input type="hidden" id="existing_images" name="existing_images" value="[]">

            <div class="modal-body">
                <!-- Section 1: Main Details -->
                <div class="form-section-title">1. Main Details</div>
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="pkg_name">Package Name <span style="color:#dc2626">*</span></label>
                        <input type="text" id="pkg_name" name="name" required placeholder="e.g., Silver Wedding Package">
                    </div>
                    <div class="form-group">
                        <label for="pkg_category">Category</label>
                        <select id="pkg_category" name="category">
                            <option value="">— Select Category —</option>
                            <option value="Portrait">Portrait</option>
                            <option value="Event">Event</option>
                            <option value="Wedding">Wedding</option>
                            <option value="Debut">Debut / Cotillion</option>
                            <option value="Maternity">Maternity</option>
                            <option value="Corporate">Corporate</option>
                            <option value="Product">Product / Commercial</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="pkg_price">Price (₱) <span style="color:#dc2626">*</span></label>
                        <input type="number" id="pkg_price" name="price" step="0.01" min="0" required placeholder="e.g., 15000">
                    </div>
                    <div class="form-group">
                        <label for="pkg_duration">Duration</label>
                        <input type="text" id="pkg_duration" name="duration" placeholder="e.g., 8 Hours">
                    </div>
                    <div class="form-group">
                        <label for="pkg_pax">Max Pax</label>
                        <input type="number" id="pkg_pax" name="pax" min="1" placeholder="e.g., 200">
                    </div>
                    <div class="form-group">
                        <label for="pkg_turnaround">Turnaround Time</label>
                        <input type="text" id="pkg_turnaround" name="turnaround_time" placeholder="e.g., 3 Weeks">
                    </div>
                </div>

                <!-- Section 2: Visuals & Content -->
                <div class="form-section-title">2. Visuals & Content</div>
                <div class="form-group">
                    <label>Sample Portfolio Images <span style="color:#8b949e;font-weight:400">(JPG, PNG, WebP — up to 5) <span id="imgCount" style="color:#10b981"></span></span></label>
                    <div class="upload-area" id="uploadArea">
                        <input type="file" id="sample_images" name="sample_images[]" multiple accept="image/jpeg,image/png,image/webp" onchange="addImages(this)">
                        <div class="icon">🖼️</div>
                        <p><strong>Drag & drop</strong> or click to add photos</p>
                        <p>You can add up to 5 portfolio images total</p>
                    </div>
                    <div class="image-previews" id="imagePreviews"></div>
                </div>
                <div class="form-group">
                    <label for="pkg_description">Description</label>
                    <textarea id="pkg_description" name="description" rows="3" placeholder="Briefly describe what makes this package special..."></textarea>
                </div>
                <div class="form-group">
                    <label for="pkg_inclusions">Package Inclusions <span style="color:#8b949e;font-weight:400">(one per line)</span></label>
                    <textarea id="pkg_inclusions" name="inclusions" rows="5" placeholder="8 hours of coverage&#10;500 edited photos&#10;2 photographers&#10;Online gallery&#10;Printed album (30 spreads)"></textarea>
                </div>

                <!-- Section 3: Dynamic Add-Ons -->
                <div class="form-section-title">3. Optional Add-Ons</div>
                <div id="addonsContainer"></div>
                <button type="button" class="add-addon-btn" onclick="addAddonRow()">+ Add Add-On</button>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn" id="submitBtn">Save Package</button>
            </div>
        </form>
    </div>
</div>

<!-- Package Deep View (gallery → package preview) -->
<div class="deep-view-overlay" id="adminDeepView">
    <div class="deep-view-container">
        <div class="deep-view-carousel">
            <div class="carousel-track" id="adminCarouselTrack"></div>
            <div class="carousel-nav">
                <button type="button" class="carousel-btn" onclick="moveAdminCarousel(-1)">❮</button>
                <button type="button" class="carousel-btn" onclick="moveAdminCarousel(1)">❯</button>
            </div>
            <div class="carousel-dots" id="adminCarouselDots"></div>
        </div>
        <div class="deep-view-content">
            <button type="button" class="close-deep-view" onclick="closeAdminDeepView()">✕</button>
            <div class="dv-header">
                <div class="dv-cat" id="adminDvCat"></div>
                <h1 class="dv-title" id="adminDvTitle"></h1>
                <div class="dv-price" id="adminDvPrice"></div>
            </div>
            <div class="dv-meta-grid">
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="adminDvDuration"></span>
                    <span class="dv-meta-lbl">Duration</span>
                </div>
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="adminDvPax"></span>
                    <span class="dv-meta-lbl">Pax</span>
                </div>
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="adminDvTurnaround"></span>
                    <span class="dv-meta-lbl">Turnaround</span>
                </div>
            </div>
            <div class="dv-section">
                <div class="dv-section-title">Package Inclusions</div>
                <ul class="dv-inclusions" id="adminDvInclusions"></ul>
            </div>
            <div class="dv-actions">
                <button type="button" class="btn-deep-edit" id="adminDvEditBtn" onclick="editFromDeepView()">Edit Package</button>
                <button type="button" class="btn-deep-close" onclick="closeAdminDeepView()">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Full-screen lightbox for unlinked gallery images -->
<div id="imageLightbox" class="gallery-inspect-overlay" onclick="if(event.target===this) closeImageLightbox()">
    <button type="button" class="image-lightbox-close" onclick="closeImageLightbox()">✕</button>
    <img id="imageLightboxImg" class="package-modal-image" src="" alt="Gallery image">
</div>

<script>
<?php
$studioPackageMap = [];
foreach ($packages as $pkg) {
    $studioPackageMap[(int)$pkg['id']] = [
        'id' => (int)$pkg['id'],
        'name' => $pkg['name'],
        'category' => $pkg['category'],
        'price' => (float)$pkg['price'],
        'duration' => $pkg['duration'],
        'pax' => $pkg['pax'],
        'turnaround' => $pkg['turnaround_time'],
        'images' => json_decode($pkg['sample_images'] ?? '[]', true) ?: [],
        'inclusions' => json_decode($pkg['inclusions'] ?? '[]', true) ?: [],
        'addons' => json_decode($pkg['add_ons'] ?? '[]', true) ?: [],
    ];
}
?>
const STUDIO_PACKAGES = <?= json_encode($studioPackageMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let adminCurrentPkg = null;
let adminCurrentSlide = 0;

function handleGalleryClick(item) {
    const pkgId = item.package_id ? parseInt(item.package_id, 10) : 0;
    if (pkgId && STUDIO_PACKAGES[pkgId]) {
        let startIdx = 0;
        const images = STUDIO_PACKAGES[pkgId].images || [];
        if (item.image_url) {
            const idx = images.indexOf(item.image_url);
            if (idx >= 0) startIdx = idx;
        }
        openAdminDeepView(STUDIO_PACKAGES[pkgId], startIdx);
        return;
    }
    openImageLightbox(item.image_url);
}

function openAdminDeepView(pkg, startSlideIndex = 0) {
    adminCurrentPkg = pkg;
    document.getElementById('adminDvCat').textContent = pkg.category || 'Service';
    document.getElementById('adminDvTitle').textContent = pkg.name;
    document.getElementById('adminDvPrice').textContent = '₱' + pkg.price.toLocaleString();
    document.getElementById('adminDvDuration').textContent = pkg.duration || '—';
    document.getElementById('adminDvPax').textContent = pkg.pax || '—';
    document.getElementById('adminDvTurnaround').textContent = pkg.turnaround || '—';
    document.getElementById('adminDvInclusions').innerHTML = (pkg.inclusions || []).map(i => `<li>${i}</li>`).join('');

    const track = document.getElementById('adminCarouselTrack');
    const dots = document.getElementById('adminCarouselDots');
    track.innerHTML = (pkg.images || []).length
        ? pkg.images.map(img => `<div class="carousel-slide"><img class="package-modal-image" src="${img}" alt=""></div>`).join('')
        : '<div class="carousel-slide">📷</div>';
    dots.innerHTML = (pkg.images || []).map((_, i) => `<div class="carousel-dot ${i===0?'active':''}" onclick="goToAdminSlide(${i})"></div>`).join('');

    adminCurrentSlide = Math.min(startSlideIndex, Math.max((pkg.images || []).length - 1, 0));
    updateAdminCarousel();

    document.getElementById('adminDeepView').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeAdminDeepView() {
    document.getElementById('adminDeepView').classList.remove('open');
    document.body.style.overflow = '';
    adminCurrentPkg = null;
}

function editFromDeepView() {
    if (!adminCurrentPkg) return;
    const id = adminCurrentPkg.id;
    closeAdminDeepView();
    editPackage(id);
}

function moveAdminCarousel(dir) {
    const track = document.getElementById('adminCarouselTrack');
    const slides = track.querySelectorAll('.carousel-slide');
    if (!slides.length) return;
    adminCurrentSlide = (adminCurrentSlide + dir + slides.length) % slides.length;
    updateAdminCarousel();
}

function goToAdminSlide(idx) {
    adminCurrentSlide = idx;
    updateAdminCarousel();
}

function updateAdminCarousel() {
    const track = document.getElementById('adminCarouselTrack');
    track.style.transform = `translateX(-${adminCurrentSlide * 100}%)`;
    document.querySelectorAll('#adminCarouselDots .carousel-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === adminCurrentSlide);
    });
}

function openImageLightbox(imageUrl) {
    document.getElementById('imageLightboxImg').src = imageUrl || '';
    document.getElementById('imageLightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeImageLightbox() {
    document.getElementById('imageLightbox').classList.remove('open');
    document.getElementById('imageLightboxImg').src = '';
    if (!document.getElementById('adminDeepView').classList.contains('open')) {
        document.body.style.overflow = '';
    }
}
</script>

<script>
let isEditing = false;

// ── Modal open/close ──────────────────────────────────────────────
function openCreateModal() {
    isEditing = false;
    document.getElementById('modalTitle').textContent = 'Create Service Package';
    document.getElementById('submitBtn').textContent  = 'Save Package';
    document.getElementById('packageForm').reset();
    document.getElementById('pkg_id').value = '';
    document.getElementById('existing_images').value = '[]';
    document.getElementById('imagePreviews').innerHTML = '';
    document.getElementById('addonsContainer').innerHTML = '';
    // Reset accumulated files
    accumulatedFiles = [];
    updateImgCount();
    document.getElementById('packageModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('packageModal').style.display = 'none';
}

window.onclick = e => { if (e.target.id === 'packageModal') closeModal(); };

// ── Multi-Image Upload (accumulating, up to 5) ───────────────────
const MAX_PHOTOS = 5;
let accumulatedFiles = []; // Track new files in an array

function updateImgCount() {
    const existingCount = JSON.parse(document.getElementById('existing_images').value || '[]').length;
    const n = (accumulatedFiles.length || 0) + existingCount;
    const el = document.getElementById('imgCount');
    if (el) el.textContent = n ? `(${n}/5 total)` : '';
}

function addImages(input) {
    const existingCount = JSON.parse(document.getElementById('existing_images').value || '[]').length;
    const remaining = MAX_PHOTOS - (existingCount + accumulatedFiles.length);
    if (remaining <= 0) {
        alert('You can only add up to 5 photos.'); return;
    }
    const newFiles = Array.from(input.files).slice(0, remaining);
    newFiles.forEach(f => accumulatedFiles.push(f));
    renderPreviews();
    updateImgCount();
    input.value = '';
}

function renderPreviews() {
    const container = document.getElementById('imagePreviews');
    container.innerHTML = '';
    
    // Show existing images first
    const existing = JSON.parse(document.getElementById('existing_images').value || '[]');
    existing.forEach((src, idx) => {
        const wrap = document.createElement('div');
        wrap.className = 'image-preview-wrap';
        wrap.innerHTML = `
            <img src="${src}">
            <button type="button" class="remove-img" onclick="removeExistingImg(${idx})" title="Remove Existing">✕</button>`;
        container.appendChild(wrap);
    });

    // Show new files
    accumulatedFiles.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.createElement('div');
            wrap.className = 'image-preview-wrap';
            wrap.innerHTML = `
                <img src="${e.target.result}" title="${file.name}">
                <button type="button" class="remove-img" onclick="removePendingImg(${idx})" title="Remove">✕</button>`;
            container.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    });
}

function removeExistingImg(idx) {
    const existing = JSON.parse(document.getElementById('existing_images').value || '[]');
    existing.splice(idx, 1);
    document.getElementById('existing_images').value = JSON.stringify(existing);
    renderPreviews();
    updateImgCount();
}

function removePendingImg(idx) {
    accumulatedFiles.splice(idx, 1);
    renderPreviews();
    updateImgCount();
}

function showNotice(msg) {
    alert(msg);
}

// Drag & Drop
const ua = document.getElementById('uploadArea');
ua.addEventListener('dragover', e => { e.preventDefault(); ua.classList.add('dragover'); });
ua.addEventListener('dragleave', () => ua.classList.remove('dragover'));
ua.addEventListener('drop', e => {
    e.preventDefault();
    ua.classList.remove('dragover');
    e.preventDefault();
    ua.classList.remove('dragover');
    
    const droppedFiles = Array.from(e.dataTransfer.files);
    const existingCount = JSON.parse(document.getElementById('existing_images').value || '[]').length;
    const remaining = MAX_PHOTOS - (existingCount + accumulatedFiles.length);
    
    if (remaining <= 0) {
        alert('You can only add up to 5 photos total.');
        return;
    }

    droppedFiles.slice(0, remaining).forEach(f => accumulatedFiles.push(f));
    renderPreviews();
    updateImgCount();
});

// ── Add-Ons ───────────────────────────────────────────────────────
function addAddonRow(desc = '', price = '') {
    const row = document.createElement('div');
    row.className = 'addon-row';
    row.innerHTML = `
        <input type="text"   class="addon-desc"  placeholder="e.g., Extra 1 Hour Coverage" value="${desc}">
        <input type="number" class="addon-price" placeholder="₱ Price" min="0" value="${price}">
        <button type="button" class="remove-addon" onclick="this.parentElement.remove()">✕</button>`;
    document.getElementById('addonsContainer').appendChild(row);
}

function collectAddons() {
    return Array.from(document.querySelectorAll('.addon-row')).map(row => ({
        desc:  row.querySelector('.addon-desc').value.trim(),
        price: parseFloat(row.querySelector('.addon-price').value) || 0
    })).filter(a => a.desc);
}

// ── Edit Package ──────────────────────────────────────────────────
async function editPackage(id) {
    try {
        const res  = await fetch(`/current-system/api/studio/package/get/${id}`);
        const data = await res.json();
        if (data.status !== 'success') { alert('Could not load package.'); return; }
        const p = data.package;

        isEditing = true;
        document.getElementById('modalTitle').textContent = 'Edit Service Package';
        document.getElementById('submitBtn').textContent  = 'Update Package';
        document.getElementById('pkg_id').value          = p.id;
        document.getElementById('pkg_name').value        = p.name;
        document.getElementById('pkg_category').value    = p.category || '';
        document.getElementById('pkg_price').value       = p.price;
        document.getElementById('pkg_duration').value    = p.duration || '';
        document.getElementById('pkg_pax').value         = p.pax || '';
        document.getElementById('pkg_turnaround').value  = p.turnaround_time || '';
        document.getElementById('pkg_description').value = p.description || '';
        document.getElementById('pkg_inclusions').value  = p.inclusions.join('\n');
        document.getElementById('existing_images').value = JSON.stringify(p.sample_images || []);

        // Reset and sync new images
        accumulatedFiles = [];
        updateImgCount();
        renderPreviews();

        // Load add-ons
        document.getElementById('addonsContainer').innerHTML = '';
        (p.add_ons || []).forEach(a => addAddonRow(a.desc, a.price));

        document.getElementById('packageModal').style.display = 'block';
    } catch(e) { alert('Error loading package.'); }
}

// ── Toast System ──────────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const t = document.getElementById('studio-toast');
    if (!t) { alert(msg); return; }
    t.textContent = msg;
    t.className = `show ${type}`;
    setTimeout(() => { t.className = ''; }, 3000);
}

// ── Form Submit ───────────────────────────────────────────────────
document.getElementById('packageForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true; btn.textContent = 'Saving...';

    // Manually gather data to be 100% sure we capture current input values
    const fd = new FormData();
    fd.append('package_id',      document.getElementById('pkg_id').value);
    fd.append('name',            document.getElementById('pkg_name').value);
    fd.append('category',        document.getElementById('pkg_category').value);
    fd.append('price',           document.getElementById('pkg_price').value);
    fd.append('duration',        document.getElementById('pkg_duration').value);
    fd.append('pax',             document.getElementById('pkg_pax').value);
    fd.append('turnaround_time', document.getElementById('pkg_turnaround').value);
    fd.append('description',     document.getElementById('pkg_description').value);
    fd.append('inclusions',      document.getElementById('pkg_inclusions').value);
    fd.append('existing_images', document.getElementById('existing_images').value);
    fd.append('add_ons',         JSON.stringify(collectAddons()));
    
    // Append files
    accumulatedFiles.forEach(file => {
        fd.append('sample_images[]', file);
    });

    console.log("Submitting Data:", Object.fromEntries(fd));
    // Optional debug alert:
    // alert("Submitting Name: " + fd.get('name'));

    const url = isEditing
        ? '/current-system/api/studio/package/update'
        : '/current-system/api/studio/package/create';

    try {
        const res    = await fetch(url, { method: 'POST', body: fd });
        const text   = await res.text();
        
        let result;
        try {
            result = JSON.parse(text);
        } catch(e) {
            console.error("Server Response:", text);
            throw new Error("Server returned an invalid response.");
        }

        if (result.status === 'success') {
            showToast(isEditing ? 'Changes saved successfully!' : 'Package created!');
            // Backup alert for immediate feedback
            alert(isEditing ? 'Changes saved successfully!' : 'Package created!');
            
            setTimeout(() => {
                closeModal();
                location.reload();
            }, 500);
        } else {
            showToast(result.message || 'Error saving.', 'error');
            alert(result.message || 'Error saving package.');
            btn.disabled = false;
            btn.textContent = isEditing ? 'Update Package' : 'Save Package';
        }
    } catch(err) {
        showToast(err.message, 'error');
        alert(err.message);
        btn.disabled = false;
        btn.textContent = isEditing ? 'Update Package' : 'Save Package';
    }
});

// ── Toggle Status ─────────────────────────────────────────────────
async function toggleStatus(id, newStatus) {
    const label = newStatus ? 'activate' : 'deactivate';
    if (!confirm(`Are you sure you want to ${label} this package?`)) return;
    const fd = new FormData();
    fd.append('package_id', id);
    fd.append('is_active', newStatus);
    const res = await fetch('/current-system/api/studio/package/toggle-status', { method:'POST', body:fd });
    const r   = await res.json();
    if (r.status === 'success') location.reload();
    else alert(r.message || 'Error updating status.');
}

// ── Delete Package ────────────────────────────────────────────────
async function deletePackage(id) {
    if (!confirm('Delete this package? This cannot be undone.')) return;
    const res = await fetch(`/current-system/api/studio/package/delete/${id}`, { method:'POST' });
    const r   = await res.json();
    if (r.status === 'success') location.reload();
    else alert(r.message || 'Error deleting package.');
}
</script>

<script>
    let pendingLogoFile = null;
    let pendingCoverFile = null;
    let pendingGalleryFiles = [];

    function onLogoSelected(input) {
        if (!input.files || !input.files[0]) return;
        pendingLogoFile = input.files[0];
        previewMirrorImage(input, 'mirror_pfp', false);
    }

    function onCoverSelected(input) {
        if (!input.files || !input.files[0]) return;
        pendingCoverFile = input.files[0];
        previewMirrorImage(input, 'mirror_hero_bg', true);
    }

    function previewMirrorImage(input, targetId, isBg) {
        const target = document.getElementById(targetId);
        if (!input.files || !input.files[0]) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            if (isBg) {
                target.style.backgroundImage = `url('${e.target.result}')`;
            } else {
                const placeholder = document.getElementById('mirror_logo_placeholder');
                if (placeholder) placeholder.remove();

                let img = document.getElementById('mirror_logo_img');
                if (!img) {
                    img = document.createElement('img');
                    img.id = 'mirror_logo_img';
                    img.className = 'logo-preview';
                    img.alt = 'Logo';
                    const overlay = target.querySelector('.avatar-edit');
                    target.insertBefore(img, overlay || null);
                }
                img.src = e.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }

    function previewMirrorGallery(input) {
        const target = document.getElementById('mirror_gallery_previews');
        const addButton = target.querySelector('.mirror-gallery-add');
        if (!input.files) return;

        Array.from(input.files).forEach((file) => {
            const fileIndex = pendingGalleryFiles.length;
            pendingGalleryFiles.push(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const item = document.createElement('div');
                item.className = 'mirror-gallery-item pending-upload';
                item.dataset.pendingIndex = String(fileIndex);
                item.innerHTML = `
                    <img src="${e.target.result}" alt="Pending upload">
                    <button type="button" class="gallery-delete-btn" title="Remove" onclick="removePendingGalleryItem(event, ${fileIndex})">×</button>
                `;
                target.insertBefore(item, addButton);
            };
            reader.readAsDataURL(file);
        });
        input.value = '';
    }

    function removePendingGalleryItem(e, index) {
        e.stopPropagation();
        pendingGalleryFiles[index] = null;
        const el = document.querySelector(`.mirror-gallery-item.pending-upload[data-pending-index="${index}"]`);
        if (el) el.remove();
    }

    async function deleteGalleryImage(e, galleryId) {
        e.stopPropagation();
        if (!confirm('Remove this image from The Visual Gallery?')) return;

        try {
            const res = await fetch(`/current-system/api/gallery/${galleryId}`, { method: 'DELETE' });
            const data = await res.json();
            if (data.status !== 'success') {
                showStudioToast(data.message || 'Failed to delete image', 'error');
                return;
            }
            const item = document.querySelector(`.mirror-gallery-item[data-gallery-id="${galleryId}"]`);
            if (item) item.remove();
            showStudioToast('Gallery image deleted.');
        } catch (err) {
            showStudioToast('Server error while deleting image', 'error');
        }
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    document.getElementById('profileForm').onsubmit = async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        if (pendingLogoFile) {
            formData.delete('profile_picture');
            formData.append('profile_picture', pendingLogoFile, pendingLogoFile.name);
        }
        if (pendingCoverFile) {
            formData.delete('cover_photo');
            formData.append('cover_photo', pendingCoverFile, pendingCoverFile.name);
        }
        pendingGalleryFiles.filter(Boolean).forEach(file => {
            formData.append('portfolio_gallery[]', file, file.name);
        });
        
        try {
            const res = await fetch('/current-system/api/studio/profile/update', {
                method: 'POST',
                body: formData
            });
            const r = await res.json();
            if (r.status === 'success') {
                if (r.studio_logo_url) {
                    const logoImg = document.getElementById('mirror_logo_img');
                    if (logoImg) logoImg.src = r.studio_logo_url;
                }
                showStudioToast('Studio profile updated successfully!');
                setTimeout(() => location.reload(), 1000);
            } else {
                showStudioToast(r.message || 'Error updating profile', 'error');
            }
        } catch (err) {
            showStudioToast('Server error occurred', 'error');
        }
    };

    function showStudioToast(msg, type='success') {
        const t = document.getElementById('studio-toast');
        t.textContent = msg;
        t.className = `show ${type}`;
        setTimeout(() => t.classList.remove('show'), 3000);
    }
</script>
</body>
</html>
