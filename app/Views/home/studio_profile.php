<?php
// Views/home/studio_profile.php — Public Studio Profile Page
$coverColors = ['#1e3a8a,#3b82f6','#064e3b,#10b981','#4c1d95,#8b5cf6','#7f1d1d,#ef4444','#78350f,#f59e0b'];
$coverStyle = !empty($studio['cover_photo']) 
    ? "background: url('{$studio['cover_photo']}') center/cover no-repeat;" 
    : "background: linear-gradient(135deg, " . explode(',', $coverColors[$studio['id'] % count($coverColors)])[0] . ", " . explode(',', $coverColors[$studio['id'] % count($coverColors)])[1] . ");";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($studio['name']) ?> | Heartifact</title>
    <meta name="description" content="View service packages and details for <?= htmlspecialchars($studio['name']) ?> on Heartifact.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:      #050505;
            --surface: rgba(22,22,26,0.9);
            --border:  rgba(255,255,255,0.1);
            --text:    #f0f0f0;
            --muted:   #9ca3af;
            --accent:  #10b981;
            --accent2: #059669;
            --danger:  #ef4444;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; min-height: 100vh; overflow-x: hidden; }

        /* ── Nav ── */
        nav {
            background: rgba(5,5,5,.85);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            padding: 16px 40px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .brand { font-size: 22px; font-weight: 800; background: linear-gradient(to right,var(--accent),var(--accent2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; }
        .nav-back { color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 6px; transition: color .2s; }
        .nav-back:hover { color: var(--text); }

        /* ── Hero Cover ── */
        .hero {
            height: 320px;
            <?= $coverStyle ?>
            position: relative;
            display: flex; align-items: flex-end;
        }
        .hero-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(5,5,5,.85) 0%, transparent 60%); }
        .hero-content { position: relative; z-index: 1; padding: 32px 40px; width: 100%; display: flex; align-items: flex-end; gap: 24px; }
        .studio-avatar {
            width: 100px; height: 100px; border-radius: 24px;
            background: #222;
            backdrop-filter: blur(8px);
            border: 4px solid var(--bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 40px; flex-shrink: 0;
            overflow: hidden;
        }
        .studio-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .hero-meta h1 { font-size: 32px; font-weight: 800; letter-spacing: -.5px; margin-bottom: 4px; }
        .hero-meta .tagline { color: rgba(255,255,255,.7); font-size: 15px; }
        .verified-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(16,185,129,.15); color: var(--accent);
            border: 1px solid rgba(16,185,129,.3); border-radius: 20px;
            padding: 3px 10px; font-size: 12px; font-weight: 600; margin-top: 8px;
        }

        /* ── Container ── */
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 24px; }

        /* ── Stats strip ── */
        .stats-strip {
            display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 40px;
        }
        .stat-box {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; padding: 20px 24px; text-align: center;
            transition: border-color .2s;
        }
        .stat-box:hover { border-color: rgba(16,185,129,.35); }
        .stat-box .val { font-size: 28px; font-weight: 800; color: var(--accent); }
        .stat-box .lbl { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-top: 4px; }

        /* ── Section ── */
        .section-title {
            font-size: 20px; font-weight: 700; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* ── Package Cards ── */
        .packages-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px,1fr)); gap: 24px; }
        .pkg-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 16px; overflow: hidden; cursor: pointer;
            transition: transform .2s, border-color .2s, box-shadow .2s;
        }
        .pkg-card:hover { transform: translateY(-4px); border-color: rgba(16,185,129,.4); box-shadow: 0 12px 32px rgba(0,0,0,.4); }
        .pkg-img {
            height: 200px; object-fit: cover; width: 100%;
            background: linear-gradient(135deg,#1f2937,#374151);
            display: flex; align-items: center; justify-content: center; font-size: 48px;
            overflow: hidden; position: relative;
        }
        .pkg-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pkg-img-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,.6), transparent); display: flex; align-items: flex-end; padding: 16px; opacity: 0; transition: opacity .2s; }
        .pkg-card:hover .pkg-img-overlay { opacity: 1; }
        .view-details-lbl { font-size: 12px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 1px; }

        /* ── Deep View Modal ── */
        .deep-view-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.95); z-index: 1000; backdrop-filter: blur(10px); }
        .deep-view-overlay.open { display: flex; }
        .deep-view-container { display: grid; grid-template-columns: 1.2fr 1fr; width: 100%; height: 100vh; overflow: hidden; }
        
        .deep-view-carousel { background: #000; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .carousel-track { display: flex; height: 100%; width: 100%; transition: transform .5s cubic-bezier(0.4, 0, 0.2, 1); }
        .carousel-slide { min-width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .carousel-slide img { max-width: 100%; max-height: 100%; object-fit: contain; pointer-events: none; }
        
        .carousel-nav { position: absolute; top: 50%; width: 100%; display: flex; justify-content: space-between; padding: 0 20px; transform: translateY(-50%); pointer-events: none; }
        .carousel-btn { width: 50px; height: 50px; border-radius: 50%; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; pointer-events: auto; backdrop-filter: blur(4px); transition: background .2s; }
        .carousel-btn:hover { background: rgba(255,255,255,.2); }
        .carousel-dots { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; }
        .carousel-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,.3); cursor: pointer; }
        .carousel-dot.active { background: var(--accent); width: 24px; border-radius: 4px; }

        .deep-view-content { background: #111; padding: 60px; overflow-y: auto; position: relative; border-left: 1px solid var(--border); }
        .close-deep-view { position: absolute; top: 30px; right: 30px; background: none; border: none; color: var(--muted); font-size: 32px; cursor: pointer; transition: color .2s; }
        .close-deep-view:hover { color: #fff; }

        .dv-header { margin-bottom: 40px; }
        .dv-cat { font-size: 14px; color: var(--accent); font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .dv-title { font-size: 42px; font-weight: 800; letter-spacing: -1px; margin-bottom: 10px; }
        .dv-price { font-size: 32px; font-weight: 700; color: #fff; }

        .dv-section { margin-bottom: 32px; }
        .dv-section-title { font-size: 16px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .dv-section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        
        .dv-inclusions { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .dv-inclusions li { display: flex; align-items: center; gap: 10px; font-size: 15px; color: #d1d5db; }
        .dv-inclusions li::before { content: '✓'; color: var(--accent); font-weight: 900; }

        .dv-meta-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 40px; }
        .dv-meta-box { background: rgba(255,255,255,.05); padding: 16px; border-radius: 12px; text-align: center; border: 1px solid var(--border); }
        .dv-meta-val { display: block; font-size: 18px; font-weight: 700; color: #fff; }
        .dv-meta-lbl { font-size: 11px; color: var(--muted); text-transform: uppercase; margin-top: 4px; }

        .dv-actions { display: flex; gap: 16px; position: sticky; bottom: 0; background: #111; padding-top: 20px; margin-top: 20px; }
        .btn-book { flex: 2; padding: 18px; background: linear-gradient(to right, var(--accent), var(--accent2)); color: #fff; border: none; border-radius: 12px; font-size: 16px; font-weight: 800; cursor: pointer; transition: transform .2s, opacity .2s; }
        .btn-book:hover { opacity: .9; transform: translateY(-2px); }
        .btn-inquire { flex: 1; padding: 18px; background: rgba(255,255,255,.05); border: 1px solid var(--border); color: #fff; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background .2s; }
        .btn-inquire:hover { background: rgba(255,255,255,.1); }

        /* ── Rich Card Specifics ── */
        .pkg-body { padding: 24px; }
        .pkg-cat { font-size: 11px; font-weight: 800; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .pkg-name { font-size: 22px; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px; }
        .pkg-price { font-size: 26px; font-weight: 800; color: var(--accent); margin-bottom: 16px; }
        .pkg-meta { display: flex; gap: 10px; margin-bottom: 20px; }
        .pkg-meta span { background: rgba(255,255,255,.05); border: 1px solid var(--border); padding: 6px 12px; border-radius: 20px; font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 6px; }
        
        .pkg-inclusions { list-style: none; margin-bottom: 20px; }
        .pkg-inclusions li { font-size: 13px; color: var(--muted); margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
        .pkg-inclusions li::before { content: '•'; color: var(--accent); font-weight: bold; }

        .pkg-addons { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .addon-tag { font-size: 11px; font-weight: 700; background: rgba(16,185,129,.1); color: var(--accent); border: 1px solid rgba(16,185,129,.2); padding: 4px 10px; border-radius: 6px; }

        .pkg-cta { width: 100%; padding: 16px; background: var(--accent); color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 800; cursor: pointer; transition: background .2s, transform .2s; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .pkg-cta:hover { background: var(--accent2); transform: translateY(-2px); }

        .carousel-btn { z-index: 10; width: 60px; height: 60px; font-size: 24px; }

        /* ── Multi-Step Booking Form ── */
        .booking-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.85); z-index: 2000; backdrop-filter: blur(10px); align-items: center; justify-content: center; }
        .booking-overlay.open { display: flex; }
        .booking-box { background: #16161a; border: 1px solid var(--border); border-radius: 24px; width: 100%; max-width: 600px; padding: 40px; box-shadow: 0 32px 64px rgba(0,0,0,.5); }
        
        .step-indicator { display: flex; justify-content: space-between; margin-bottom: 40px; position: relative; }
        .step-indicator::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 2px; background: var(--border); z-index: 0; }
        .step-dot { width: 32px; height: 32px; border-radius: 50%; background: #222; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: var(--muted); position: relative; z-index: 1; }
        .step-dot.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .step-dot.done { background: var(--accent2); border-color: var(--accent2); color: #fff; }

        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeIn .3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .step-title { font-size: 24px; font-weight: 800; margin-bottom: 8px; }
        .step-sub { font-size: 14px; color: var(--muted); margin-bottom: 24px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: .5px; }
        .inp { width: 100%; padding: 14px; background: rgba(255,255,255,.05); border: 1px solid var(--border); border-radius: 12px; color: #fff; font-size: 15px; transition: border-color .2s, background .2s; }
        .inp:focus { outline: none; border-color: var(--accent); background: rgba(255,255,255,.08); }
        .inp:read-only { opacity: .6; cursor: not-allowed; }

        .terms-box { background: rgba(0,0,0,.3); border: 1px solid var(--border); border-radius: 12px; padding: 20px; height: 200px; overflow-y: auto; font-size: 13px; line-height: 1.6; color: #d1d5db; margin-bottom: 20px; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .checkbox-group input { width: 18px; height: 18px; border-radius: 4px; }

        .booking-actions { display: flex; justify-content: space-between; margin-top: 32px; gap: 16px; }
        .btn-prev { padding: 14px 24px; background: rgba(255,255,255,.05); border: 1px solid var(--border); color: #fff; border-radius: 12px; font-weight: 700; cursor: pointer; }
        .btn-next { flex: 1; padding: 14px; background: var(--accent); color: #fff; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; }
        .btn-pay { flex: 1; padding: 14px; background: #fff; color: #000; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }

        /* ── Toast ── */
        .toast { position: fixed; top: 24px; right: 24px; padding: 14px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; z-index: 3000; transform: translateX(120%); transition: transform .3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 10px 30px rgba(0,0,0,.3); }
        .toast.show { transform: translateX(0); }
        .toast.success { background: #10b981; color: #fff; }
        .toast.error { background: #ef4444; color: #fff; }

        /* ── Floating Chat Window ── */
        .chat-widget { position: fixed; bottom: 30px; right: 30px; width: 380px; height: 550px; background: #050505; border: 1px solid var(--border); border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.8); display: none; flex-direction: column; overflow: hidden; z-index: 5000; animation: slideUp .3s ease; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .chat-widget.open { display: flex; }
        .chat-header { background: #111; padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .chat-header h3 { font-size: 15px; font-weight: 700; color: #fff; }
        .chat-close { background: none; border: none; color: var(--muted); font-size: 20px; cursor: pointer; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; background: radial-gradient(circle at top right, #0a0a0a, #050505); }
        .msg { max-width: 85%; padding: 12px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; position: relative; }
        .msg.client { align-self: flex-end; background: var(--accent); color: #fff; border-bottom-right-radius: 4px; }
        .msg.studio { align-self: flex-start; background: #222; color: #f0f0f0; border-bottom-left-radius: 4px; }
        .msg-time { display: block; font-size: 10px; margin-top: 5px; opacity: 0.6; }
        .chat-input-area { padding: 16px; border-top: 1px solid var(--border); background: #080808; display: flex; gap: 10px; }
        .chat-input { flex: 1; background: #111; border: 1px solid #333; color: #fff; padding: 10px 14px; border-radius: 10px; font-size: 14px; outline: none; }
        .chat-send { background: var(--accent); color: #fff; border: none; width: 38px; height: 38px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        
        .btn-message { padding: 10px 20px; background: rgba(255,255,255,.05); border: 1px solid var(--border); color: #fff; border-radius: 30px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; display: flex; align-items: center; gap: 8px; margin-top: 10px; width: fit-content; }
        .btn-message:hover { background: rgba(255,255,255,.1); border-color: var(--accent); }
        .btn-message svg { width: 16px; height: 16px; fill: var(--accent); }
    </style>
</head>
<body>

<nav>
    <a href="/current-system/" class="brand">Heartifact</a>
    <a href="/current-system/dashboard" class="nav-back">← Back to Studios</a>
</nav>

<!-- Hero -->
<div class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="studio-avatar">
            <?php if(!empty($studio['profile_picture'])): ?>
                <img src="<?= htmlspecialchars($studio['profile_picture']) ?>" alt="Logo">
            <?php else: ?>
                📸
            <?php endif; ?>
        </div>
        <div class="hero-meta">
            <h1><?= htmlspecialchars($studio['name']) ?></h1>
            <div class="tagline">
                <?php if(!empty($studio['categories'])): ?>
                    <?= htmlspecialchars($studio['categories']) ?>
                <?php else: ?>
                    Premium Photography Studio
                <?php endif; ?>
                · <?= htmlspecialchars($studio['owner_display_name'] ?? $studio['owner_name'] ?? 'Studio Owner') ?>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <div class="verified-badge">✓ Verified Studio</div>
                <button class="btn-message" onclick="toggleChat()">
                    <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H5.17L4 17.17V4h16v12z"/></svg>
                    Message
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- About & Logistics Section -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; margin-bottom: 60px;">
        <div>
            <div class="section-title">📖 Studio Story</div>
            <div style="color: var(--muted); line-height: 1.8; font-size: 15px;">
                <?= !empty($studio['bio']) ? nl2br(htmlspecialchars($studio['bio'])) : "No bio provided yet. This studio specializes in professional photography and creative sessions." ?>
            </div>
            
            <div class="section-title" style="margin-top: 40px;">🎨 The Visual Gallery</div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px;">
                <?php 
                $gallery = json_decode($studio['portfolio_gallery'] ?? '[]', true) ?: [];
                if(empty($gallery)): ?>
                    <p style="color: var(--muted); font-size: 14px;">No gallery images uploaded yet.</p>
                <?php else: ?>
                    <?php foreach($gallery as $img): ?>
                        <div style="aspect-ratio: 1; border-radius: 12px; overflow: hidden; cursor: pointer; border: 1px solid var(--border);" onclick="openGalleryView('<?= $img ?>')">
                            <img src="<?= htmlspecialchars($img) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform .3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div>
            <div class="section-title">📍 Location</div>
            <div style="background: var(--surface); border: 1px solid var(--border); padding: 20px; border-radius: 16px; margin-bottom: 24px;">
                <div style="font-size: 14px; line-height: 1.5;"><?= htmlspecialchars($studio['address'] ?? 'Davao City, Philippines') ?></div>
            </div>
            
            <div class="section-title">⏰ Opening Hours</div>
            <div style="background: var(--surface); border: 1px solid var(--border); padding: 20px; border-radius: 16px;">
                <div style="font-size: 14px; color: var(--muted); line-height: 1.8;">
                    <?= !empty($studio['opening_hours']) ? nl2br(htmlspecialchars($studio['opening_hours'])) : "Mon - Sat: 9:00 AM - 6:00 PM\nSun: Closed" ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Strip -->
    <div class="stats-strip">
        <div class="stat-box">
            <div class="val"><?= count($packages) ?></div>
            <div class="lbl">Active Packages</div>
        </div>
        <div class="stat-box">
            <div class="val">
                <?php
                $prices = array_column($packages, 'price');
                echo $prices ? '₱' . number_format(min($prices), 0) : '—';
                ?>
            </div>
            <div class="lbl">Starting Price</div>
        </div>
        <div class="stat-box">
            <div class="val">⭐ 4.9</div>
            <div class="lbl">Average Rating</div>
        </div>
    </div>

    <!-- Packages -->
    <div class="section-title">📦 Service Packages</div>

    <?php if (empty($packages)): ?>
        <div class="empty">
            <h3>No packages listed yet</h3>
            <p>This studio hasn't published any service packages yet. Check back soon!</p>
        </div>
    <?php else: ?>
        <div class="packages-grid">
            <?php foreach ($packages as $pkg):
                $images   = json_decode($pkg['sample_images'] ?? '[]', true) ?: [];
                $incs     = json_decode($pkg['inclusions']    ?? '[]', true) ?: [];
                $addons   = json_decode($pkg['add_ons']       ?? '[]', true) ?: [];
                
                // Prepare data for JS
                $pkgData = [
                    'id' => $pkg['id'],
                    'name' => $pkg['name'],
                    'category' => $pkg['category'],
                    'price' => (float)$pkg['price'],
                    'duration' => $pkg['duration'],
                    'pax' => $pkg['pax'],
                    'turnaround' => $pkg['turnaround_time'],
                    'images' => $images,
                    'inclusions' => $incs,
                    'addons' => $addons
                ];
            ?>
            <div class="pkg-card" onclick='openDeepView(<?= htmlspecialchars(json_encode($pkgData), ENT_QUOTES) ?>)'>
                <div class="pkg-img">
                    <?php if (!empty($images[0])): ?>
                        <img src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($pkg['name']) ?>" onerror="this.parentElement.innerHTML='📷'">
                    <?php else: ?>
                        📷
                    <?php endif; ?>
                    <div class="pkg-img-overlay">
                        <span class="view-details-lbl">View Portfolio & Details</span>
                    </div>
                </div>

                <div class="pkg-body">
                    <?php if ($pkg['category']): ?><div class="pkg-cat"><?= htmlspecialchars($pkg['category']) ?></div><?php endif; ?>
                    <div class="pkg-name"><?= htmlspecialchars($pkg['name']) ?></div>
                    <div class="pkg-price">₱<?= number_format($pkg['price'], 2) ?></div>

                    <div class="pkg-meta">
                        <?php if ($pkg['duration']): ?><span>⏱ <?= htmlspecialchars($pkg['duration']) ?></span><?php endif; ?>
                        <?php if ($pkg['pax']):      ?><span>👥 <?= (int)$pkg['pax'] ?> pax</span><?php endif; ?>
                        <span>📅 <?= htmlspecialchars($pkg['turnaround'] ?? '1 week') ?></span>
                    </div>

                    <?php if (!empty($incs)): ?>
                        <ul class="pkg-inclusions">
                            <?php foreach (array_slice($incs, 0, 4) as $inc): ?>
                                <li><?= htmlspecialchars($inc) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($addons)): ?>
                        <div class="pkg-addons">
                            <?php foreach (array_slice($addons, 0, 2) as $ao): ?>
                                <span class="addon-tag">+<?= htmlspecialchars($ao['desc'] ?? '') ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <button class="pkg-cta">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Book Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="toast" id="toast"></div>

<!-- ── Deep View Overlay ── -->
<div class="deep-view-overlay" id="deepView">
    <div class="deep-view-container">
        <div class="deep-view-carousel">
            <div class="carousel-track" id="carouselTrack"></div>
            <div class="carousel-nav">
                <button class="carousel-btn" onclick="moveCarousel(-1)">❮</button>
                <button class="carousel-btn" onclick="moveCarousel(1)">❯</button>
            </div>
            <div class="carousel-dots" id="carouselDots"></div>
        </div>
        
        <div class="deep-view-content">
            <button class="close-deep-view" onclick="closeDeepView()">✕</button>
            
            <div class="dv-header">
                <div class="dv-cat" id="dvCat"></div>
                <h1 class="dv-title" id="dvTitle"></h1>
                <div class="dv-price" id="dvPrice"></div>
            </div>

            <div class="dv-meta-grid">
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="dvDuration"></span>
                    <span class="dv-meta-lbl">Duration</span>
                </div>
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="dvPax"></span>
                    <span class="dv-meta-lbl">Pax</span>
                </div>
                <div class="dv-meta-box">
                    <span class="dv-meta-val" id="dvTurnaround"></span>
                    <span class="dv-meta-lbl">Turnaround</span>
                </div>
            </div>

            <div class="dv-section">
                <div class="dv-section-title">Package Inclusions</div>
                <ul class="dv-inclusions" id="dvInclusions"></ul>
            </div>

            <div class="dv-actions">
                <button class="btn-book" onclick="startBooking()">Book Now</button>
                <button class="btn-inquire" onclick="openLegacyInquiry()">Inquire</button>
            </div>
        </div>
    </div>
</div>

<!-- ── Multi-Step Booking Form ── -->
<div class="booking-overlay" id="bookingOverlay">
    <div class="booking-box">
        <div class="step-indicator">
            <div class="step-dot active" data-step="1">1</div>
            <div class="step-dot" data-step="2">2</div>
            <div class="step-dot" data-step="3">3</div>
        </div>

        <form id="bookingForm">
            <!-- Step 1: Client Info -->
            <div class="step-content active" data-step="1">
                <h2 class="step-title">Client Information</h2>
                <p class="step-sub">Please provide your contact details.</p>
                
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" class="inp" id="b_name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email Address (Read-only)</label>
                    <input type="email" class="inp" id="b_email" readonly>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" class="inp" id="b_phone" required placeholder="0912 345 6789">
                </div>
            </div>

            <!-- Step 2: Shoot Logistics -->
            <div class="step-content" data-step="2">
                <h2 class="step-title">Shoot Logistics</h2>
                <p class="step-sub">Tell us when and where the magic happens.</p>
                
                <div class="form-group">
                    <label>Event/Shoot Type</label>
                    <input type="text" class="inp" id="b_type" readonly>
                </div>
                <div class="form-group">
                    <label>Venue / Location</label>
                    <input type="text" class="inp" id="b_venue" required placeholder="Studio or External Venue Address">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="inp" id="b_date" required>
                    </div>
                    <div class="form-group">
                        <label>Preferred Time</label>
                        <input type="time" class="inp" id="b_time" required>
                    </div>
                </div>
            </div>

            <!-- Step 3: Terms & Payment -->
            <div class="step-content" data-step="3">
                <h2 class="step-title">Payment & Terms</h2>
                <p class="step-sub">Select your payment preference and agree to the terms.</p>
                
                <div class="form-group">
                    <label>Payment Type</label>
                    <div style="display: grid; gap: 12px; margin-bottom: 24px;">
                        <label class="inp" style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 14px;">
                            <input type="radio" name="payment_type" value="downpayment" checked onchange="updatePayButton()">
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: #fff;">Downpayment (Secure Slot)</div>
                                <div style="font-size: 12px; color: var(--muted);">Fixed at &#8369;1,000.00</div>
                            </div>
                        </label>
                        <label class="inp" style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 14px;">
                            <input type="radio" name="payment_type" value="partial" onchange="updatePayButton()">
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: #fff;">Partial Payment (50%)</div>
                                <div style="font-size: 12px; color: var(--muted);" id="partialAmtLabel">&#8369;0.00</div>
                            </div>
                        </label>
                        <label class="inp" style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 14px;">
                            <input type="radio" name="payment_type" value="full" onchange="updatePayButton()">
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: #fff;">Full Payment</div>
                                <div style="font-size: 12px; color: var(--muted);" id="fullAmtLabel">&#8369;0.00</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="terms-box" style="height: 120px;">
                    <strong>Reservation Policy</strong><br>
                    1. A non-refundable reservation fee is required to secure your slot.<br>
                    2. This amount will be deducted from your total package price.<br>
                    3. Rescheduling must be done at least 3 days prior to the shoot date.<br>
                    4. Cancellation forfeits the reservation amount.<br><br>
                    <strong>Service Agreement</strong><br>
                    The studio will provide professional photography services as described in the selected package. Final edited outputs will be delivered within the specified turnaround time.
                </div>

                <label class="checkbox-group" style="margin-top: 10px;">
                    <input type="checkbox" id="b_terms" required onchange="updatePayButton()">
                    <span style="font-size: 12px;">I agree to the Terms & Conditions and understand the reservation fee rules.</span>
                </label>
            </div>

            <div class="booking-actions">
                <button type="button" class="btn-prev" id="btnPrev" onclick="changeStep(-1)" style="display:none">Back</button>
                <button type="button" class="btn-next" id="btnNext" onclick="changeStep(1)">Next Step</button>
                <button type="submit" class="btn-pay" id="btnPay" style="display:none">
                    <span>Pay &#8369;1,000 Reservation</span>
                    <img src="https://dashboard.paymongo.com/static/media/paymongo-logo.7f1d1d.svg" height="16" style="filter: brightness(0) invert(1)">
                </button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
let currentPkg = null;
let currentSlide = 0;
let currentStep = 1;

function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = `toast show ${type}`;
    t.style.background = type === 'success' ? '#10b981' : '#ef4444';
    setTimeout(() => t.classList.remove('show'), 4000);
}

// ── Deep View Logic ──
function openDeepView(pkg) {
    currentPkg = pkg;
    document.getElementById('dvCat').textContent = pkg.category || 'Service';
    document.getElementById('dvTitle').textContent = pkg.name;
    document.getElementById('dvPrice').textContent = '₱' + pkg.price.toLocaleString();
    document.getElementById('dvDuration').textContent = pkg.duration || '—';
    document.getElementById('dvPax').textContent = pkg.pax || '—';
    document.getElementById('dvTurnaround').textContent = pkg.turnaround || '—';
    
    // Inclusions
    const inclList = document.getElementById('dvInclusions');
    inclList.innerHTML = pkg.inclusions.map(i => `<li>${i}</li>`).join('');
    
    // Carousel
    const track = document.getElementById('carouselTrack');
    const dots = document.getElementById('carouselDots');
    track.innerHTML = pkg.images.length ? pkg.images.map(img => `<div class="carousel-slide"><img src="${img}" alt=""></div>`).join('') : '<div class="carousel-slide">📷</div>';
    dots.innerHTML = pkg.images.map((_, i) => `<div class="carousel-dot ${i===0?'active':''}" onclick="goToSlide(${i})"></div>`).join('');
    
    currentSlide = 0;
    updateCarousel();
    
    document.getElementById('deepView').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDeepView() {
    document.getElementById('deepView').classList.remove('open');
    document.body.style.overflow = '';
}

function moveCarousel(dir) {
    const track = document.getElementById('carouselTrack');
    const slides = track.querySelectorAll('.carousel-slide');
    if (!slides.length) return;
    currentSlide = (currentSlide + dir + slides.length) % slides.length;
    updateCarousel();
}

function goToSlide(idx) {
    currentSlide = idx;
    updateCarousel();
}

function updateCarousel() {
    const track = document.getElementById('carouselTrack');
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
    document.querySelectorAll('.carousel-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === currentSlide);
    });
}

// ── Booking Flow Logic ──
function updatePayButton() {
    if (!currentPkg) return;
    const paymentType = document.querySelector('input[name="payment_type"]:checked').value;
    const termsAgreed = document.getElementById('b_terms').checked;
    const btnPay = document.getElementById('btnPay');
    const btnText = btnPay.querySelector('span');

    let amount = 1000;
    let label = "₱1,000 Reservation";

    if (paymentType === 'partial') {
        amount = currentPkg.price * 0.5;
        label = `₱${amount.toLocaleString()} Partial Payment`;
    } else if (paymentType === 'full') {
        amount = currentPkg.price;
        label = `₱${amount.toLocaleString()} Full Payment`;
    }

    btnText.textContent = `Pay ${label}`;
    btnPay.disabled = !termsAgreed;
    btnPay.style.opacity = termsAgreed ? '1' : '0.5';
    btnPay.style.cursor = termsAgreed ? 'pointer' : 'not-allowed';
}

function updateStepUI() {
    document.querySelectorAll('.step-content').forEach(s => s.classList.toggle('active', s.dataset.step == currentStep));
    document.querySelectorAll('.step-dot').forEach(d => {
        d.classList.toggle('active', d.dataset.step == currentStep);
        d.classList.toggle('done', d.dataset.step < currentStep);
    });
    
    document.getElementById('btnPrev').style.display = currentStep === 1 ? 'none' : 'block';
    document.getElementById('btnNext').style.display = currentStep === 3 ? 'none' : 'block';
    document.getElementById('btnPay').style.display = currentStep === 3 ? 'flex' : 'none';

    if (currentStep === 3) {
        updatePayButton();
    }
}

async function startBooking() {
    try {
        const res = await fetch('/current-system/api/client/session-info');
        const user = await res.json();
        
        if (user.status === 'error') {
            showToast('Please login to book a session.', 'error');
            setTimeout(() => window.location.href = '/current-system/login', 1500);
            return;
        }
        
        // Prefill Step 1
        document.getElementById('b_name').value = user.name || '';
        document.getElementById('b_email').value = user.email || '';
        
        // Prefill Step 2
        document.getElementById('b_type').value = currentPkg.name;

        // Set Step 3 labels
        document.getElementById('partialAmtLabel').textContent = `₱${(currentPkg.price * 0.5).toLocaleString()}`;
        document.getElementById('fullAmtLabel').textContent = `₱${currentPkg.price.toLocaleString()}`;
        
        closeDeepView();
        document.getElementById('bookingOverlay').classList.add('open');
        currentStep = 1;
        updateStepUI();
    } catch (e) {
        showToast('Error connecting to server.', 'error');
    }
}

function changeStep(dir) {
    if (dir === 1 && !validateStep(currentStep)) return;
    currentStep += dir;
    updateStepUI();
}

function validateStep(step) {
    const content = document.querySelector(`.step-content[data-step="${step}"]`);
    const inputs = content.querySelectorAll('input[required]');
    for (let input of inputs) {
        if (!input.value.trim()) {
            showToast(`Please fill in all required fields.`, 'error');
            input.focus();
            return false;
        }
    }
    return true;
}

document.getElementById('bookingForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!document.getElementById('b_terms').checked) {
        showToast('You must agree to the terms.', 'error');
        return;
    }
    
    const btn = document.getElementById('btnPay');
    const btnText = btn.querySelector('span');
    const paymentType = document.querySelector('input[name="payment_type"]:checked').value;
    
    btn.disabled = true;
    btnText.textContent = 'Processing...';
    
    const formData = {
        studio_id: STUDIO_ID,
        package_id: currentPkg.id,
        client_name: document.getElementById('b_name').value,
        client_email: document.getElementById('b_email').value,
        client_phone: document.getElementById('b_phone').value,
        shoot_type: document.getElementById('b_type').value,
        venue: document.getElementById('b_venue').value,
        shoot_date: document.getElementById('b_date').value,
        shoot_time: document.getElementById('b_time').value,
        payment_type: paymentType,
        total_price: currentPkg.price,
        terms_agreed: 1
    };
    
    try {
        const res = await fetch('/current-system/api/client/booking/create', {
            method: 'POST',
            body: JSON.stringify(formData)
        });
        const result = await res.json();
        
        if (result.status === 'success') {
            showToast('Booking initiated! Redirecting to payment...');
            window.location.href = result.checkout_url;
        } else {
            showToast(result.message || 'Error creating booking.', 'error');
            btn.disabled = false;
            updatePayButton();
        }
    } catch (err) {
        showToast('Network error. Please try again.', 'error');
        btn.disabled = false;
        updatePayButton();
    }
});

function openLegacyInquiry() {
    const pkgName = currentPkg.name;
    const studioName = '<?= htmlspecialchars(addslashes($studio['name'] ?? ''), ENT_QUOTES) ?>';
    const subject = encodeURIComponent('Inquiry: ' + pkgName + ' @ ' + studioName);
    window.location.href = 'mailto:?subject=' + subject;
}

window.onclick = function(event) {
    const dv = document.getElementById('deepView');
    const bo = document.getElementById('bookingOverlay');
    if (event.target == dv) closeDeepView();
    if (event.target == bo) bo.classList.remove('open');
}
</script>
<!-- Chat Widget -->
<div id="chatWidget" class="chat-widget">
    <div class="chat-header">
        <h3>Chat with <?= htmlspecialchars($studio['name']) ?></h3>
        <button class="chat-close" onclick="toggleChat()">✕</button>
    </div>
    <div id="chatMessages" class="chat-messages">
        <!-- Messages appear here -->
    </div>
    <div class="chat-input-area">
        <input type="text" id="chatInput" class="chat-input" placeholder="Type a message..." onkeypress="if(event.key==='Enter') sendMessage()">
        <button class="chat-send" onclick="sendMessage()">
            <svg style="width:18px;height:18px;fill:#fff" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
    </div>
</div>

<script>
    // ── Global State ──
    const STUDIO_ID = <?= $studio['id'] ?>;
    const OWNER_ID  = <?= $studio['owner_id'] ?>;
    const MY_ID     = <?= $_SESSION['user_id'] ?? 'null' ?>;
    
    let chatOpen = false;
    let pollInterval = null;

    function toggleChat() {
        if (!MY_ID) {
            alert("Please login to message this studio.");
            return;
        }
        const w = document.getElementById('chatWidget');
        chatOpen = !chatOpen;
        w.classList.toggle('open', chatOpen);
        
        if (chatOpen) {
            loadMessages();
            startPolling();
        } else {
            stopPolling();
        }
    }

    async function loadMessages() {
        if (!chatOpen) return;
        try {
            const res = await fetch(`/current-system/api/messaging/history?other_user_id=${OWNER_ID}`);
            const r = await res.json();
            if (r.status === 'success') {
                renderMessages(r.data);
            }
        } catch (e) { console.error("Chat load error", e); }
    }

    function renderMessages(msgs) {
        const container = document.getElementById('chatMessages');
        const wasScrolledBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 50;
        
        container.innerHTML = msgs.map(m => `
            <div class="msg ${m.sender_id == MY_ID ? 'client' : 'studio'}">
                ${m.message_text}
                <span class="msg-time">${new Date(m.timestamp).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
            </div>
        `).join('');
        
        if (wasScrolledBottom) {
            container.scrollTop = container.scrollHeight;
        }
    }

    async function sendMessage() {
        const inp = document.getElementById('chatInput');
        const text = inp.value.trim();
        if (!text) return;
        
        inp.value = '';
        const fd = new FormData();
        fd.append('receiver_id', OWNER_ID);
        fd.append('message_text', text);
        
        try {
            const res = await fetch('/current-system/api/messaging/send', { method: 'POST', body: fd });
            const r = await res.json();
            if (r.status === 'success') {
                loadMessages();
            }
        } catch (e) { console.error("Send error", e); }
    }

    function startPolling() {
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(loadMessages, 3000);
    }
    function stopPolling() {
        if (pollInterval) clearInterval(pollInterval);
    }

    function openGalleryView(imgUrl) {
        // We reuse the Deep View Carousel structure for a simple gallery viewer
        const track = document.getElementById('carouselTrack');
        const dots = document.getElementById('carouselDots');
        
        track.innerHTML = `<div class="carousel-slide"><img src="${imgUrl}" alt="Portfolio Gallery"></div>`;
        dots.innerHTML = ''; // No dots needed for single image view
        
        currentSlide = 0;
        updateCarousel();
        
        document.getElementById('dvCat').textContent = 'Portfolio Gallery';
        document.getElementById('dvTitle').textContent = 'Studio Work';
        document.getElementById('dvPrice').textContent = '';
        document.getElementById('dvDuration').textContent = '—';
        document.getElementById('dvPax').textContent = '—';
        document.getElementById('dvTurnaround').textContent = '—';
        document.getElementById('dvInclusions').innerHTML = '';
        
        document.getElementById('deepView').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    window.onload = () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'success') {
            showToast('Payment Successful! Your booking is now confirmed. 🎉');
        } else if (urlParams.get('status') === 'cancelled') {
            showToast('Payment was cancelled. You can try booking again.', 'error');
        }
    };
</script>

</body>
</html>
