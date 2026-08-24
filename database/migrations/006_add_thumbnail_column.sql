-- add thumbnail column to media
ALTER TABLE media
ADD COLUMN thumbnail_path VARCHAR(255) DEFAULT NULL;
