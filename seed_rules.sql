-- Seed default Do/Don't rules for rules_wisata.
-- Safe to re-run: only inserts when the table is empty.
INSERT INTO rules_wisata (judul_id, judul_eng, deskripsi_id, deskripsi_eng, tipe)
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
WHERE NOT EXISTS (SELECT 1 FROM rules_wisata LIMIT 1);
