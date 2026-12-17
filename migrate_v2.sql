-- Run once on an existing trib_db database to apply the security fixes.
-- 1. Make room for hashed passwords (existing plain-text passwords are upgraded automatically at next login)
ALTER TABLE `users` MODIFY `password` varchar(255) NOT NULL;

-- 2. Remove duplicate follow rows and prevent new ones
CREATE TEMPORARY TABLE friends_dedup AS SELECT DISTINCT userid, friendid FROM friends WHERE userid <> friendid;
DELETE FROM friends;
INSERT INTO friends (userid, friendid) SELECT userid, friendid FROM friends_dedup;
DROP TEMPORARY TABLE friends_dedup;
ALTER TABLE `friends` ADD UNIQUE KEY `unique_follow` (`userid`,`friendid`);
