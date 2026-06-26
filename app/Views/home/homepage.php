<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heartifact | Marketplace</title>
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
            --gold: #d4af37;
            --gold-glow: rgba(212, 175, 55, 0.2);
            --gradient-start: #10b981;
            --gradient-end: #059669;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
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
            z-index: 500;
        }

        .navbar-left { display: flex; align-items: center; gap: 40px; flex: 1; }
        
        .brand {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .search-bar {
            flex-grow: 1;
            max-width: 400px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            padding-left: 40px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            color: var(--text-main);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus { border-color: var(--accent); }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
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
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            border: 1px solid var(--gold);
            border-radius: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 0 10px var(--gold-glow);
        }
        .portal-btn:hover {
            background-color: var(--gold-glow);
            box-shadow: 0 0 15px var(--gold-glow);
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #ec4899);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }

        .container {
            max-width: 1400px;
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

        .studio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .studio-card {
            background-color: var(--surface);
            border-radius: 16px;
            overflow: hidden;
            text-decoration: none;
            color: var(--text-main);
            border: 1px solid var(--border);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .studio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
            border-color: #333;
        }

        .studio-cover {
            height: 200px;
            background: linear-gradient(45deg, #1f2937, #374151); /* Fallback gradient */
            position: relative;
        }
        
        /* Pseudo-random gradients for placeholder covers based on ID */
        .cover-1 { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
        .cover-2 { background: linear-gradient(135deg, #064e3b, #10b981); }
        .cover-3 { background: linear-gradient(135deg, #4c1d95, #8b5cf6); }
        .cover-4 { background: linear-gradient(135deg, #7f1d1d, #ef4444); }
        .cover-5 { background: linear-gradient(135deg, #78350f, #f59e0b); }

        .rating-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .studio-info {
            padding: 20px;
        }

        .studio-info h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
            font-weight: 600;
        }

        .studio-type {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 16px;
        }

        .studio-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .price {
            font-weight: 600;
            font-size: 16px;
        }
        .price span {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 400;
        }

        .studio-avatar-mini {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            border: 3px solid var(--surface);
            position: absolute;
            bottom: -25px;
            left: 20px;
            background: #222;
            object-fit: cover;
            z-index: 2;
        }

        .category-tags {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .tag {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            background: rgba(16,185,129,0.1);
            color: var(--accent);
            padding: 2px 8px;
            border-radius: 4px;
        }

        .bio-snippet {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 15px;
        }

            </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <a href="/current-system/homepage" class="brand">Heartifact</a>
            <form method="GET" action="/current-system/homepage" style="flex-grow: 1; max-width: 400px; position: relative;">
            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" placeholder="Find a studio in Davao..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
        </form>
        </div>
        <div class="navbar-right">
            <?php $notifRole = 'customer'; $notifTitle = 'Your Notifications'; $enableToasts = false; require __DIR__ . '/../partials/notification_bell.php'; ?>
            <a href="/current-system/bookings" class="nav-link">My Bookings</a>
            <a href="/current-system/chats" class="nav-link">Chats</a>
            <a href="/current-system/jobs" class="nav-link">Job Marketplace</a>
            <a href="/current-system/portal/gatekeeper?role=Studio_Owner" class="portal-btn">Studio Portal</a>
            <a href="/current-system/portal/gatekeeper?role=Supplier" class="portal-btn">Supplier Portal</a>
            <a href="/current-system/logout" class="nav-link" style="margin-left: 10px;">Sign Out</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

    <div class="container">
        <div class="marketplace-header">
            <?php if (!empty($_GET['search'])): ?>
                <h1>Search Results</h1>
                <p>Found <?= count($studios) ?> studio(s) matching "<?= htmlspecialchars($_GET['search']) ?>"</p>
            <?php else: ?>
                <h1>Featured Studios</h1>
                <p>Discover top-tier photography spaces and book your next session.</p>
            <?php endif; ?>
        </div>

        <div class="studio-grid">
            <?php if (empty($studios)): ?>
                <div style="color: var(--text-muted); grid-column: 1 / -1; text-align: center; padding: 60px;">
                    <?php if (!empty($_GET['search'])): ?>
                        <h3>No studios found</h3>
                        <p>No studios match "<?= htmlspecialchars($_GET['search']) ?>" in this area yet.</p>
                        <p><a href="/current-system/homepage" style="color: var(--accent);">← Browse all studios</a></p>
                    <?php else: ?>
                        <h3>No studios available</h3>
                        <p>No studios are currently listed on the marketplace.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($studios as $studio): ?>
                    <a href="/current-system/studio/profile/<?= $studio['id'] ?>" class="studio-card">
                        <?php 
                            $coverStyle = !empty($studio['cover_photo']) 
                                ? "background: url('{$studio['cover_photo']}') center/cover no-repeat;" 
                                : "";
                            $coverClass = empty($coverStyle) ? 'cover-' . (($studio['id'] % 5) + 1) : "";
                        ?>
                        <div class="studio-cover <?= $coverClass ?>" style="<?= $coverStyle ?>">
                            <div class="rating-badge">⭐ 4.9</div>
                            <?php if(!empty($studio['profile_picture'])): ?>
                                <img src="<?= $studio['profile_picture'] ?>" class="studio-avatar-mini" alt="Logo">
                            <?php else: ?>
                                <div class="studio-avatar-mini" style="display:flex;align-items:center;justify-content:center;font-size:20px;">📸</div>
                            <?php endif; ?>
                        </div>
                        <div class="studio-info" style="padding-top: 35px;">
                            <h3><?= htmlspecialchars($studio['name']) ?></h3>
                            
                            <div class="category-tags">
                                <?php 
                                    $cats = !empty($studio['categories']) ? explode(',', $studio['categories']) : ['Photography', 'Studio'];
                                    foreach(array_slice($cats, 0, 3) as $cat): 
                                ?>
                                    <span class="tag"><?= htmlspecialchars(trim($cat)) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="bio-snippet">
                                <?= !empty($studio['bio']) ? htmlspecialchars($studio['bio']) : "Premium photography space located in Davao City. Specialized in high-end captures and professional sessions." ?>
                            </div>
                            
                            <div class="studio-footer">
                                <div class="price">
                                    <?php if ($studio['starting_price']): ?>
                                    &#8369;<?= number_format($studio['starting_price'], 2) ?> <span>/ start</span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 14px;">Contact for pricing</span>
                                    <?php endif; ?>
                                </div>
                                <span style="color: var(--accent); font-size: 14px; font-weight: 500;">View Details &rarr;</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

            </div>

    </body>
</html>
