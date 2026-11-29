-- =====================================================================
--  seeder.sql  —  schema fixes + seed data for the `navigasi` database
-- ---------------------------------------------------------------------
--  Safe to re-run (idempotent). Written for MariaDB 10.4 (XAMPP).
--
--  Run from the project root:
--      mysql -u root navigasi < seeder.sql
--
--  Supersedes the older migrate_mindar.sql (which added a wrong
--  `marker_file` column) and seed_rules.sql. The app code uses
--  `marker_image`, `objek_wisata_id`, `file_3d` and `target_index`.
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1) Reconcile `mindar_objek` with what the app code actually expects
--    (application/controllers/admin/Mindar.php + models/M_Mindar.php).
-- ---------------------------------------------------------------------

-- The admin CRUD never sets nama/subjudul/deskripsi, so they must not be
-- NOT NULL or inserts fail. Keep them as optional legacy columns.
ALTER TABLE `mindar_objek` MODIFY COLUMN `nama`      VARCHAR(255) NULL;
ALTER TABLE `mindar_objek` MODIFY COLUMN `subjudul`  VARCHAR(255) NULL;
ALTER TABLE `mindar_objek` MODIFY COLUMN `deskripsi` TEXT NULL;

-- Columns the code reads/writes.
ALTER TABLE `mindar_objek`
    ADD COLUMN IF NOT EXISTS `objek_wisata_id` INT NULL AFTER `id`;
ALTER TABLE `mindar_objek`
    ADD COLUMN IF NOT EXISTS `marker_image` VARCHAR(255) NULL AFTER `file_3d`;

-- One AR entry per target_index, and link rows to objek_wisata.
ALTER TABLE `mindar_objek`
    ADD UNIQUE INDEX IF NOT EXISTS `uniq_target_index` (`target_index`);
ALTER TABLE `mindar_objek`
    ADD CONSTRAINT `fk_mindar_objek_wisata`
    FOREIGN KEY IF NOT EXISTS (`objek_wisata_id`)
    REFERENCES `objek_wisata` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- ---------------------------------------------------------------------
-- 2) Seed `mindar_objek` — one AR marker per objek_wisata, mirroring the
--    model_3d / target_index already stored on objek_wisata.
--    marker_image is left NULL; upload marker images in the admin panel
--    and press "Rebuild targets.mind" to compile assets/marker/targets.mind.
-- ---------------------------------------------------------------------
INSERT INTO `mindar_objek` (`objek_wisata_id`, `nama`, `file_3d`, `marker_image`, `target_index`)
SELECT ow.`id`, ow.`nama_id`, ow.`model_3d`, NULL, ow.`target_index`
FROM `objek_wisata` ow
WHERE NOT EXISTS (
    SELECT 1 FROM `mindar_objek` mo WHERE mo.`objek_wisata_id` = ow.`id`
);

