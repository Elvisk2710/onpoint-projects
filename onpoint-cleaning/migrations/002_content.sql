-- Run once in phpMyAdmin on a database created before editable content existed.
-- (The site also creates these tables itself the first time it is opened, so this is optional.)

-- Editable website content (services, testimonials, FAQs, stats...) and standalone pages (About, Privacy...).
-- Each site seeds its starting content automatically the first time it is opened (see site_content_seed() in includes/profile.php).
CREATE TABLE IF NOT EXISTS content_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kind       VARCHAR(32)  NOT NULL,
  icon       VARCHAR(40)  NULL,
  title      VARCHAR(255) NOT NULL DEFAULT '',
  subtitle   VARCHAR(255) NULL,
  meta       VARCHAR(255) NULL,
  body       TEXT NULL,
  tags       TEXT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_content_kind (kind, is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pages (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug             VARCHAR(190) NOT NULL UNIQUE,
  title            VARCHAR(255) NOT NULL,
  body_html        MEDIUMTEXT NULL,
  meta_description VARCHAR(320) NULL,
  is_published     TINYINT(1) NOT NULL DEFAULT 1,
  show_in_footer   TINYINT(1) NOT NULL DEFAULT 1,
  sort_order       INT NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
