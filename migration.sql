-- Upgrades an existing copy of the data. Adds columns only.
ALTER TABLE users ADD COLUMN IF NOT EXISTS phone_verified TINYINT NOT NULL DEFAULT 0, ADD COLUMN IF NOT EXISTS verified_phone VARCHAR(30) NULL, ADD COLUMN IF NOT EXISTS google_id VARCHAR(64) NULL, ADD UNIQUE INDEX IF NOT EXISTS uq_google(google_id);
ALTER TABLE interviews ADD COLUMN IF NOT EXISTS meeting_url VARCHAR(255) NULL;
UPDATE interviews SET meeting_url=CONCAT('https://meet.jit.si/HireSwipe-',REPLACE(UUID(),'-','')) WHERE meeting_url IS NULL;
