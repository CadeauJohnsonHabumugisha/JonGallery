-- Add useful indexes for performance
CREATE INDEX idx_media_owner ON media(owner_id);
CREATE INDEX idx_media_mime ON media(mime_type);
CREATE INDEX idx_media_created ON media(created_at);
CREATE INDEX idx_media_visibility ON media(visibility);

CREATE INDEX idx_tags_name ON tags(name);
CREATE INDEX idx_favorites_user ON favorites(user_id);
CREATE INDEX idx_downloads_media ON downloads(media_id);
