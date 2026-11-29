-- =====================================================================
-- Make mindar_objek a modular AR registry linked to objek_wisata.
-- Safe to re-run.
-- =====================================================================

-- 1) Add FK column to objek_wisata
ALTER TABLE mindar_objek
    ADD COLUMN IF NOT EXISTS objek_wisata_id INT NULL AFTER id;

-- 2) Add the .mind marker file column
ALTER TABLE mindar_objek
    ADD COLUMN IF NOT EXISTS marker_file VARCHAR(255) NULL AFTER file_3d;

-- 3) Drop legacy unique key if it exists (avoids duplicate-key errors when re-running)
SET @drop_uniq := (
    SELECT IF(EXISTS (SELECT 1 FROM information_schema.STATISTICS
                      WHERE TABLE_SCHEMA = DATABASE()
                        AND TABLE_NAME = 'mindar_objek'
                        AND INDEX_NAME = 'uniq_target_index'),
              'ALTER TABLE mindar_objek DROP INDEX uniq_target_index',
              'SELECT 1')
);
PREPARE stmt FROM @drop_uniq; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 4) Drop legacy FK if it exists
SET @drop_fk := (
    SELECT IF(EXISTS (SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
                      WHERE TABLE_SCHEMA = DATABASE()
                        AND TABLE_NAME = 'mindar_objek'
                        AND CONSTRAINT_NAME = 'fk_mindar_objek_wisata'),
              'ALTER TABLE mindar_objek DROP FOREIGN KEY fk_mindar_objek_wisata',
              'SELECT 1')
);
PREPARE stmt FROM @drop_fk; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 5) Re-add the unique key + FK so they're consistent
ALTER TABLE mindar_objek
    ADD UNIQUE KEY uniq_target_index (target_index);

ALTER TABLE mindar_objek
    ADD CONSTRAINT fk_mindar_objek_wisata
    FOREIGN KEY (objek_wisata_id) REFERENCES objek_wisata(id)
    ON DELETE CASCADE ON UPDATE CASCADE;

    
-- 6) Migration complete - tables are now properly structured.
-- No automatic seeding needed; use admin interface to add mindar objects.
