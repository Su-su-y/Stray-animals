-- 更新宠物图片路径，匹配服务器上实际存在的文件
-- 服务器文件名列表（按顺序）：
-- pet_20260401185641_69ccf9e9269e2.jpg
-- pet_20260401190748_69ccfc841977d.jpg
-- pet_20260401190812_69ccfc9c7c9b4.jpg
-- pet_20260401190853_69ccfcc5cd3e1.jpg
-- pet_20260401191032_69ccfd2811d27.jpg
-- pet_20260401191042_69ccfd3298059.jpg
-- pet_20260401191138_69ccfd6a70017.webp
-- pet_20260401191227_69ccfd9bf2dd1.webp
-- pet_20260401191257_69ccfdb93a2de.jpg
-- pet_20260401191328_69ccfdd8d5805.webp

UPDATE pets SET img_url = 'uploads/pets/pet_20260401185641_69ccf9e9269e2.jpg' WHERE id = 1;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401190748_69ccfc841977d.jpg' WHERE id = 2;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401190812_69ccfc9c7c9b4.jpg' WHERE id = 3;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401190853_69ccfcc5cd3e1.jpg' WHERE id = 4;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191032_69ccfd2811d27.jpg' WHERE id = 5;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191042_69ccfd3298059.jpg' WHERE id = 6;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191138_69ccfd6a70017.webp' WHERE id = 7;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191227_69ccfd9bf2dd1.webp' WHERE id = 8;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191257_69ccfdb93a2de.jpg' WHERE id = 9;
UPDATE pets SET img_url = 'uploads/pets/pet_20260401191328_69ccfdd8d5805.webp' WHERE id = 10;

-- 如果还有更多记录，请告诉我服务器上的文件名，我可以继续添加
