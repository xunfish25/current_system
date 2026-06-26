<?php

namespace App\Models;

use PDO;

class GalleryModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function ensureTables()
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `studio_gallery` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `entity_id` INT NOT NULL,
                `image_url` VARCHAR(512) NOT NULL,
                `package_id` INT NULL,
                `source` ENUM('manual', 'package_sync') NOT NULL DEFAULT 'manual',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`entity_id`) REFERENCES `entities`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`package_id`) REFERENCES `studio_packages`(`id`) ON DELETE SET NULL
            )
        ");

        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM entities LIKE 'studio_logo_url'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE entities ADD COLUMN studio_logo_url VARCHAR(512) NULL AFTER profile_picture");
            }
        } catch (\Exception $e) {
            // entities table may differ in older installs
        }
    }

    public function migrateFromLegacyJson(int $entityId): void
    {
        $stmt = $this->db->prepare("SELECT portfolio_gallery FROM entities WHERE id = ? LIMIT 1");
        $stmt->execute([$entityId]);
        $raw = $stmt->fetchColumn();
        if (!$raw) {
            return;
        }

        $urls = json_decode($raw, true);
        if (!is_array($urls) || empty($urls)) {
            return;
        }

        $check = $this->db->prepare("SELECT COUNT(*) FROM studio_gallery WHERE entity_id = ?");
        $check->execute([$entityId]);
        if ((int) $check->fetchColumn() > 0) {
            return;
        }

        $insert = $this->db->prepare("
            INSERT INTO studio_gallery (entity_id, image_url, package_id, source)
            VALUES (?, ?, NULL, 'manual')
        ");
        foreach ($urls as $url) {
            if (is_string($url) && $url !== '') {
                $insert->execute([$entityId, $url]);
            }
        }
    }

    public function getByEntity(int $entityId): array
    {
        $this->ensureTables();
        $stmt = $this->db->prepare("
            SELECT sg.id, sg.entity_id, sg.image_url, sg.package_id, sg.source, sg.created_at,
                   sp.name AS package_name
            FROM studio_gallery sg
            LEFT JOIN studio_packages sp ON sg.package_id = sp.id
            WHERE sg.entity_id = ?
            ORDER BY sg.created_at DESC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addManualImages(int $entityId, array $imageUrls): array
    {
        $this->ensureTables();
        $inserted = [];
        $stmt = $this->db->prepare("
            INSERT INTO studio_gallery (entity_id, image_url, package_id, source)
            VALUES (?, ?, NULL, 'manual')
        ");

        foreach ($imageUrls as $url) {
            if (!$url || $this->imageExistsUnlinked($entityId, $url)) {
                continue;
            }
            $stmt->execute([$entityId, $url]);
            $inserted[] = (int) $this->db->lastInsertId();
        }

        if (!empty($inserted)) {
            $this->syncPortfolioGalleryJson($entityId);
        }

        return $inserted;
    }

    public function syncPackageImages(int $entityId, int $packageId, array $imageUrls): void
    {
        $this->ensureTables();

        $checkLinked = $this->db->prepare("
            SELECT id FROM studio_gallery
            WHERE entity_id = ? AND image_url = ? AND package_id = ?
            LIMIT 1
        ");
        $findUnlinked = $this->db->prepare("
            SELECT id FROM studio_gallery
            WHERE entity_id = ? AND image_url = ? AND package_id IS NULL
            LIMIT 1
        ");
        $linkExisting = $this->db->prepare("
            UPDATE studio_gallery
            SET package_id = ?, source = 'package_sync'
            WHERE id = ?
        ");
        $insert = $this->db->prepare("
            INSERT INTO studio_gallery (entity_id, image_url, package_id, source)
            VALUES (?, ?, ?, 'package_sync')
        ");

        foreach ($imageUrls as $url) {
            if (!$url) {
                continue;
            }

            $checkLinked->execute([$entityId, $url, $packageId]);
            if ($checkLinked->fetchColumn()) {
                continue;
            }

            $findUnlinked->execute([$entityId, $url]);
            $unlinkedId = $findUnlinked->fetchColumn();
            if ($unlinkedId) {
                $linkExisting->execute([$packageId, $unlinkedId]);
                continue;
            }

            $insert->execute([$entityId, $url, $packageId]);
        }

        $this->syncPortfolioGalleryJson($entityId);
    }

    /**
     * Sync every showcase image from all service packages into the gallery table.
     */
    public function backfillAllPackageImages(int $entityId): void
    {
        $this->ensureTables();
        $stmt = $this->db->prepare("SELECT id, sample_images FROM studio_packages WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $pkg) {
            $images = json_decode($pkg['sample_images'] ?? '[]', true) ?: [];
            if (!empty($images)) {
                $this->syncPackageImages($entityId, (int) $pkg['id'], $images);
            }
        }
    }

    private function imageExistsUnlinked(int $entityId, string $url): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM studio_gallery
            WHERE entity_id = ? AND image_url = ? AND package_id IS NULL
            LIMIT 1
        ");
        $stmt->execute([$entityId, $url]);
        return (bool) $stmt->fetchColumn();
    }

    public function syncPortfolioGalleryJson(int $entityId): void
    {
        $stmt = $this->db->prepare("SELECT image_url FROM studio_gallery WHERE entity_id = ? ORDER BY created_at ASC");
        $stmt->execute([$entityId]);
        $urls = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $update = $this->db->prepare("UPDATE entities SET portfolio_gallery = ? WHERE id = ?");
        $update->execute([json_encode(array_values($urls)), $entityId]);
    }

    public function deleteImage(int $galleryId, int $entityId): bool
    {
        $this->ensureTables();
        $stmt = $this->db->prepare("SELECT image_url FROM studio_gallery WHERE id = ? AND entity_id = ? LIMIT 1");
        $stmt->execute([$galleryId, $entityId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;
        }

        $this->unlinkPhysicalFile($row['image_url']);

        $del = $this->db->prepare("DELETE FROM studio_gallery WHERE id = ? AND entity_id = ?");
        $del->execute([$galleryId, $entityId]);

        $this->syncPortfolioGalleryJson($entityId);
        return true;
    }

    public function unlinkPhysicalFile(?string $webPath): void
    {
        if (!$webPath) {
            return;
        }
        $path = parse_url($webPath, PHP_URL_PATH) ?: $webPath;
        $fullPath = __DIR__ . '/../../public' . str_replace('/current-system/public', '', $path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
