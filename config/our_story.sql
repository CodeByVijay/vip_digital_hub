-- Incremental SQL for Our Story feature (safe to run on existing vip_digital_hub database)

CREATE TABLE IF NOT EXISTS site_story_sections (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    section_type VARCHAR(32) NOT NULL DEFAULT 'text',
    heading VARCHAR(255) NOT NULL DEFAULT '',
    body MEDIUMTEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    image_alt VARCHAR(255) NOT NULL DEFAULT '',
    image_align VARCHAR(16) NOT NULL DEFAULT 'right',
    video_type VARCHAR(16) NOT NULL DEFAULT '',
    video_value VARCHAR(500) NOT NULL DEFAULT '',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_story_active_order (is_active, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO site_pages (page_key, fields, is_active, sort_order) VALUES (
    'static-our-story',
    '{"button_1":"Home","link_1":"index.php","text_1":"Our Story","copy_1":"Our Story","heading_1":"Our Story","copy_2":"How VIP Digital Hub brings strategy, creative craft, and engineering together for growing businesses."}',
    1,
    35
);