-- ---------------------------------------------------------------------
-- 2b) Normalize to the ACTUAL asset filenames AND align target_index with
--     the marker order compiled into assets/marker/targets.mind (marker
--     files are prefixed 00..06 = their slot). navigasi.sql carries legacy
--     model_3d names that don't exist on disk, and objek_wisata.target_index
--     does NOT match the compiled marker order — both fixed here. Keyed by
--     objek_wisata_id, idempotent. The "-id" step avoids transient
--     UNIQUE(target_index) collisions while re-slotting.
-- ---------------------------------------------------------------------
UPDATE `mindar_objek` SET `target_index` = -`id`;
UPDATE `mindar_objek` SET `target_index`=0, `file_3d`='altar_gereja-compressed.glb',              `marker_image`='00_Altar_gereja.jpg'      WHERE `objek_wisata_id`=17; -- Altar Geraja
UPDATE `mindar_objek` SET `target_index`=1, `file_3d`='patung_malaikat.glb',                      `marker_image`='01_Patung_Malaikat.jpg'   WHERE `objek_wisata_id`=14; -- Patung Malaikat
UPDATE `mindar_objek` SET `target_index`=2, `file_3d`='ukiran_perjanjian_texture-compressed.glb', `marker_image`='02_Ukiran_Perjanjian.jpg' WHERE `objek_wisata_id`=15; -- Ukiran Perjanjian
UPDATE `mindar_objek` SET `target_index`=3, `file_3d`='atap_bertumpak-compressed.glb',            `marker_image`='03_Atap_Betumpak.jpg'     WHERE `objek_wisata_id`=12; -- Atap Betumpak
UPDATE `mindar_objek` SET `target_index`=4, `file_3d`='BaleKerawitan.glb',                        `marker_image`='04_Bale_Karawitan.jpg'    WHERE `objek_wisata_id`=16; -- Bale Kerawitan
UPDATE `mindar_objek` SET `target_index`=5, `file_3d`='patung_malaikat.glb',                      `marker_image`='05_Kori_Agung.jpg'        WHERE `objek_wisata_id`=13; -- Kori Agung (placeholder: belum ada model khusus)
UPDATE `mindar_objek` SET `target_index`=6, `file_3d`='kulkul-compressed.glb',                    `marker_image`='06_Kulkul.jpg'            WHERE `objek_wisata_id`=11; -- Kulkul

-- ---------------------------------------------------------------------
-- 3) Seed `rules_wisata` — default Do / Don't list (only when empty).
-- ---------------------------------------------------------------------
INSERT INTO `rules_wisata` (`judul_id`, `judul_eng`, `deskripsi_id`, `deskripsi_eng`, `tipe`)
SELECT * FROM (
    SELECT 'Menjaga Kebersihan Gereja' AS judul_id, 'Keep the Church Clean' AS judul_eng,
           'Selalu menjaga kebersihan area gereja dan sekitarnya demi kenyamanan bersama.' AS deskripsi_id,
           'Always help keep the church and its surroundings clean for everyone\'s comfort.' AS deskripsi_eng,
           'do' AS tipe
    UNION ALL SELECT 'Mengenakan Pakaian Sopan', 'Wear Modest Clothing',
                     'Gunakan pakaian yang sopan dan rapi saat memasuki area gereja.',
                     'Please wear modest and respectful clothing when entering the church area.',
                     'do'
    UNION ALL SELECT 'Menjaga Perilaku', 'Maintain Respectful Behavior',
                     'Hormati tempat ibadah dengan menjaga sikap dan perilaku yang baik.',
                     'Respect this place of worship by behaving politely at all times.',
                     'do'
    UNION ALL SELECT 'Membuang Sampah Sembarangan', 'Do Not Litter',
                     'Dilarang membuang sampah sembarangan. Gunakan tempat sampah yang tersedia.',
                     'Do not litter. Please use the trash bins provided in the area.',
                     'dont'
    UNION ALL SELECT 'Merokok di Area Gereja', 'Do Not Smoke in the Church Area',
                     'Dilarang merokok di seluruh area gereja demi kenyamanan dan kesucian tempat.',
                     'Smoking is not allowed anywhere in the church area, for comfort and sanctity.',
                     'dont'
    UNION ALL SELECT 'Membuat Keributan', 'Do Not Make Noise',
                     'Hindari membuat keributan agar tidak mengganggu jemaat dan pengunjung lain.',
                     'Please avoid making noise so as not to disturb worshippers and other visitors.',
                     'dont'
) AS seed_data
WHERE NOT EXISTS (SELECT 1 FROM `rules_wisata` LIMIT 1);

-- ---------------------------------------------------------------------
-- 4) Seed `users` — admin account.
--    Auth controller checks this table with password_verify().
--    No real password is stored here (this repo is public). The row is
--    created LOCKED ('!' is not a valid hash, so no password matches).
--    Set the real password from a terminal after seeding:
--        C:\xampp\php\php.exe scripts\set_password.php admin
-- ---------------------------------------------------------------------
INSERT INTO `users` (`username`, `password`)
SELECT 'admin', '!locked-run-scripts/set_password.php'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'admin');
