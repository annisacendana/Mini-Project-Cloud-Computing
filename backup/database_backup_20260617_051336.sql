-- Backup Database Cloud Storage
-- Tanggal: 2026-06-17 05:13:36


-- Data tabel: users
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES ('1', 'admin', '0192023a7bbd73250516f069df18b500', 'admin');
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES ('2', 'user1', '6ad14ba9986e3615423dfca256d04e3f', 'user');
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES ('3', 'viewer1', '49e5e739ea41d635246cd9cd21af17c4', 'viewer');
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES ('4', 'guest1', 'fcf41657f02f88137a1bcf068a32c0a3', 'viewer');

-- Data tabel: files
INSERT INTO `files` (`id`, `user_id`, `original_name`, `stored_name`, `file_path`, `file_size`, `uploaded_at`) VALUES ('1', '1', 'WhatsApp Image 2026-05-31 at 21.33.49.jpeg', '20260617050419_6a320eb35249f.jpeg', 'uploads/20260617050419_6a320eb35249f.jpeg', '134173', '2026-06-17 11:04:19');
INSERT INTO `files` (`id`, `user_id`, `original_name`, `stored_name`, `file_path`, `file_size`, `uploaded_at`) VALUES ('2', '1', 'index.pdf', '20260617050455_6a320ed7d3cc2.pdf', 'uploads/20260617050455_6a320ed7d3cc2.pdf', '129526', '2026-06-17 11:04:55');
INSERT INTO `files` (`id`, `user_id`, `original_name`, `stored_name`, `file_path`, `file_size`, `uploaded_at`) VALUES ('3', '1', 'index.pdf', '20260617050549_6a320f0deea67.pdf', 'uploads/20260617050549_6a320f0deea67.pdf', '129526', '2026-06-17 11:05:49');

-- Data tabel: activity_logs
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('1', '1', 'admin', 'admin', 'LOGIN', '-', 'BERHASIL', '2026-06-17 10:25:27');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('2', '1', 'admin', 'admin', 'UPLOAD', 'WhatsApp Image 2026-05-31 at 21.33.49.jpeg', 'BERHASIL', '2026-06-17 11:04:19');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('3', '1', 'admin', 'admin', 'UPLOAD', 'index.pdf', 'BERHASIL', '2026-06-17 11:04:55');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('4', '1', 'admin', 'admin', 'UPLOAD', 'index.pdf', 'BERHASIL', '2026-06-17 11:05:49');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('5', '1', 'admin', 'admin', 'UPLOAD', 'index.pdf', 'BERHASIL', '2026-06-17 11:09:35');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `file_name`, `status`, `created_at`) VALUES ('6', '1', 'admin', 'admin', 'DELETE', 'index.pdf', 'BERHASIL', '2026-06-17 11:10:55');
