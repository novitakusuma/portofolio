/*
 Navicat Premium Data Transfer

 Source Server         : localhost
 Source Server Type    : MariaDB
 Source Server Version : 100138
 Source Host           : localhost:3306
 Source Schema         : inventory

 Target Server Type    : MariaDB
 Target Server Version : 100138
 File Encoding         : 65001

 Date: 18/07/2020 14:43:57
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for list_pengambilans
-- ----------------------------
DROP TABLE IF EXISTS `list_pengambilans`;
CREATE TABLE `list_pengambilans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `join_id` int(10) UNSIGNED NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty_pengambilan` int(11) NOT NULL,
  `nama_item` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `sat_item` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `list_pengambilans_join_id_foreign`(`join_id`) USING BTREE,
  CONSTRAINT `list_pengambilans_join_id_foreign` FOREIGN KEY (`join_id`) REFERENCES `tb_pengambilans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Table structure for list_permintaans
-- ----------------------------
DROP TABLE IF EXISTS `list_permintaans`;
CREATE TABLE `list_permintaans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_join` int(10) UNSIGNED NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty_permintaan` int(11) NOT NULL,
  `qty_terima` int(11) NULL DEFAULT NULL,
  `nama_item` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `sat_item` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `acc` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `list_permintaans_id_join_foreign`(`id_join`) USING BTREE,
  CONSTRAINT `list_permintaans_id_join_foreign` FOREIGN KEY (`id_join`) REFERENCES `tb_permintaans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of list_permintaans
-- ----------------------------
INSERT INTO `list_permintaans` VALUES (1, 2, 680, 20, 0, 'SUSU', 'PCS', 1);
INSERT INTO `list_permintaans` VALUES (2, 2, 659, 50, 0, 'MASKER KAIN', 'PCS', 1);

-- ----------------------------
-- Table structure for log_barangs
-- ----------------------------
DROP TABLE IF EXISTS `log_barangs`;
CREATE TABLE `log_barangs`  (
  `id_barang` int(10) UNSIGNED NOT NULL,
  `no_ref` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `qty` int(11) NOT NULL,
  `log` enum('IN','OUT') CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  INDEX `log_barangs_id_barang_foreign`(`id_barang`) USING BTREE,
  CONSTRAINT `log_barangs_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `tb_stoks` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Table structure for log_histories
-- ----------------------------
DROP TABLE IF EXISTS `log_histories`;
CREATE TABLE `log_histories`  (
  `created_by` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `action` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of log_histories
-- ----------------------------
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'insert into `tb_permintaans` (`no_permintaan`, `tgl_permintaan`, `dibuat_oleh`, `diminta_oleh`, `departemen`, `lok_area`, `updated_at`, `created_at`) values (?, ?, ?, ?, ?, ?, ?, ?)001/PER-P/VII/2020, 2020-07-17 11:10:48, IVON, WAWAN, FINANCE, P, 2020-07-17 11:10:48, 2020-07-17 11:10:48', '2020-07-17 11:10:48', '2020-07-17 11:10:48');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'insert into `tb_permintaans` (`no_permintaan`, `tgl_permintaan`, `dibuat_oleh`, `diminta_oleh`, `departemen`, `lok_area`, `updated_at`, `created_at`) values (?, ?, ?, ?, ?, ?, ?, ?)002/PER-P/VII/2020, 2020-07-17 11:11:18, IVON, WAWAN, FINANCE, P, 2020-07-17 11:11:18, 2020-07-17 11:11:18', '2020-07-17 11:11:18', '2020-07-17 11:11:18');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'insert into `list_permintaans` (`id_join`, `id_barang`, `qty_permintaan`, `qty_terima`, `nama_item`, `sat_item`, `acc`) values (?, ?, ?, ?, ?, ?, ?)2, 680, 20, 0, SUSU, PCS, 1', '2020-07-17 11:11:18', '2020-07-17 11:11:18');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'insert into `list_permintaans` (`id_join`, `id_barang`, `qty_permintaan`, `qty_terima`, `nama_item`, `sat_item`, `acc`) values (?, ?, ?, ?, ?, ?, ?)2, 659, 50, 0, MASKER KAIN, PCS, 1', '2020-07-17 11:11:18', '2020-07-17 11:11:18');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'insert into `list_permintaans` (`id_join`, `id_barang`, `qty_permintaan`, `qty_terima`, `nama_item`, `sat_item`, `acc`) values (?, ?, ?, ?, ?, ?, ?)2, 685, 10, 0, KAIN PEL, PCS, 1', '2020-07-17 11:11:18', '2020-07-17 11:11:18');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'delete from `list_permintaans` where `id` = ?3', '2020-07-17 16:31:52', '2020-07-17 16:31:52');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'Logout', '2020-07-17 18:38:14', '2020-07-17 18:38:14');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'Login', '2020-07-17 18:39:46', '2020-07-17 18:39:46');
INSERT INTO `log_histories` VALUES ('adm_pabrik', 'Logout', '2020-07-17 19:28:07', '2020-07-17 19:28:07');

-- ----------------------------
-- Table structure for lokasis
-- ----------------------------
DROP TABLE IF EXISTS `lokasis`;
CREATE TABLE `lokasis`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kd_lokasi` varchar(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nm_lokasi` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of lokasis
-- ----------------------------
INSERT INTO `lokasis` VALUES (1, 'P', 'PABRIK');
INSERT INTO `lokasis` VALUES (2, 'G', 'GUDANG');
INSERT INTO `lokasis` VALUES (3, 'K', 'KANTIN');
INSERT INTO `lokasis` VALUES (4, 'C', 'CAFE');

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 61 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (49, '2014_10_12_000000_create_users_table', 1);
INSERT INTO `migrations` VALUES (50, '2014_10_12_100000_create_password_resets_table', 1);
INSERT INTO `migrations` VALUES (51, '2020_07_09_063030_create_lokasis_table', 1);
INSERT INTO `migrations` VALUES (52, '2020_07_09_063131_create_tb_stoks_table', 1);
INSERT INTO `migrations` VALUES (53, '2020_07_09_063213_create_log_histories_table', 1);
INSERT INTO `migrations` VALUES (54, '2020_07_09_063226_create_log_barangs_table', 1);
INSERT INTO `migrations` VALUES (55, '2020_07_09_063252_create_tb_permintaans_table', 1);
INSERT INTO `migrations` VALUES (56, '2020_07_09_063313_create_list_permintaans_table', 1);
INSERT INTO `migrations` VALUES (57, '2020_07_09_063402_create_tb_pengambilans_table', 1);
INSERT INTO `migrations` VALUES (58, '2020_07_09_063425_create_list_pengambilans_table', 1);
INSERT INTO `migrations` VALUES (59, '2020_07_09_064157_create_satuans_table', 1);
INSERT INTO `migrations` VALUES (60, '2020_07_15_100001_create_status_permintaans_table', 1);

-- ----------------------------
-- Table structure for password_resets
-- ----------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets`  (
  `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  INDEX `password_resets_email_index`(`email`) USING BTREE,
  INDEX `password_resets_token_index`(`token`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Table structure for satuans
-- ----------------------------
DROP TABLE IF EXISTS `satuans`;
CREATE TABLE `satuans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `simbol_satuan` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nama_satuan` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 28 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of satuans
-- ----------------------------
INSERT INTO `satuans` VALUES (1, '', 'BOX');
INSERT INTO `satuans` VALUES (2, '', 'PCS');
INSERT INTO `satuans` VALUES (3, '', 'ROLL');
INSERT INTO `satuans` VALUES (4, '', 'METER');
INSERT INTO `satuans` VALUES (5, '', 'TANK');
INSERT INTO `satuans` VALUES (6, '', 'KALENG');
INSERT INTO `satuans` VALUES (7, '', 'KG');
INSERT INTO `satuans` VALUES (8, '', 'JRIGEN');
INSERT INTO `satuans` VALUES (9, '', 'BOTOL');
INSERT INTO `satuans` VALUES (10, '', 'TUBE');
INSERT INTO `satuans` VALUES (11, '', 'DERIGEN');
INSERT INTO `satuans` VALUES (12, '', 'LITER');
INSERT INTO `satuans` VALUES (13, '', 'ML');
INSERT INTO `satuans` VALUES (14, '', 'SET');
INSERT INTO `satuans` VALUES (15, '', 'UNIT');
INSERT INTO `satuans` VALUES (16, '', 'BAIL');
INSERT INTO `satuans` VALUES (17, '', 'WIRE');
INSERT INTO `satuans` VALUES (18, '', 'SAK');
INSERT INTO `satuans` VALUES (19, '', 'BLADE');
INSERT INTO `satuans` VALUES (20, '', 'ZAK');
INSERT INTO `satuans` VALUES (21, '', 'PASANG');
INSERT INTO `satuans` VALUES (22, '', 'PSG');
INSERT INTO `satuans` VALUES (23, '', 'LEMBAR');
INSERT INTO `satuans` VALUES (24, '', 'PAIL');
INSERT INTO `satuans` VALUES (25, '', 'DRUM');
INSERT INTO `satuans` VALUES (26, '', 'DRIGEN');
INSERT INTO `satuans` VALUES (27, '', 'PACK');

-- ----------------------------
-- Table structure for status_permintaans
-- ----------------------------
DROP TABLE IF EXISTS `status_permintaans`;
CREATE TABLE `status_permintaans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `status` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `ket` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of status_permintaans
-- ----------------------------
INSERT INTO `status_permintaans` VALUES (1, 'DIBUAT', NULL);
INSERT INTO `status_permintaans` VALUES (2, 'CETAK', NULL);
INSERT INTO `status_permintaans` VALUES (3, 'PENDING', NULL);
INSERT INTO `status_permintaans` VALUES (4, 'BATAL', NULL);

-- ----------------------------
-- Table structure for tb_pengambilans
-- ----------------------------
DROP TABLE IF EXISTS `tb_pengambilans`;
CREATE TABLE `tb_pengambilans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_pengambilan` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `tgl_pengambilan` date NOT NULL,
  `dibuat_oleh` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `diminta_oleh` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `departemen` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `lok_area` varchar(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Table structure for tb_permintaans
-- ----------------------------
DROP TABLE IF EXISTS `tb_permintaans`;
CREATE TABLE `tb_permintaans`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_permintaan` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `dibuat_oleh` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `diminta_oleh` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `departemen` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `lok_area` varchar(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tb_permintaans
-- ----------------------------
INSERT INTO `tb_permintaans` VALUES (1, '001/PER-P/VII/2020', '2020-07-17', 'IVON', 'WAWAN', 'FINANCE', 'P', 1, '2020-07-17 11:10:48', '2020-07-17 11:10:48');
INSERT INTO `tb_permintaans` VALUES (2, '002/PER-P/VII/2020', '2020-07-17', 'IVON', 'WAWAN', 'FINANCE', 'P', 1, '2020-07-17 11:11:18', '2020-07-17 11:11:18');

-- ----------------------------
-- Table structure for tb_stoks
-- ----------------------------
DROP TABLE IF EXISTS `tb_stoks`;
CREATE TABLE `tb_stoks`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `kd_barang` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `jenis_barang` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `qty_barang` int(11) NULL DEFAULT NULL,
  `satuan` int(11) NULL DEFAULT NULL,
  `del_stat` tinyint(1) NOT NULL DEFAULT 0,
  `kd_area` enum('P','G','K','C') CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1044 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tb_stoks
-- ----------------------------
INSERT INTO `tb_stoks` VALUES (1, 'FRANKFURT 1 PORATEX GR 16 BD', '495', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 14:25:10');
INSERT INTO `tb_stoks` VALUES (2, 'FRANKFURT 1 PORATEX GR 16 KD', '772', 'IMPORT', 85, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:36:04');
INSERT INTO `tb_stoks` VALUES (3, 'FRANKFURT 1 PORATEX GR 16H', '977', 'IMPORT', 72, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (4, 'FRANKFURT 1PORATEX GR 24 KD(TX)', '439', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (5, 'FRANKFURT 1PORATEX GR 24R (TX)', '791', 'IMPORT', 101, 1, 0, 'P', '2020-02-07 16:51:32', '2020-05-11 09:57:44');
INSERT INTO `tb_stoks` VALUES (6, 'FRANKFURT EVOLUTION RV GR 24 TT', '451', 'IMPORT', 27, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-25 10:14:25');
INSERT INTO `tb_stoks` VALUES (7, 'FRANKFURT EVOLUTION RV GR 36 TT', '452', 'IMPORT', 51, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-20 14:57:10');
INSERT INTO `tb_stoks` VALUES (8, 'FRANKFURT EVOLUTION RV GR 46 TT', '453', 'IMPORT', 78, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:51:18');
INSERT INTO `tb_stoks` VALUES (9, 'FRANKFURT EVOLUTION RV GR 60 TT', '536', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-17 11:24:40');
INSERT INTO `tb_stoks` VALUES (10, 'FRANKFURT EVOLUTION P GR 60 (DIAMOND) (TX)', '135', 'IMPORT', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (11, 'FRANKFURT 1 PORATEX GR 60 KN', '497', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (12, 'FRANKFURT 1 PORATEX GR 60R', '792', 'IMPORT', 147, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:36:13');
INSERT INTO `tb_stoks` VALUES (13, 'FRANKFURT 1PORATEX GRANA 80 KD (TX)', '759', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (14, 'FRANKFURT 1PORATEX GRANA 80 KN (TX)', '122', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (15, 'FRANKFURT 1PORATEX GRANA 80R (TX)', '793', 'IMPORT', 159, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 16:10:22');
INSERT INTO `tb_stoks` VALUES (16, 'FRANKFURT 1 PORATEX GR 120 KN', '499', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (17, 'FRANKFURT 1 PORATEX GR 120 KD', '807', 'IMPORT', 40, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (18, 'FRANKFURT 1 PORATEX GR 120R', '794', 'IMPORT', 143, 1, 0, 'P', '2020-02-07 16:51:32', '2020-03-31 11:19:46');
INSERT INTO `tb_stoks` VALUES (19, 'FRANKFURT 1 PORATEX GR 60 KT (TX)', '442', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (20, 'FRANKFURT 1 PORATEX GR 80 KT (TX)', '443', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (21, 'FRANKFURT 1 PORATEX GR 120 KT (TX)', '444', 'IMPORT', 47, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:09:57');
INSERT INTO `tb_stoks` VALUES (22, 'FRANKFURT 1 PORATEX GR 180 R (TX)', '445', 'IMPORT', 90, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (23, 'FRANKFURT 1 PORATEX GR 220 KT (TX)', '446', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (24, 'FRANKFURT 1 PORATEX GR 220R (TX)', '795', 'IMPORT', 61, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:10:09');
INSERT INTO `tb_stoks` VALUES (25, 'FRANKFURT 1 PORATEX GR 280 R (TX)', '447', 'IMPORT', 76, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:10:23');
INSERT INTO `tb_stoks` VALUES (26, 'FRANKFURT 1 PORATEX GR 280 KN (TX)', '448', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-04-23 15:46:28');
INSERT INTO `tb_stoks` VALUES (27, 'FRANKFURT 1 SINT GR 3/4 R (TX)', '411', 'IMPORT', 34, 1, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 09:56:10');
INSERT INTO `tb_stoks` VALUES (28, 'FRANKFURT 1 SINT GRANA 400 RD (TX)', '435', 'IMPORT', 34, 1, 0, 'P', '2020-02-07 16:51:32', '2020-04-23 15:45:59');
INSERT INTO `tb_stoks` VALUES (29, 'FRANKFURT 1 SINT GRANA 600 RD (TX)', '436', 'IMPORT', 31, 1, 0, 'P', '2020-02-07 16:51:32', '2020-05-13 16:01:26');
INSERT INTO `tb_stoks` VALUES (30, 'FRANKFURT 1 SINT GRANA 800 RD (TX)', '437', 'IMPORT', 61, 1, 0, 'P', '2020-02-07 16:51:32', '2020-05-02 10:28:09');
INSERT INTO `tb_stoks` VALUES (31, 'FRANKFURT 10 EXTRA COMPATTO VS (TX)', '115', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (32, 'FRANKFURT 310 EXTRA COMPATTO VST (TX)', '116', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (33, 'FRANKFURT 1 SINT PULITORER (TX)', '132', 'IMPORT', 36, 1, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 09:56:46');
INSERT INTO `tb_stoks` VALUES (34, 'TREB FRANKFURT TESSUTO NON TESSUTO ROSSO/VERDE-HONED (TX)', '781', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (35, 'FRANKFURT IRON BRUSH', '535', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (36, 'FRANKFURT 5 EXTRA ITALY  TYPE D(BRUSH)', '400', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (37, 'NEW 5 EXTRA LUX (SPONGY) (BRUSH)', '401', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (38, 'FRANKFURT FILO GR 24 (TX)', '138', 'IMPORT', 352, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 16:09:17');
INSERT INTO `tb_stoks` VALUES (39, 'FRANKFURT FILO GR 36 (TX)', '139', 'IMPORT', 288, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (40, 'FRANKFURT FILO GR 46 (TX)', '140', 'IMPORT', 216, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (41, 'FRANKFURT FILO GR 60 (TX)', '141', 'IMPORT', 216, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (42, 'FRANKFURT FILO GR 180 (TX)', '142', 'IMPORT', 216, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (43, 'FRANKFURT FILO GR 320 (TX)', '143', 'IMPORT', 128, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-02 10:21:15');
INSERT INTO `tb_stoks` VALUES (44, 'FRANKFURT METALFUSION GR 46 (TX)', '796', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (45, 'FRANKFURT METALFUSION GR 60 (TX)', '797', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (46, 'FRANKFURT METALFUSION GR 80 (TX)', '798', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (47, 'FRANKFURT METALFUSION GR 120 (TX)', '799', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (48, 'FRANKFURT METALFUSION GR 180 (TX)', '800', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (49, 'FRANKFURT FINEGRAIN FORM 1 220T (TX)', '801', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (50, 'FRANKFURT FINEGRAIN FORM 1 280T (TX)', '802', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (51, 'FRANKFURT FINEGRAIN FORM 1 320T (TX)', '803', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (52, 'FRANKFURT FINEGRAIN FORM 1 400T (TX)', '804', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (53, 'FRANKFURT FINEGRAIN FORM 1 600T (TX)', '805', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (54, 'FRANKFURT FINEGRAIN FORM 1 800T (TX)', '806', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (55, 'FRANKFURT ABRASIVE SECTOR VL VL GR 16 G VXT', '601', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (56, 'FRANKFURT ABRASIVE SECTOR VL GR 24 VXT', '602', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (57, 'FRANKFURT ABRASIVE SECTOR VL GR 46 VXT', '603', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (58, 'FRANKFURT ABRASIVE SECTOR VL GR 80 VXT', '604', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (59, 'FRANKFURT ABRASIVE SECTOR VL GR 120 VXT', '605', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (60, 'FRANKFURT ABRASIVE SECTOR VL GR 180 VXT', '606', 'IMPORT', 31, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:11:03');
INSERT INTO `tb_stoks` VALUES (61, 'FRANKFURT ABRASIVE SECTOR VL GR 180 T', '608', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (62, 'FRANKFURT ABRASIVE SECTOR VL GR 220 VXT', '607', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-04-30 09:56:32');
INSERT INTO `tb_stoks` VALUES (63, 'FRANKFURT ABRASIVE SECTOR VL GR 280 VXT', '665', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (64, 'FRANKFURT ABRASIVE SECTOR  V GR 60 RRT', '609', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (65, 'FRANKFURT ABRASIVE SECTOR V GR 80 RRT', '610', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (66, 'FRANKFURT ABRASIVE SECTOR GR 120 RRT', '611', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (67, 'FRANKFURT ABRASIVE SECTOR  V GR 60 RR', '666', 'IMPORT', 11, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:07:14');
INSERT INTO `tb_stoks` VALUES (68, 'FRANKFURT ABRASIVE SECTOR V GR 80 RR', '667', 'IMPORT', 60, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:09:39');
INSERT INTO `tb_stoks` VALUES (69, 'FRANKFURT ABRASIVE SECTOR GR 120 RR', '668', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-06-05 14:45:05');
INSERT INTO `tb_stoks` VALUES (70, 'FRANKFURT ABRASIVE SECTOR GR. 3/4 T', '669', 'IMPORT', 50, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (71, 'FRANKFURT ABRASIVE SECTOR  GR 400 T', '670', 'IMPORT', 45, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (72, 'FRANKFURT ABRASIVE SECTOR  GR 600 T', '671', 'IMPORT', 38, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (73, 'FRANKFURT ABRASIVE SECTOR  GR 800 T', '672', 'IMPORT', 45, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (74, 'FRANKFURT SECTOR PUL-IRIDE T', '673', 'IMPORT', 10, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (75, 'FRANKFURT POLISHER 5 EX RTTR', '616', 'IMPORT', 200, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 16:11:02');
INSERT INTO `tb_stoks` VALUES (76, 'GR LUX 2000 T (AB-IRIDE)', '75', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (77, 'GR LUX 3000  (AB-IRIDE)', '76', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (78, 'GR LUX 6000 XT (AB-IRIDE)', '77', 'IMPORT', 26, 1, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 09:56:28');
INSERT INTO `tb_stoks` VALUES (79, 'FRANKFURT TOOL CR1409 GR.24 (ab-iride)', '109', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (80, 'FRANKFURT TOOL CR1409 GR.36 (ab-iride)', '110', 'IMPORT', 40, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (81, 'FRANKFURT TOOL CR1409 GR.46 (ab-iride)', '674', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-16 09:34:38');
INSERT INTO `tb_stoks` VALUES (82, 'FRANKFURT TOOL CR1409 GR.60 (abra)', '600', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (83, 'FRANKFURT LEV-IRIDE B 180 LD (HONED) (AB-IRIDE)', '83', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:02:45');
INSERT INTO `tb_stoks` VALUES (84, 'FRANKFURT LEV-IRIDE B 220 BLACK LD (HONED) (AB-IRIDE)', '860', 'IMPORT', 72, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (85, 'GR-24 (AB-IRIDE) RD', '96', 'IMPORT', 594, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:24:49');
INSERT INTO `tb_stoks` VALUES (86, 'GR-36 (AB-IRIDE) RD', '97', 'IMPORT', 78, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:25:06');
INSERT INTO `tb_stoks` VALUES (87, 'GR-46 (AB-IRIDE) RD', '98', 'IMPORT', 278, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:25:16');
INSERT INTO `tb_stoks` VALUES (88, 'GR-60 (AB-IRIDE) RD', '99', 'IMPORT', 142, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (89, 'GR-80 (AB-IRIDE) RD', '100', 'IMPORT', 350, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (90, 'GR-120 (AB-IRIDE) RD', '101', 'IMPORT', 454, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (91, 'GR-180 (AB-IRIDE) RD', '102', 'IMPORT', 64, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (92, 'GR-240 (AB-IRIDE) RD', '103', 'IMPORT', 183, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (93, 'GR-320 (AB-IRIDE) RD', '104', 'IMPORT', 64, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-12 14:24:45');
INSERT INTO `tb_stoks` VALUES (94, 'GR-500 (AB-IRIDE) RD', '105', 'IMPORT', 32, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (95, 'GR-800 (AB-IRIDE) RD', '106', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (96, 'GR-1000 (AB-IRIDE) RD', '107', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (97, 'GR-1500 (AB-IRIDE) RD', '108', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (98, 'GR-24 (AB-IRIDE) RM', '86', 'IMPORT', 656, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (99, 'GR-36 (AB-IRIDE) RM', '87', 'IMPORT', 164, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (100, 'GR-46 (AB-IRIDE) RM', '88', 'IMPORT', 149, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (101, 'GR-60 (AB-IRIDE) (RM)', '89', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (102, 'GR-80 (AB-IRIDE) (RM)', '90', 'IMPORT', 48, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (103, 'GR-120 (AB-IRIDE) (RM)', '675', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (104, 'GR-180 (AB-IRIDE) (RM)', '92', 'IMPORT', 56, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (105, 'GR-240 (AB-IRIDE) (RM)', '93', 'IMPORT', 32, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-14 15:30:36');
INSERT INTO `tb_stoks` VALUES (106, 'GR-320 (AB-IRIDE) (RM)', '94', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (107, 'GR-500 (AB-IRIDE) (RM)', '95', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (108, 'SETT 14 FICKERT PUNTA ROTONDA GR 80 (TX)', '454', 'IMPORT', 73, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:15:29');
INSERT INTO `tb_stoks` VALUES (109, 'SETT 14 FICKERT PUNTA ROTONDA GR 120  (TX)', '340', 'IMPORT', 47, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:17:48');
INSERT INTO `tb_stoks` VALUES (110, 'SETT 14 FICKERT PUNTA ROTONDA GR 150  (TX)', '341', 'IMPORT', 32, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:17:59');
INSERT INTO `tb_stoks` VALUES (111, 'SETT 14 FICKERT PUNTA ROTONDA GR 220  (TX)', '342', 'IMPORT', 63, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:18:18');
INSERT INTO `tb_stoks` VALUES (112, 'SETT 14 FICKERT PUNTA ROTONDA GR 320 (TX)', '455', 'IMPORT', 16, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:16:07');
INSERT INTO `tb_stoks` VALUES (113, 'SETT 14 FICKERT PUNTA ROTONDA TOGLIRESINA F1 (TX) ', '343', 'IMPORT', 50, 1, 0, 'P', '2020-02-07 16:51:32', '2020-03-17 10:01:50');
INSERT INTO `tb_stoks` VALUES (114, 'SETT 14 FICKERT PUNTA ROTONDA PORALUX RT (TX)', '360', 'IMPORT', 43, 1, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 09:30:12');
INSERT INTO `tb_stoks` VALUES (115, 'SETTORI 14 F1-GO GR 120/3  (TX) @6', '352', 'IMPORT', 186, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:37:05');
INSERT INTO `tb_stoks` VALUES (116, 'SETTORI 14 F1-GO GR 180/3 (TX) @6', '353', 'IMPORT', 140, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:37:13');
INSERT INTO `tb_stoks` VALUES (117, 'SETTORI 14 F1-GO GR 220/3 (TX) @6', '354', 'IMPORT', 100, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:15:15');
INSERT INTO `tb_stoks` VALUES (118, 'SETTORI 14 F1-GO GR 320/5 (TX) @6', '355', 'IMPORT', 110, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (119, 'SETTORI 14 F1-GO GR 400/5 (TX) @6', '356', 'IMPORT', 88, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:18:44');
INSERT INTO `tb_stoks` VALUES (120, 'SETTORI 14 F1-GO PREMIUM GR 600/5 (TX)', '357', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (121, 'SETTORI 14 F1-GO PREMIUM GR 800/5 (TX)', '358', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (122, 'SETTORI 14 F1-GO PREMIUM GR 2000/5 (TX)', '859', 'IMPORT', 76, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 09:30:29');
INSERT INTO `tb_stoks` VALUES (123, 'SETTORI 14 F1-GO PREMIUM GR 600/9 (TX) ', '459', 'IMPORT', 58, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:37:34');
INSERT INTO `tb_stoks` VALUES (124, 'SETTORI 14 F1-GO PREMIUM GR 800/9 (TX) ', '456', 'IMPORT', 128, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-12 15:30:03');
INSERT INTO `tb_stoks` VALUES (125, 'SETTORI 14 F1-GO PREMIUM GR 1200/9 (TX)', '359', 'IMPORT', 136, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-12 15:30:12');
INSERT INTO `tb_stoks` VALUES (126, 'LUX GRANITE L140 KA5/Z F3  (IRIDE) F3', '386', 'IMPORT', 6, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (127, 'LUX GRANITE L140 KA3F3 GALAXY (IRIDE)', '387', 'IMPORT', 3, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (128, 'SETTORI 14 FICKERT ACCIAIO (TX)', '422', 'IMPORT', 199, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (129, 'SETTORI CM 14 FILIFLEX EXTRA GR 120  (TX) @6', '362', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (130, 'SETTORI CM 14 AIRFLEX HONED GR 120 (TX) @6', '363', 'IMPORT', 76, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 15:19:32');
INSERT INTO `tb_stoks` VALUES (131, 'SETTORI CM 14 AIRFLEX HONED GR 220 (TX) @6', '364', 'IMPORT', 34, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 09:30:43');
INSERT INTO `tb_stoks` VALUES (132, 'SETTORI CM 14 AIRFLEX HONED GR 300 (TX) @6', '365', 'IMPORT', 100, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 15:19:57');
INSERT INTO `tb_stoks` VALUES (133, 'SETTORI CM 14 AIRFLEX HONED GR 400 (TX) @6', '366', 'IMPORT', 124, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (134, 'SETTORI CM 14 FILO D GR 24 (TX)', '544', 'IMPORT', 48, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-11 17:00:17');
INSERT INTO `tb_stoks` VALUES (135, 'SETTORI CM 14 FILO D GR 36 (TX)', '470', 'IMPORT', 42, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-08 16:55:59');
INSERT INTO `tb_stoks` VALUES (136, 'SETTORI CM 14 FILO D GR 46 (TX) ', '471', 'IMPORT', 36, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 16:08:36');
INSERT INTO `tb_stoks` VALUES (137, 'SETTORI CM 14 FILO D GR 60 (TX) ', '361', 'IMPORT', 42, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:38:12');
INSERT INTO `tb_stoks` VALUES (138, 'SETTORI CM 14 FILO D GR 80 (TX)', '350', 'IMPORT', 42, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (139, 'SETTORI CM 14 FILO D GR 120 (TX)', '351', 'IMPORT', 96, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:38:31');
INSERT INTO `tb_stoks` VALUES (140, 'SETTORI CM 14 FILO D GR 180 (TX)', '457', 'IMPORT', 140, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (141, 'SETTORI CM 14 FILO D GR 320 (TX)', '458', 'IMPORT', 140, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (142, 'SETTORI CM 14 FILO D GR 400 (TX)', '831', 'IMPORT', 120, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (143, 'SETTORI 14 EVOLUTIION B POS 3SPD-N (TX)', '346', 'IMPORT', 32, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (144, 'SETTORI 14 EVOLUTIION B POS 4SPD-N (TX)', '347', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-09 15:19:22');
INSERT INTO `tb_stoks` VALUES (145, 'SETTORI 14 EVOLUTIION B POS 5SPD-N (TX)', '642', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (146, 'SETTORI 12 EVOLUTIION B POS 5SPD-N (TX)', '832', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (147, 'SECT 14 EVOLUTION NANOMET POS7-N5 BRETON', '643', 'IMPORT', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (148, 'SETTORI 14 EVOLUTIION B POS 6SPD-N (TX)', '348', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 11:14:09');
INSERT INTO `tb_stoks` VALUES (149, 'SETTORI 14 EVOLUTIION B POS 7SPD-N (TX)', '349', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 11:13:56');
INSERT INTO `tb_stoks` VALUES (150, 'FICKERT IRON WIRE 0,22 L 130MM IRON TREFOLI', '644', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-23 15:36:38');
INSERT INTO `tb_stoks` VALUES (151, 'MC 8 EVOLUTION HELICOIDAL STRIP POS 3 218', '629', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (152, 'DIAMOND ROLLER MC 8 180X60MM FOR GRANIT CALIBRATING MACHINE POSITION 1', '651', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:29:57');
INSERT INTO `tb_stoks` VALUES (153, 'DIAMOND ROLLER MC 8 180X60MM FOR GRANIT CALIBRATING MACHINE POSITION 2', '652', 'IMPORT', 26, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:30:20');
INSERT INTO `tb_stoks` VALUES (154, 'DIAMOND ROLLER MC 8 180X60MM FOR GRANIT CALIBRATING MACHINE POSITION 3', '653', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-20 09:53:17');
INSERT INTO `tb_stoks` VALUES (155, 'DIAMOND ROLLER MC 8 180X60MM FOR GRANIT POSITION 4', '654', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 16:30:45');
INSERT INTO `tb_stoks` VALUES (156, 'DIAMOND ROLLER MC 8 180X90MM FOR GRANIT POSITION 5 FINISHING GRIT', '655', 'IMPORT', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-15 11:41:46');
INSERT INTO `tb_stoks` VALUES (157, 'DIAMOND FICKERTS SG8 L=130MM FOR GRANIT POLISHING MACHINE POSITION 1', '656', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (158, 'DIAMOND FICKERTS SG8 L=130MM FOR GRANIT POLISHING MACHINE POSITION 2', '657', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (159, 'DIAMOND FICKERTS SG8 L=130MM FOR GRANIT POLISHING MACHINE POSITION 3', '658', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (160, 'DIAMOND FICKERTS SG8 L=130MM FOR GRANIT POLISHING MACHINE POSITION 4', '659', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (161, 'ROLLER FOR GRANITE 115X105 M14 (ROYAL)', '945', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 15:33:13');
INSERT INTO `tb_stoks` VALUES (162, 'ROLLER FOR MARBLE 115X105 M14 (ROYAL)', '946', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (163, 'F+V-1 DIAMOND WHEEL POS. 1', '947', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (164, 'F+V-1 DIAMOND WHEEL POS. 2', '948', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (165, 'F+V-1 DIAMOND WHEEL POS. 3', '949', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (166, 'F+V-1 POLISHING WHEEL POS. 4', '950', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (167, 'F+V-1 POLISHING WHEEL POS. 5', '951', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (168, 'F+V-1 POLISHING WHEEL POS. 6', '952', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (169, 'MQ DIAMOND WHEEL POS. 1', '953', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (170, 'MQ DIAMOND WHEEL POS. 2', '954', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (171, 'MQ DIAMOND WHEEL POS. 3', '955', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (172, 'MQ POLISHING WHEEL POS. 4', '956', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (173, 'MQ POLISHING WHEEL POS. 5', '957', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (174, 'MQ POLISHING WHEEL POS. 6', '958', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (175, '0-9 DIAMOND WHEEL POS. 1', '959', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (176, '0-9 DIAMOND WHEEL POS. 2', '960', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (177, '0-9 DIAMOND WHEEL POS. 3', '961', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (178, '0-9 POLISHING WHEEL POS. 4', '962', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (179, '0-9 POLISHING WHEEL POS. 5', '963', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (180, '0-9 POLISHING WHEEL POS. 6', '964', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (181, 'VX DIAMOND WHEEL POS. 1', '965', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (182, 'VX DIAMOND WHEEL POS. 2', '966', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (183, 'VX DIAMOND WHEEL POS. 3', '967', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (184, 'VX POLISHING WHEEL POS. 4', '968', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (185, 'VX POLISHING WHEEL POS. 5', '969', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (186, 'VX POLISHING WHEEL POS. 6', '970', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (187, 'NET TENAX / NET REINFORCE (170)', '302', 'IMPORT', 11, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:25:44');
INSERT INTO `tb_stoks` VALUES (188, 'NET PARABIM CHINA (TX)', '303', 'IMPORT', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (189, 'NET MAT AKEMI / NET REINFOCE (TX)', '304', 'IMPORT', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (190, 'L 120, @ PANJANG 300 M(TENAX 75)', '291', 'IMPORT', 55, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:17:43');
INSERT INTO `tb_stoks` VALUES (191, 'L 130, @ PANJANG 300 M(TENAX 75)', '833', 'IMPORT', 33, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:29:59');
INSERT INTO `tb_stoks` VALUES (192, 'L 140, @ PANJANG 300 M(TENAX 75)', '293', 'IMPORT', 50, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:29:43');
INSERT INTO `tb_stoks` VALUES (193, 'L 150, @ PANJANG 300 M(TENAX 75)', '834', 'IMPORT', 11, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:26:49');
INSERT INTO `tb_stoks` VALUES (194, 'L 160, @ PANJANG 300 M(TENAX 75)', '296', 'IMPORT', 38, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 13:46:30');
INSERT INTO `tb_stoks` VALUES (195, 'L 170, @ PANJANG 300 M(TENAX 75)', '835', 'IMPORT', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:24:22');
INSERT INTO `tb_stoks` VALUES (196, 'L 180, @ PANJANG 300 M(TENAX 75)', '299', 'IMPORT', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-05-11 11:32:44');
INSERT INTO `tb_stoks` VALUES (197, 'L 190, @ PANJANG 300 M(TENAX 75)', '300', 'IMPORT', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-04-06 14:13:22');
INSERT INTO `tb_stoks` VALUES (198, 'TESSUTO U50 @300m L 120(NET KASSA)', '301', 'IMPORT', 11, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 13:46:40');
INSERT INTO `tb_stoks` VALUES (199, 'NASTRO BUTILICO  (LEM LILIN) (TX)', '327', 'IMPORT', 194, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (200, 'RICH BOCCOLE (1 BOX@75Pcs)  (TX)', '328', 'IMPORT', 368, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (201, 'TUBO POLIETILENE 15MT (1ROLL@100METER) (TX)', '329', 'IMPORT', 1100, 4, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (202, 'TUBO POLIETILENE 12MT  (1ROLL@100METER) (TX)', '330', 'IMPORT', 11, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (203, 'RACCORDO (TX)', '331', 'IMPORT', 516, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (204, 'MAITRES LINEA VIOTO (BUSA PUTIH) (TX)', '332', 'IMPORT', 30, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (205, 'RETE DRENANTE MQ (1ROLL@400M) NET PLASTIK (TX)', '334', 'IMPORT', 18, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (206, 'GLUE SPRAY (LEM SPAPOT) (TX)', '335', 'IMPORT', 73, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (207, 'STUCCO A CALDO BIANCO, 5 Kg(TX)', '314', 'IMPORT', 0, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:02:57');
INSERT INTO `tb_stoks` VALUES (208, 'STUCCO A CALDO BOTTICINO, 5 Kg (TX)', '315', 'IMPORT', 4840, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:08:14');
INSERT INTO `tb_stoks` VALUES (209, 'STUCCO A CALDO GRIGIO, 5 Kg (TX)', '316', 'IMPORT', 2166, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:07:31');
INSERT INTO `tb_stoks` VALUES (210, 'STUCCO A CALDO MARRONE, 5 Kg (TX)', '317', 'IMPORT', 3684, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:05:52');
INSERT INTO `tb_stoks` VALUES (211, 'STUCCO A CALDO NERO, 5 Kg (TX)', '318', 'IMPORT', 1030, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:06:50');
INSERT INTO `tb_stoks` VALUES (212, 'STUCCO A CALDO PANGLIERINO, 5 Kg (TX)', '319', 'IMPORT', 0, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:09:14');
INSERT INTO `tb_stoks` VALUES (213, 'STUCCO A CALDO PANGLIERINO CH, 5 Kg (TX)', '320', 'IMPORT', 0, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (214, 'STUCCO A CALDO ROSSO VERONA, 5 Kg (TX)', '321', 'IMPORT', 3712, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:04:10');
INSERT INTO `tb_stoks` VALUES (215, 'STUCCO A CALDO VERDE, 5 Kg (TX)', '322', 'IMPORT', 2346, NULL, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:03:33');
INSERT INTO `tb_stoks` VALUES (216, 'CANDLE WAX K BOTTIC N2/STUCCO', '760', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (217, 'CANDLE WAX K BROWN N7/STUCCO', '761', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (218, 'CANDLE WAX K WHITE N1/STUCCO', '762', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (219, 'CANSLE WAX K BLACK N12/STUCCO', '763', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (220, 'ABELION RESIN A-4008 TRANSP KG 1000', '623', 'IMPORT', 20, 5, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:50:33');
INSERT INTO `tb_stoks` VALUES (221, 'ABELION HARDENER B-BB 37 KG 1000', '624', 'IMPORT', 4, 5, 0, 'P', '2020-02-07 16:51:32', '2020-06-18 15:39:21');
INSERT INTO `tb_stoks` VALUES (222, 'ABELION HARDENER B-BM 44 KG 1000', '625', 'IMPORT', 6, 5, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 11:49:59');
INSERT INTO `tb_stoks` VALUES (223, 'HARDENER N 4/100 KG 20', '626', 'IMPORT', 6, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (224, 'HARDNER BM45H KG 5', '704', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (225, 'HARDNER MA25H KG 1', '705', 'IMPORT', 11, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (226, 'ABELION HARDENER B-BA 34 KG 20', '647', 'IMPORT', 20, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (227, 'ABELION RESIN A-7008 TRANSP KG 20', '648', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (228, 'ABELION RESIN A-1009 TRANSP KG 20', '649', 'IMPORT', 60, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (229, 'ABELION RESIN A-5008  TRANSP KG 1000', '650', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (230, 'ABELION RESIN A-3003 TRANSP KG 5', '764', 'IMPORT', 10, 8, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (231, 'ABELION HARDNER B-BM25/02 KG 0,9', '765', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (232, 'ABELION RESIN A-403S TRANSP KG 5', '766', 'IMPORT', 2, 8, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (233, 'ABELION HARDNER B-BB25 KG 0,9', '767', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (234, 'ABELION HARDNER B-BM25/06 KG 5', '768', 'IMPORT', 2, 8, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (235, 'NETFIX PART A WHITE KG 10', '769', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (236, 'NETFIX PART B 10% MEDIUM KG 1', '770', 'IMPORT', 0, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (237, 'PROTOTIPO RES GLAXS BB VERS WET TRANSPARENTE (1KG) TX', '554', 'IMPORT', 1, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (238, 'PROTOTYPE EXPRES 209 CEPOXY SEMI NEUTURE', '706', 'IMPORT', 144, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (239, 'RESIN LIMPID 1080Q TRANSPARANTE (1KG) TX', '559', 'IMPORT', 4, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (240, 'RESIN LIMPID 1090Q TRANSPARANTE (1KG) TX', '560', 'IMPORT', 5, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (241, 'INDURENTE LIMPID QBR 30 (0,9KG) TX', '561', 'IMPORT', 3, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (242, 'RESIN GLAXS CA 001AF FLES TRANS(1KG) TX', '562', 'IMPORT', 6, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (243, 'PROTOTIPO INDURENTE  GLAXS 50 (1KG) TX', '563', 'IMPORT', 3, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (244, 'MASTICE EPOSID TOPFILL A/Q+25B TRANSP (1,25KG) TX', '564', 'IMPORT', 4, 7, 0, 'P', '2020-02-07 16:51:32', '2020-04-08 15:29:24');
INSERT INTO `tb_stoks` VALUES (245, 'A. LATTA 5 KG ( EPOXY ADHESIVE )', '676', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (246, 'B. LATTA 5 KG ( EPOXY ADHESIVE )', '677', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (247, 'EXPIND 091 (1KG) TX', '565', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (248, 'RE-LIMPID1005Q TRANSPARANTE (5KG)', '568', 'IMPORT', 6, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (249, 'IND-AA50Q (5KG)', '569', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (250, 'PROTOTIPO INDURENTE  GLAXS 65 WET (1KG) TX', '572', 'IMPORT', 1, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (251, 'COLLA GLAXS BM Kg 18 (A) (TX)', '272', 'IMPORT', 92, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (252, 'INDURENTE GLAXS 75 Kg 18 (B) (TX)', '273', 'IMPORT', 4, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (253, 'RESINA GLAXS BM TRANSPARANT Kg 18(A) (TX)', '274', 'IMPORT', 36, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (254, 'INDURENTE GLAXS 70 Kg 18(B) (TX)', '275', 'IMPORT', 27, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (255, 'RESINA 6030 TRANSPARANTE (TX)', '277', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (256, 'INDURENTE 12/30 1Kg (TX)', '278', 'IMPORT', 2, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (257, 'INDURENTE LIMPIDQ BM 44 , 1000 Kg  (TX)', '282', 'IMPORT', 0, 5, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (258, 'COLLA GLAXS BM, 1 Kg (TX)', '284', 'IMPORT', 64, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (259, 'INDURENT GLAXS 85, 1 Kg (TX)', '285', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (260, 'INDURENT GLAXS 70, 1 Kg (TX)', '286', 'IMPORT', 46, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (261, 'EPOXY ADHESIVE (TX)', '287', 'IMPORT', 14, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (262, 'RESIN RR 1000Q @20 Kg (TX)', '290', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (263, 'RESIN RR KG 5 (TX)', '703', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (264, 'RESIN GLAXS BB TRANSPARENTE (18KG) TX', '461', 'IMPORT', 43, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (265, 'INDURENTE GLAXS 65 (18KG) TX', '462', 'IMPORT', 19, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (266, 'INDURENTE GLAXS 65 (1KG) TX', '463', 'IMPORT', 11, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (267, 'CARTUCCIA GLAXS BM TRANSPARENTE', '516', 'IMPORT', 4, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (268, 'DOMO 10 A + B BIANCO', '517', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (269, 'DOMO 10 A + B BIANCO(1 Kg)', '518', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (270, 'TIXO R TRASP CAT. TUB. TRASP  @1Ltr', '526', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (271, 'FLUIDOTRASPCAT. TUBETTO @1Ltr', '527', 'IMPORT', 2, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (272, 'EPOXY BUILD A BIANCO', '528', 'IMPORT', 12, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (273, 'EPOXY BUILD B BIANCO ', '529', 'IMPORT', 13, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (274, 'EPOXYPLUS CAR50 TRAS (TX)', '753', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (275, 'DAKOS EASY GEL1 TRANSPARAN @18Kg (TX)', '305', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (276, 'DAKOS F TRASPERENTE @18Kg (TX)', '306', 'IMPORT', 19, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:49:44');
INSERT INTO `tb_stoks` VALUES (277, 'EPOXY ADHESIVE CEB003 MC 62 WHITE (CEL)', '746', 'IMPORT', 300, 7, 0, 'P', '2020-02-07 16:51:32', '2020-03-02 10:44:45');
INSERT INTO `tb_stoks` VALUES (278, 'EPOXY ADHESIVE CEB003 HARDNER W 150NF (CEL)', '747', 'IMPORT', 80, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (279, 'CPM001 LATTA 27,6KG', '826', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (280, 'BLUE @50ML (AKM)', '1', 'IMPORT', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (281, 'GREY @50ML (AKM)', '2', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (282, 'RED @50ML (AKM)', '3', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (283, 'OCRE @50ML (AKM)', '5', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (284, 'COLOURING TINT LIQUID GREEN @1 Lt (AKM)', '6', 'IMPORT', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (285, 'COLOURING TINT LIQUID OCKRE @1 Lt (AKM)', '7', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (286, 'COLOURING TINT LIQUID WHITE @1 Lt (AKM)', '8', 'IMPORT', 2, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (287, 'COLOURING TINT LIQUID BLACK @1 Lt (AKM)', '9', 'IMPORT', 2, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (288, 'COLOURING PASTE WHITE @300ml (TX)', '10', 'IMPORT', 0, 10, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (289, 'COLOURING PASTE BLACK @300ml (TX)', '11', 'IMPORT', 2, 10, 0, 'P', '2020-02-07 16:51:32', '2020-06-18 15:39:10');
INSERT INTO `tb_stoks` VALUES (290, 'PASTA COLORANTE BIANCA @1Kg WHITE (TX)', '12', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (291, 'PASTA COLORANTE BIANCA @50 Gram (PUTIH) (TX)', '13', 'IMPORT', 3, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (292, 'PASTA COLORANTE GIALLA @50 Gram (KUNING) (TX)', '14', 'IMPORT', 13, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (293, 'PASTA COLORANTE MARONE @50 Gram (COKLAT) (TX)', '15', 'IMPORT', 6, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (294, 'PASTA COLORANTE NERA @50 Gram (HITAM) (TX)', '16', 'IMPORT', 9, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (295, 'PASTA COLORANTE ROSSA @50 Gram (MERAH) (TX)', '17', 'IMPORT', 8, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (296, 'PASTA COLORANTE VERDE @50 Gram (HIJAU) (TX)', '18', 'IMPORT', 15, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (297, 'PASTE COLORANTI  COKLAT @1Kg (TX)', '19', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (298, 'PASTE COLORANTI HITAM @1Kg (TX)', '20', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (299, 'SET TEPOX KIT, GR50  KUNING (TX)', '22', 'IMPORT', 5, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (300, 'SET TEPOX KIT, GR50  HIJAU (TX)', '24', 'IMPORT', 5, 9, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 13:51:59');
INSERT INTO `tb_stoks` VALUES (301, 'TEPOX MARRON (BROWN) 1Kg (TX)', '25', 'IMPORT', 12, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (302, 'TEPOX NERO 1Kg (TX)', '26', 'IMPORT', 24, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (303, 'TEPOX BIANCO 1 Kg WHITE (TX)', '27', 'IMPORT', 106, 7, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 16:09:01');
INSERT INTO `tb_stoks` VALUES (304, 'TEPOX BOTTICINO 1 Kg (TX)', '28', 'IMPORT', 1, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (305, 'TEPOX LF BEIGE 278 @1Kg (TX)', '30', 'IMPORT', 531, 7, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:42:03');
INSERT INTO `tb_stoks` VALUES (306, 'TEPOX LF BEIGE 279  @1Kg (TX)', '31', 'IMPORT', 147, 7, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:27:42');
INSERT INTO `tb_stoks` VALUES (307, 'TEPOX GREEN 200 GR (TX)', '32', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (308, 'TEPOX RED 200 GR (TX)', '33', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (309, 'TEPOX BROWN 200 GR (TX)', '34', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (310, 'TEPOX BLACK 200 GR (TX)', '35', 'IMPORT', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (311, 'TEPOX WHITE 200 GR (TX)', '36', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (312, 'TEPOX YELLOW 200 GR (TX)', '37', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (313, 'RED BROWN  @30ml (AKM)', '438', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (314, 'PASTA COLORANTE BIANCA (5KG)', '464', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (315, 'PASTA COLORANTE GIALLA (5KG)', '465', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (316, 'PASTA COLORANTE ROSSA (5KG)', '466', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (317, 'PASTA COLORANTE VERDE (5KG)', '467', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (318, 'PASTA COLORANTE MARRONE (5KG)', '468', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (319, 'PASTA COLORANTE NERA (5KG)', '469', 'IMPORT', 1, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (320, 'COLOURING PASTE WHITE (75ml) TX', '557', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (321, 'COLOURING PASTE BLACK (75ml) TX', '558', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (322, '10 UNIVERSAL COLOUR KIT ML 75 (9 colors)', '628', 'IMPORT', 123, 10, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 16:12:31');
INSERT INTO `tb_stoks` VALUES (323, 'TEPOX V 1 KG', '678', 'IMPORT', 2, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (324, 'FILA DETERDEK (1 LT)', '236', 'IMPORT', 6, 11, 0, 'P', '2020-02-07 16:51:32', '2020-04-13 09:56:24');
INSERT INTO `tb_stoks` VALUES (325, 'FILA PS/87 (1 LT)', '237', 'IMPORT', 3, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (326, 'FILASMUFFY (500 ML)', '238', 'IMPORT', 11, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (327, 'FILA CLEANER (1LT)', '239', 'IMPORT', 0, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (328, 'FILANOSPOT (250 ML)', '240', 'IMPORT', 251, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (329, 'FILA SR/95 (75 ML)', '241', 'IMPORT', 367, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (330, 'FILAMARBLERESTORER (1 SET)', '242', 'IMPORT', 36, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (331, 'FILA BRIO (500 ML)', '248', 'IMPORT', 36, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (332, 'FILA FORMULA MARMO (250 ML)', '249', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (333, 'FILA FORMULA INOX (500 ML)', '250', 'IMPORT', 35, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (334, 'FILA DETERDEK (40 ML)', '251', 'IMPORT', 24, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (335, 'FILA CLEANER (40 ML)', '252', 'IMPORT', 24, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (336, 'FILA CLASSIC @5Ltr', '255', 'IMPORT', 100, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (337, 'FILA CLEANER (5LT)', '244', 'IMPORT', 117, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (338, 'FILA DETERDEK (5 LT)', '245', 'IMPORT', 68, 11, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:26:58');
INSERT INTO `tb_stoks` VALUES (339, 'FILA PS/87 (5 LT)', '246', 'IMPORT', 120, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (340, 'FILA MP/90 (5LT)', '234', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (341, 'FILA STONEPLUS (5LT)', '235', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (342, 'FILAKRISTALL ( 500 ML)', '243', 'IMPORT', 475, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (343, 'FILA MP/90 (40 ML)', '253', 'IMPORT', 18, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (344, 'FILA FOB @5Ltr', '256', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (345, 'ALGACLEAN DETERGENTE TOGLI MUFFE E MUSCHI @500ml K.31', '524', 'IMPORT', 3, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (346, 'HIDROSEBIN PROTETTIVO DI FINITURA PER PIETRA @1Ltr K.31', '525', 'IMPORT', 4, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (347, 'TWINSRUX TOGLI RUGGINE PER MARMO PIETRA E GRANITO @1Ltr K.31', '520', 'IMPORT', 3, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (348, 'DETERWINS DETERGENTE NEUTRO @1Ltr K.31', '521', 'IMPORT', 8, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (349, 'BRAVO PAVIMENTI@1Ltr K.31', '522', 'IMPORT', 4, 11, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 09:57:38');
INSERT INTO `tb_stoks` VALUES (350, 'AGER 1 lt AG (AGER INVECCHIAMARMO) 1 DUS@ 6 KALENG (TX)', '261', 'IMPORT', 37, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:25:47');
INSERT INTO `tb_stoks` VALUES (351, 'PROTEX, 1 Ltr (1 DUS @ 6 KALENG) (TX)', '264', 'IMPORT', 6, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (352, 'UNIBLACK 1, 1Ltr ( 1 DUS @ 6 KALENG) (TX)', '265', 'IMPORT', 5, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (353, 'UNIBLACK 2, 1Ltr ( 1 DUS @ 6 KALENG) (TX)', '266', 'IMPORT', 6, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (354, 'NERO PLUS, 1 Ltr (1 DUS @ 6 BOTOL) (TX)', '267', 'IMPORT', 4, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (355, 'LUXLINE-PLUS @20Ltr (COATING FOR GRANIT) (TX)', '257', 'IMPORT', 12, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (356, 'CERA SEALUX (BALSAT)', '258', 'IMPORT', 200, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (357, 'CERA FLUIDA 1LT (TX)', '262', 'IMPORT', 3, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (358, 'LUXLINE  PLUSI LT (TX)', '263', 'IMPORT', 5, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (359, 'WATER AGER (TX)', '268', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (360, 'EASY WEET, 1 Ltr (TX)', '270', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (361, 'PROSEAL 1 Liter(TX)', '271', 'IMPORT', 58, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (362, 'PROSEAL 5 Liter(TX)', '858', 'IMPORT', 34, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:35:00');
INSERT INTO `tb_stoks` VALUES (363, 'PROCARE 20 Ltr(TX)', '429', 'IMPORT', 27, 11, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (364, 'AVO PROTTIVO ANTICHIZZANTE @30Ltr', '510', 'IMPORT', 30, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (365, 'TWINS TW PROTETTIVO PER MARMO @5Ltr', '511', 'IMPORT', 0, 6, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (366, 'LANTAGRIP M ANTISCIVOLO PER MARMO @20Ltr', '512', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (367, 'LANTAGRIP  ANTISCIVOLO PER GRANITO @20Ltr', '513', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (368, 'LIQUID POLISH GRANITE LIGHT 1 L (AKM)', '309', 'IMPORT', 2, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (369, 'LIQUID POLISH GRANITE  DARK 1 L (AKM)', '310', 'IMPORT', 2, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (370, 'LIQUID POLISH MARBLE LIGHT 1 L (AKM)', '311', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (371, 'LIQUID POLISH MARBLE DARK 1 L (AKM)', '312', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (372, 'RUST REMOVER GRANIT @1Lt (PENGHAPUS KARAT) (AKM)', '313', 'IMPORT', 7, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (373, 'BRIO ACTION SMACHIANTE FORTE 1 Lt (TX)', '323', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (374, 'BRIO ACTION TOGLI MUFFE, 1 Lt (TX)', '324', 'IMPORT', 0, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (375, 'BRIO ACTION SMACHIANTE PROFESS, 1 Lt (TX)', '325', 'IMPORT', 1, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (376, 'SKUDO PER GRANITO, 1 Lt (RIPAIR GRANIT) (TX)', '326', 'IMPORT', 2, 9, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (377, 'AGER 5 LTR', '555', 'IMPORT', 200, 12, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:35:31');
INSERT INTO `tb_stoks` VALUES (378, 'STONE LINE 85 LT 20', '570', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (379, 'STONE LINE 85 LT 5 (TX)', '702', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (380, 'STONE LINE 86 LT 20 (TX)', '571', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (381, 'STONE CARE LT 1000', '856', 'IMPORT', 4000, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (382, 'STONE CARE LT 5', '857', 'IMPORT', 3190, 12, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 13:48:45');
INSERT INTO `tb_stoks` VALUES (383, 'ABELION HARDENER B-BM 50 G KG 1', '707', 'IMPORT', 1, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (384, 'MULTIBOND PACK CEMENT ML 250', '708', 'IMPORT', 250, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (385, 'SKUDO UNIVERSAL LT 1', '709', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (386, 'RUST REMOVER LT 1', '710', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (387, 'KRISTAL  LT 1', '711', 'IMPORT', 35, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (388, 'ANTI SLIP LT 1', '712', 'IMPORT', 42, 12, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:52:15');
INSERT INTO `tb_stoks` VALUES (389, 'ANTI EFFFLORESCENE LT 1', '713', 'IMPORT', 10, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (390, 'GROUT CLEAN LT 1', '714', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (391, 'WAX STRIPPER LT 1', '715', 'IMPORT', 11, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (392, 'GROUTPRO LT 1', '716', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (393, 'BRIO ACTION PROFESIONAL LT 1', '717', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (394, 'RESINA RR KG 1', '718', 'IMPORT', 2, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (395, 'DOMO 10 A+B WHITE ML 210', '719', 'IMPORT', 250, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (396, 'EPOXYPLUS CARTRIDGE TRANSP ML 210', '720', 'IMPORT', 210, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (397, 'AGER LT 1 AG', '721', 'IMPORT', 0, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (398, 'PURA LT 1', '722', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (399, 'VIVA LT 1', '723', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (400, 'BLACK 67 LT 1', '724', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (401, 'PROTEK LT 1', '725', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (402, 'WATERPROOF UNIVERSAL LT 1', '726', 'IMPORT', 22, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (403, 'ANTIPOL LT 1', '727', 'IMPORT', 11, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (404, 'SET TEFILL TRANSP ML 150', '728', 'IMPORT', 11, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (405, 'GLAXS SPEEDY CARTRIDGE TRANSP ML 210', '729', 'IMPORT', 210, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (406, 'GLAXS BM CARTRIDGE TRANSP ML 210', '730', 'IMPORT', 210, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (407, 'BRAVO DISINCR LT 1', '731', 'IMPORT', 10, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (408, 'BRAVO SGRASS LT 1', '732', 'IMPORT', 3, 12, 0, 'P', '2020-02-07 16:51:32', '2020-06-17 15:34:27');
INSERT INTO `tb_stoks` VALUES (409, 'BRAVO PAV LT 1', '733', 'IMPORT', 9, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (410, 'BRAVO ANTIC ML 750', '734', 'IMPORT', 750, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (411, 'BRIO TOP LT 1', '735', 'IMPORT', 1, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (412, 'BRAVO MARBLE ML 750', '736', 'IMPORT', 750, 13, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (413, 'TEPOX PASTE LF BEIGE 278 GR 50', '737', 'IMPORT', 150, 10, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (414, 'TEPOX PASTE LF BEIGE 279 GR 50', '738', 'IMPORT', 148, 10, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (415, 'TENAX TOPFILL A 1KG', '739', 'IMPORT', 9, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:24:51');
INSERT INTO `tb_stoks` VALUES (416, 'TENAX TOPFILL B 0.5KG', '740', 'IMPORT', 9, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:25:01');
INSERT INTO `tb_stoks` VALUES (417, 'CERAFLUIDA WAX REMOVER 1 LT', '741', 'IMPORT', 4, 12, 0, 'P', '2020-02-07 16:51:32', '2020-04-08 16:52:43');
INSERT INTO `tb_stoks` VALUES (418, 'CEMENT REMOVER  1 LITER', '742', 'IMPORT', 21, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (419, 'GLYDEX 1LT', '743', 'IMPORT', 2, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (420, 'FRANKFURT LEATHER BRUSH', '744', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-17 15:19:06');
INSERT INTO `tb_stoks` VALUES (421, 'TEWAX TRANSPARENT LT 1 (TX)', '745', 'IMPORT', 8, 6, 0, 'P', '2020-02-07 16:51:32', '2020-04-17 15:17:43');
INSERT INTO `tb_stoks` VALUES (422, 'JUMPER YELLOW Gr 30 DIAM 100 AS (KLDX)', '170', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (423, 'JUMPER YELLOW Gr 60 DIAM 100 AS (KLDX)', '171', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (424, 'JUMPER YELLOW Gr 120 DIAM 100 AS (KLDX)', '172', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (425, 'JUMPER YELLOW Gr 400 DIAM 100 AS (KLDX)', '173', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (426, 'JUMPER YELLOW Gr 800 DIAM 100 AS (KLDX)', '174', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (427, 'JUMPER YELLOW Gr 1500 DIAM 100 AS (KLDX)', '175', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (428, 'MK 3 YELLOW DIAMOND TOOLS 4\"/100M GR 60 D100 (TX)', '679', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (429, 'MK 4 YELLOW DIAMOND TOOLS 4\"/100M GR 120 D100 (TX)', '680', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (430, 'MK 5 YELLOW DIAMOND TOOLS 4\"/100M GR 220 D100 (TX)', '681', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (431, 'MK 6 YELLOW DIAMOND TOOLS 4\"/100M GR 400 D100 (TX)', '682', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (432, 'MK 7 YELLOW DIAMOND TOOLS 4\"/100M GR 800 D100 (TX)', '683', 'IMPORT', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (433, 'JUMPER YELLOW Gr 60 DIAM 100  (KLDX)', '630', 'IMPORT', 166, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:04:04');
INSERT INTO `tb_stoks` VALUES (434, 'JUMPER YELLOW GR 120 DIAM 100   ', '631', 'IMPORT', 208, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:04:15');
INSERT INTO `tb_stoks` VALUES (435, 'JUMPER YELLOW GR 220 DIAM 100  ', '632', 'IMPORT', 183, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:04:28');
INSERT INTO `tb_stoks` VALUES (436, 'JUMPER YELLOW GR 400 DIAM 100  ', '633', 'IMPORT', 129, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:04:46');
INSERT INTO `tb_stoks` VALUES (437, 'JUMPER YELLOW GR 800 DIAM 100', '634', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:05:02');
INSERT INTO `tb_stoks` VALUES (438, 'JUMPER YELLOW GR 1500 DIAM 100', '635', 'IMPORT', 48, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 10:05:15');
INSERT INTO `tb_stoks` VALUES (439, 'JUMPER YELLOW Gr 60 DIAM 75 (KLDX) HIJAU', '182', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (440, 'JUMPER YELLOW Gr 120 DIAM 75 (KLDX) HITAM', '183', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (441, 'JUMPER YELLOW Gr 220 DIAM 75 (KLDX)MERAH', '184', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (442, 'JUMPER YELLOW Gr 400 DIAM 75 (KLDX) KUNING', '185', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (443, 'JUMPER YELLOW Gr 800 DIAM 75 (KLDX) PUTIH', '186', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (444, 'JUMPER RED 3\"/75mm VELCRO BACKED - 3', '476', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (445, 'JUMPER RED 3\"/75mm VELCRO BACKED - 4', '477', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (446, 'JUMPER RED 3\"/75mm VELCRO BACKED - 5', '478', 'IMPORT', -16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:08:06');
INSERT INTO `tb_stoks` VALUES (447, 'JUMPER RED 3\"/75mm VELCRO BACKED - 6', '479', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (448, 'JUMPER RED 3\"/75mm VELCRO BACKED - 7', '480', 'IMPORT', -16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:09:07');
INSERT INTO `tb_stoks` VALUES (449, 'JUMPER RED 3\"/75mm VELCRO BACKED - 8', '481', 'IMPORT', -8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-10 13:38:55');
INSERT INTO `tb_stoks` VALUES (450, 'JUMPER RED 3\"/75mm VELCRO BACKED - 9', '548', 'IMPORT', 47, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (451, 'JUMPER RED 4\"/100mm VELCRO BACKED - 3', '476', 'IMPORT', 66, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:07:30');
INSERT INTO `tb_stoks` VALUES (452, 'JUMPER RED 4\"/100mm VELCRO BACKED - 4', '477', 'IMPORT', 66, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:07:48');
INSERT INTO `tb_stoks` VALUES (453, 'JUMPER RED 4\"/100mm VELCRO BACKED - 5', '478', 'IMPORT', 57, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 11:57:27');
INSERT INTO `tb_stoks` VALUES (454, 'JUMPER RED 4\"/100mm VELCRO BACKED - 6', '479', 'IMPORT', 46, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:08:54');
INSERT INTO `tb_stoks` VALUES (455, 'JUMPER RED 4\"/100mm VELCRO BACKED - 7', '480', 'IMPORT', 73, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 11:58:32');
INSERT INTO `tb_stoks` VALUES (456, 'JUMPER RED 4\"/100mm VELCRO BACKED - 8', '481', 'IMPORT', 39, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:09:21');
INSERT INTO `tb_stoks` VALUES (457, 'JUMPER RED 4\"/100mm VELCRO BACKED - 9', '548', 'IMPORT', 30, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:09:41');
INSERT INTO `tb_stoks` VALUES (458, 'LEOPARD DIAM 150 Gr 30 (KLDX)', '207', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 15:27:46');
INSERT INTO `tb_stoks` VALUES (459, 'LEOPARD DIAM 150 Gr 60 (KLDX)', '208', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-26 10:18:55');
INSERT INTO `tb_stoks` VALUES (460, 'LEOPARD DIAM 150 Gr 120 (KLDX)', '209', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 15:28:20');
INSERT INTO `tb_stoks` VALUES (461, 'LEOPARD DIAM 150 GR 220 (KLDX)', '210', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-26 10:19:15');
INSERT INTO `tb_stoks` VALUES (462, 'LEOPARD DIAM 150 Gr 400 (KLDX)', '211', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-26 10:19:27');
INSERT INTO `tb_stoks` VALUES (463, 'LEOPARD DIAM 150 Gr 800 (KLDX)', '212', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-26 10:19:36');
INSERT INTO `tb_stoks` VALUES (464, 'LEOPARD DIAM 150 Gr 1500 (KLDX)', '213', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-03 16:31:08');
INSERT INTO `tb_stoks` VALUES (465, 'LEOPARD DIAM 240 Gr 60 VEL (KLDX)', '216', 'IMPORT', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (466, 'LEOPARD DIAM 240 Gr 120 VEL (KLDX)', '217', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (467, 'LEOPARD DIAM 240 Gr 220 VEL (KLDX)', '218', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (468, 'LEOPARD DIAM 240 Gr 400 VEL (KLDX)', '219', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (469, 'LEOPARD DIAM 240 Gr 800 VEL (KLDX)', '220', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (470, 'LEOPARD DIAM 240 Gr 1800 VEL (KLDX)', '221', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (471, 'KLIMBER gr120 (kldx)', '229', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (472, 'KLIMBER gr220 (KLDX)', '230', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (473, 'KLIMBER gr400 (KLDX)', '231', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (474, 'KLIMBER gr800 (KLDX)', '232', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (475, 'MS1 ABRASIVO DIAM 100 DS 7 SETTORI (TOOLS) (KLDX)', '191', 'IMPORT', 21, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (476, 'MS2 ABRASIVO DIAM 100 DS 7 SETTORI (TOOLS) (KLDX)', '192', 'IMPORT', 21, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (477, 'MS1 ABRASIVO DIAM 200,18 SETTORI', '573', 'IMPORT', 57, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-06 11:12:06');
INSERT INTO `tb_stoks` VALUES (478, 'MS2 ABRASIVO DIAM 200,18 SETTORI', '574', 'IMPORT', 58, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 14:17:10');
INSERT INTO `tb_stoks` VALUES (479, 'MS1 ABRASIVO DIAM 240 DS 16 SETTORI (KLDX)', '205', 'IMPORT', 27, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-27 15:47:05');
INSERT INTO `tb_stoks` VALUES (480, 'MS2 ABRASIVO DIAM 240 DS 16 SETTORI (KLDX)', '206', 'IMPORT', 12, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-04 09:16:26');
INSERT INTO `tb_stoks` VALUES (481, 'KONDOR YELLOW 2 DIAM 240 QA (KLDX)', '203', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (482, 'KONDOR YELLOW 3 DIAM 240 QA (KLDX)', '204', 'IMPORT', 12, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (483, 'DA00 ABRASIVO DIAM 240 QA 6 SETTORI(KLDX)', '200', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (484, 'DA0 ABRASIVO DIAM 240 QA 6 SETTORI(KLDX)', '553', 'IMPORT', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (485, 'CA00 ABRASIVO DIAM 240 QA 6 SETTORI', '549', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (486, 'CA0 ABRASIVO DIAM 240 QA 6 SETTORI', '550', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (487, 'CA1 ABRASIVO DIAM 240 QA 6 SETTORI', '551', 'IMPORT', 17, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (488, 'CA2 ABRASIVO DIAM 240 QA 6 SETTORI', '552', 'IMPORT', 17, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (489, 'DISCOLUX 17\" NATURAL (KLDX)', '157', 'IMPORT', 28, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 13:51:38');
INSERT INTO `tb_stoks` VALUES (490, 'GS 9,5\"/240MM 6-12 SEGMENTS-GS1 12 SEGMENT', '617', 'IMPORT', 34, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (491, 'GS 9,5\"/240MM 6-12 SEGMENTS-GS2 12 SEGMENT', '618', 'IMPORT', 27, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:07:07');
INSERT INTO `tb_stoks` VALUES (492, 'GS 9,5:/240MM 6-12 SEGMENTS-GS3 12 SEGMENT', '619', 'IMPORT', 37, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (493, 'DISCO ABRASIVO BIANCO 17\" PUTIH (KLDX)', '158', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (494, 'LANA D\'ACCIAIO 12pz STEEL WOOL FLOOR PAD (KLDX)', '167', 'IMPORT', 99, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (495, 'KRISTALLUX BOX 4x5 5Ltr (COATING) (KLDX)', '195', 'IMPORT', 51, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (496, 'KRISTAL BLUE LT 4 (COATING) (KLDX)', '196', 'IMPORT', 42, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (497, 'STONE SOAP LT.5(PEMBERSIH/SABUN) (KLDX)', '197', 'IMPORT', 95, 12, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (498, 'DISCOLUX 6” (KLDX)', '214', 'IMPORT', 42, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (499, 'DISCOLUX 9/9.5” 240mm (KLDX)', '222', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (500, 'KIT SUPERSHINE/SPONGELUX 11” SOFT (KLDX)', '225', 'IMPORT', 1, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (501, 'KIT  SUPERSHINE/SPONGELUX 13” SOFT (KLDX)', '226', 'IMPORT', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (502, 'DISCOLUX 11” (KLDX)', '227', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (503, 'DISCOLUX 13” (KLDX)', '228', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (504, 'AKTIVATOR 1 KG 5 (KLDX)', '162', 'IMPORT', 10, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (505, 'AKTIVATOR 2 KG 5 (KLDX)', '163', 'IMPORT', 10, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (506, 'POLISH KP92 POLVERE Kg 5 (KLDX)', '164', 'IMPORT', 0, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (507, 'POLISH KMT Kg 5 (KLDX)', '165', 'IMPORT', 12, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (508, 'POLISH KG 5', '547', 'IMPORT', 303, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (509, 'POLISH KP85 Kg 20 (KLDX)', '169', 'IMPORT', 2013, 7, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:00:09');
INSERT INTO `tb_stoks` VALUES (510, 'POLISH COLOR Kg 5 (KLDX)', '166', 'IMPORT', 25, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (511, 'LEVIGHETOR 640  200 TOP AS4Hp CON (KLDX) MESIN', '152', 'IMPORT', 2, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (512, 'LEVIGHETOR 650/120 TOP 4HP QA (KLDX) MESIN', '754', 'IMPORT', 15, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (513, 'KROMA 17\" 4HP MONOSPAZZOLA CPL (KLDX) MESIN', '159', 'IMPORT', 34, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (514, 'BABY MONOSPAZZOLA (KLDX)', '201', 'IMPORT', 1, 16, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (515, 'EXPANDER 530 4HP 220V 50HZ VARIABLE', '755', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (516, 'EXPANDER 750 VS 15HP /20 hpREV01 (KLDX) MESIN', '155', 'IMPORT', 5, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (517, 'EXPANDER 750 RX 15HP 11KW', '756', 'IMPORT', 3, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (518, 'EXPANDER 999 RX 25HP 18.5KW CPL', '757', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (519, 'EXPANDER 1000 HD 25HP (KLDX) MESIN', '156', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (520, 'JUNIOR 429 COMPACT MARKET ASPIRAT (KLDX) MESIN(ada4)', '153', 'IMPORT', 4, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (521, 'SINDI 860 COMP LAVASCIUGA A BATTER (KLDX) MESIN', '154', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (522, 'DRUM 640 COMPRESO DI FUSTO (KLDX)', '194', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (523, 'VERTIKA COMPLETA DI KIT ASPIRAZION (KLDX)MESIN', '200', 'IMPORT', 3, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (524, 'RADIO REMOTE CONTROL X EXPANDER (KLDX)', '168', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (525, 'ACHILLI PALM 30 VEFOI (MESIN POLESH)', '557', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (526, 'ACHILLITSA 2800 RPM (MESIN CUTTING)', '555', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (527, 'ACHILLI BINARIO (SET MESIN CUTTING)', '556', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (528, 'DISC DIAM 300 MCF 2.8/8 STD Z21 (SET MESIN CUTTING)', '558', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (529, 'DISC DIAM 300 GLC 12 STD Z 21 (SET MESIN CUTTING)', '559', 'IMPORT', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (530, 'PESO PRIMARIO KG 17 (KLDX)', '160', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (531, 'PESO SECONDARIO KG 14 (KLDX)', '161', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (532, 'TRASC VOL + FL 18\" - MM 450', '684', 'IMPORT', 22, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (533, 'TRASCINATORE VELCRO 240 QUICKAT (KLDX)', '189', 'IMPORT', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (534, 'TRASCINATORE /SUPPORTO AMMORTIZZ (KLDX)', '190', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (535, 'KIT TRASCINATORE VERTIKA AD INNEST (KLDX)', '215', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (536, 'TRASCINATORE DIAM280 (KLDX)', '223', 'IMPORT', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (537, 'TRASCINATORE diam330 (KLDX)', '224', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (538, 'CANDIA 43 MM 385 PPL + FL', '685', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (539, 'VELCRO PAD HOLDER DIAM 200 Q A (TRANSINATORE)', '575', 'IMPORT', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 15:45:56');
INSERT INTO `tb_stoks` VALUES (540, 'SPRING HOLDER SYSTEM D.200', '553', 'IMPORT', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (541, 'PAD HOLDER D.430', '554', 'IMPORT', 4, 15, 0, 'P', '2020-02-07 16:51:32', '2020-06-11 09:52:15');
INSERT INTO `tb_stoks` VALUES (542, 'CARICA ACCUMULATORE 36V-25A CPL(POWER u/ POLISH) (KLDX)', '198', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (543, 'DISCO NUMATIC MM.410 PPL 0.60', '508', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (544, 'PAD - 50 (UNTUK MESIN POLISH KOLOM)', '686', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (545, 'PAD - 150 (UNTUK MESIN POLISH KOLOM)', '687', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (546, 'PAD - 300 (UNTUK MESIN POLISH KOLOM)', '688', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (547, 'PAD - 500 (UNTUK MESIN POLISH KOLOM)', '689', 'IMPORT', 99, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (548, 'PAD - 1000 (UNTUK MESIN POLISH KOLOM)', '690', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (549, 'PAD - 2000 (UNTUK MESIN POLISH KOLOM)', '691', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (550, 'PAD PANSHI - 1000 (UNTUK MESIN POLISH KOLOM)', '692', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (551, 'PAD PANSHI - 2000 (UNTUK MESIN POLISH KOLOM)', '693', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (552, 'PAD PANSHI - 3000 (UNTUK MESIN POLISH KOLOM)', '694', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (553, 'PAD PANSHI - 6000 (UNTUK MESIN POLISH KOLOM)', '695', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (554, 'PAD PANSHI - 10000 (UNTUK MESIN POLISH KOLOM)', '696', 'IMPORT', 49, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (555, 'CUP (UNTUK MESIN POLISH KOLOM)', '697', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (556, 'WIRE 16 M FOR MARBEL MONOWIRE SIMEC (BOART&WIRE)', '500', 'IMPORT', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-06-23 10:57:53');
INSERT INTO `tb_stoks` VALUES (557, 'WIRE 16 M FOR GRANIT (MONOWIRE)', '501', 'IMPORT', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (558, 'WIRE 20,33 M REMONTING FOR MULTIWIRE (BOART&WIRE)', '502', 'IMPORT', 26, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (559, 'WIRE FOR GRANITE(YELLOW) BEADS DIAM.6,3MM,37 BEADS/MT LENGTH CM 2033(BOART N WIRE)', '539', 'IMPORT', 0, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (560, 'WIRE FOR GRANITE(HIJAU) BEADS DIAM.6,3MM,37 BEADS/MT LENGTH CM 2033(BOART N WIRE)', '540', 'IMPORT', 0, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (561, 'WIRE FOR BRETON GRANITE(BLACK) BEADS DIAM.6,3MM,37 BEADS/MT LENGTH CM 2033(BOART N WIRE)', '541', 'IMPORT', 70, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (562, 'WIRE FOR SIMEC GRANITE BEADS DIAM.5,3MM,37 BEADS/MT LENGTH CM 2450 (BOART N WIRE)', '780', 'IMPORT', 74, 17, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 11:39:39');
INSERT INTO `tb_stoks` VALUES (563, 'WIRE SAW FOR SIMEC MULTIWIRE MACHINE (TOOLSTAR)', '854', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (564, 'WIRE 21,35 M FOR GRANIT  MONOWIRE MACHINE (TOOLSTAR)', '660', 'IMPORT', 10, 17, 0, 'P', '2020-02-07 16:51:32', '2020-06-23 15:09:08');
INSERT INTO `tb_stoks` VALUES (565, 'WIRE 21,35 M FOR MARBEL  MONOWIRE MACHINE (TOOLSTAR)', '785', 'IMPORT', 1, 17, 0, 'P', '2020-02-07 16:51:32', '2020-04-21 11:10:37');
INSERT INTO `tb_stoks` VALUES (566, 'WIRE 21,35 M FOR MARBEL  MONOWIRE MACHINE (ROYAL)', '971', 'IMPORT', 0, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (567, 'WIRE 16M FOR GRANIT MONOWIRE MACHINE (TOOLSTAR)', '752', 'IMPORT', 0, 17, 0, 'P', '2020-02-07 16:51:32', '2020-04-16 10:33:44');
INSERT INTO `tb_stoks` VALUES (568, 'WIRE 16M FOR MARBEL MONOWIRE MACHINE (TOOLSTAR)', '786', 'IMPORT', 13, 17, 0, 'P', '2020-02-07 16:51:32', '2020-06-17 15:58:30');
INSERT INTO `tb_stoks` VALUES (569, 'WIRE 20,33 M FOR GRANIT  MULTIWIRE MACHINE (TOOLSTAR)', '567', 'IMPORT', 70, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (570, 'WIRE 10,55M Ø6,2 FOR SPLITTING MARMER (DIAMOND PAUBER)', '758', 'IMPORT', 12, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (571, 'WIRE 10,55M Ø6,3 FOR SPLITTING GRANITE (DIAMOND PAUBER)', '782', 'IMPORT', 6, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (572, 'WIRE 10,55M Ø6,3 FOR SPLITTING GRANITE & MARBLE (ROYAL)', '972', 'IMPORT', 1, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (573, 'WIRE 10,55M Ø6,3 FOR SPLITTING QUARZIT (PULITOR)', '861', 'IMPORT', 5, 17, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (574, 'DISC D750 PM-L SP. 6,9 T20 FOR SPLITTING (DIAMOND PAUBER)', '783', 'IMPORT', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (575, 'DISC D450 PM-L SP. 6 T78 FOR SPLITTING (DIAMOND PAUBER)', '784', 'IMPORT', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (576, 'RUBBER Uk 185 (kecil) @50 Pcs', '586', 'IMPORT', 102, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (577, 'RUBBER Uk 212 (tension) @ 50 Pcs', '587', 'IMPORT', 84, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (578, 'RUBBER Uk 310 @ 50 Pcs', '588', 'IMPORT', 161, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (579, 'NO CONTACT - DETACHING FILM (BRETON)', '543', 'IMPORT', 21, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (580, 'FIX \'n GO- FAST GLUELING LIQUID PLASTIK  (BRETON)', '544', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (581, 'DISPENSER   (BRETON)', '545', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (582, 'GMA GARNET 80 MESH @25kg (MESIN FLOW)', '388', 'IMPORT', 481, 18, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:33:51');
INSERT INTO `tb_stoks` VALUES (583, 'TOOLS BRUSH HAMMER', '145', 'IMPORT', 48, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (584, 'MAFLEX DIA 107 GR 36 M14-SFDX RES (TX)', '367', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (585, 'MAFLEX MM107 GR 36 VIOLA M14+SFDX SP30 (TX)', '368', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (586, 'MAFLEX MM107 GR 46 GRIGIO M14+SFDX SP30 (TX)', '369', 'IMPORT', 36, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (587, 'MAFLEX MM107 GR 120 NERO M14+SFDX SP30 (TX)', '370', 'IMPORT', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (588, 'MAFLEX MM107 GR 240 GIALLO M14+SFDX SP30 (TX)', '371', 'IMPORT', 40, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (589, 'MAFLEX MM107 GR.320 BIANCO M14+SFDX SP30 (TX)', '372', 'IMPORT', 120, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (590, 'MIXER FOR ROBOT PROMETEC', '664', 'IMPORT', 91, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-06 09:59:06');
INSERT INTO `tb_stoks` VALUES (591, 'ROLL FOR ROBOT RESINING PROMETEC', '645', 'IMPORT', 59, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-06 09:59:28');
INSERT INTO `tb_stoks` VALUES (592, 'SPATULA  (KAPE BESI)', '566', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (593, 'ANCORA', '700', 'IMPORT', 26, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (594, 'BAUA 10131036 FRATTONE 280X130', '824', 'IMPORT', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 15:33:55');
INSERT INTO `tb_stoks` VALUES (595, 'SUCTION CUP GASKET D=142', '543', 'IMPORT', 109, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (596, 'INOX STELL GS 80 FOR MARBLE (ITALDIAMANT)', '431', 'IMPORT', 247, 19, 0, 'P', '2020-02-07 16:51:32', '2020-05-09 14:22:13');
INSERT INTO `tb_stoks` VALUES (597, 'INOX STELL GS 50 FOR MARBLE (ITALDIAMANT)', '433', 'IMPORT', 0, 19, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (598, 'BLADE GS 50 (CERTECHS)', '701', 'IMPORT', 100, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-17 09:26:12');
INSERT INTO `tb_stoks` VALUES (599, 'BLADE GS 80 (CERTECHS)', '771', 'IMPORT', 163, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (600, 'BLADE GS 80 (ROYAL)', '827', 'IMPORT', 200, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-09 14:22:23');
INSERT INTO `tb_stoks` VALUES (601, 'MONO BLADE (TYROLIT)  NON INOX ', '434', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (602, 'COMPLETE GANGSAW BLADES FOR BALSAT ITALDIAMANT GS 80', '537', 'IMPORT', 80, 19, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (603, 'ALUSTEP 500 5X1600X3100 (CEL)', '748', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (604, 'ALUSTEP 500 10X1600X3100 (CEL)', '749', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (605, 'ALUSTEP 500 15X1600X3100 (CEL)', '750', 'IMPORT', 132, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-11 17:02:36');
INSERT INTO `tb_stoks` VALUES (606, 'CLEARSTEP 11X1250X2500 (CEL)', '825', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-11 11:23:32');
INSERT INTO `tb_stoks` VALUES (607, 'HONEYCOMB 87X152 (CEL)', '751', 'IMPORT', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (608, 'HYCOMBS 1.0MM 2800*1500*15', '787', 'IMPORT', 153, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (609, 'HYCOMBS 1.0MM 2800*1020*10', '788', 'IMPORT', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (610, 'HYCOMBS 0.8MM 2800*1500*15', '789', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (611, 'HYCOMBS 0.8MM 2800*1020*10', '790', 'IMPORT', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (612, 'PARABIM 3D SANDWICH FABRIC E GLASS 1300X5MM (MINGSTONE)', '828', 'IMPORT', 28, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:25:55');
INSERT INTO `tb_stoks` VALUES (613, 'STEEL SHOT TYPE 410', '829', 'IMPORT', 257, 20, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (614, 'STEEL SHOT TYPE 430', '830', 'IMPORT', 257, 20, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (615, 'ABRASIVE SECTOR L140 GR.TR1', '836', 'IMPORT', 8, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (616, 'ABRASIVE SECTOR L140 GR.TR2', '837', 'IMPORT', 6, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (617, 'ABRASIVE SECTOR L140 GR.TR3', '838', 'IMPORT', 5, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (618, 'ABRASIVE SECTOR CR140 GR.80 M', '839', 'IMPORT', 1, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (619, 'ABRASIVE SECTOR CR140 GR.120 M', '840', 'IMPORT', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (620, 'TANG.DIAM.QUASAR L.140 F13 GR.100 D PCH', '841', 'IMPORT', 5, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (621, 'TANG.DIAM.QUASAR L.140 F13 GR.120 D PCH', '842', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (622, 'TANG.DIAM.QUASAR L.140 F13 GR.220 D PCH', '843', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (623, 'TANG.DIAM.QUASAR L.140 F13 GR.320 D PCH', '844', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (624, 'TANG.DIAM.QUASAR L.140 F14 GR.400 T PCH', '845', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (625, 'TANG.DIAM.QUASAR L.140 F14 GR.600 PCR', '846', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (626, 'TANG.DIAM.QUASAR L.140 F14 GR.800 PCR', '847', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (627, 'TANG.DIAM.QUASAR L.140 F14 GR.1200 PCR', '848', 'IMPORT', 4, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (628, 'POLISHING SECTOR 140 LUX GRANITE KA3 F3', '849', 'IMPORT', 6, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (629, 'GUMILEX SECTOR 140 SL2 GR.180 SIC + DIAMANT', '850', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (630, 'GUMILEX SECTOR 140 SL2 GR.220 SIC + DIAMANT', '851', 'IMPORT', 24, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (631, 'TANG.DIAM.QUASAR L.140 F9 GR.120 CLR/R', '852', 'IMPORT', 2, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (632, 'TANG.DIAM.QUASAR L.140 F9 GR.240 CLR/R', '853', 'IMPORT', 1, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (633, 'GREY @1Kg (MTPL)', NULL, 'LOKAL', 1, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (634, 'CLASICAL YELLOW@1Kg (COKLAT) (MTPL)', NULL, 'LOKAL', 5, 1, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:23:29');
INSERT INTO `tb_stoks` VALUES (635, 'GOLDEN YELLOW @1Kg (MTPL)', NULL, 'LOKAL', 3, 1, 0, 'P', '2020-02-07 16:51:32', '2020-06-18 15:34:49');
INSERT INTO `tb_stoks` VALUES (636, 'SWEET RED (MERAH) @1Kg (MTPL)', NULL, 'LOKAL', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (637, 'SWEET GREEN (HIJAU)1Kg (MTPL)', NULL, 'LOKAL', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (638, 'HITAM @1Kg (MTPL)', NULL, 'LOKAL', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-18 15:34:40');
INSERT INTO `tb_stoks` VALUES (639, 'SUPER WHITE@1Kg (MTPL)', NULL, 'LOKAL', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:24:23');
INSERT INTO `tb_stoks` VALUES (640, 'COFFE BROWN @1Kg (MTPL)', NULL, 'LOKAL', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 10:55:29');
INSERT INTO `tb_stoks` VALUES (641, 'BEIGE  @40 Kg 3 TT (MTPL)', NULL, 'LOKAL', 35, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (642, 'BEIGE 278 @30 Kg  (MTPL)', NULL, 'LOKAL', 28, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (643, 'BEIGE 279  (MTPL)', NULL, 'LOKAL', 18, 7, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (644, 'CS MAT 220 x 1040 TAIWAN @30KG', NULL, 'LOKAL', 17, 3, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 14:46:44');
INSERT INTO `tb_stoks` VALUES (645, 'DISC MARBLE 18\" (DMW)', NULL, 'LOKAL', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-08 10:50:21');
INSERT INTO `tb_stoks` VALUES (646, 'DISC GRANIT 18\" (DMW)', NULL, 'LOKAL', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-11 17:04:52');
INSERT INTO `tb_stoks` VALUES (647, 'DISC MARBLE 16\" (DMW)', NULL, 'LOKAL', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (648, 'CUTTING DISC Ø350x40x33 TYPE FDF. 60/50 S2.60', NULL, 'LOKAL', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (649, 'Cutting Disc Granite Ø450x40x46 FD F.60/50 HF37-060 ', NULL, 'LOKAL', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (650, 'Cutting Disc Granite Ø350x40x3 FD F.60/50 HF37-060', NULL, 'LOKAL', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (651, 'FIBER GLASS NET 1*9 M 400gr', NULL, 'LOKAL', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (652, 'FIBER NET 1,6*300*75gr', NULL, 'LOKAL', 0, 3, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (653, 'FIBER NET 1,6*300*120', NULL, 'LOKAL', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (654, 'FIBER NET 1,8*300*120', NULL, 'LOKAL', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (655, 'SPANSET IKAT/KOTREK L 50MM 4M 5000KG', NULL, 'LOKAL', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (656, 'SPLINDEX ABRASIVE 240 HONED (ERACITRA)', NULL, 'LOKAL', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (657, 'SARUNG TANGAN KAIN', NULL, 'UMUM', 371, 21, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:03:40');
INSERT INTO `tb_stoks` VALUES (658, 'SARUNG TANGAN KARET', NULL, 'UMUM', 50, 21, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 10:58:21');
INSERT INTO `tb_stoks` VALUES (659, 'MASKER KAIN', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-24 15:22:39');
INSERT INTO `tb_stoks` VALUES (660, 'MASKER (U/ Reinfos)', NULL, 'UMUM', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-09 14:14:47');
INSERT INTO `tb_stoks` VALUES (661, 'MANSET', NULL, 'UMUM', 8, 22, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 10:58:36');
INSERT INTO `tb_stoks` VALUES (662, 'GELAS AQUA', NULL, 'UMUM', 569, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:13:57');
INSERT INTO `tb_stoks` VALUES (663, 'GELAS UKUR 1 LT', NULL, 'UMUM', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 10:55:31');
INSERT INTO `tb_stoks` VALUES (664, 'GELAS UKUR 2 LT', NULL, 'UMUM', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:59:17');
INSERT INTO `tb_stoks` VALUES (665, 'LEM EPOTEC @50', NULL, 'UMUM', 15, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:26:00');
INSERT INTO `tb_stoks` VALUES (666, 'CUTTER @60', NULL, 'UMUM', 31, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:26:59');
INSERT INTO `tb_stoks` VALUES (667, 'CELEMEK / APRON', NULL, 'UMUM', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:16:29');
INSERT INTO `tb_stoks` VALUES (668, 'LAKBAN BENING @72', NULL, 'UMUM', 26, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:30:58');
INSERT INTO `tb_stoks` VALUES (669, 'LAKBAN KERTAS @96', NULL, 'UMUM', 29, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:26:09');
INSERT INTO `tb_stoks` VALUES (670, 'KAPE PLASTIK', NULL, 'UMUM', 19, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:06:11');
INSERT INTO `tb_stoks` VALUES (671, 'KAPE BESI (BESAR)3\"', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-16 10:40:33');
INSERT INTO `tb_stoks` VALUES (672, 'KAPE BESI (KECIL) 2 1/2\"', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:41:18');
INSERT INTO `tb_stoks` VALUES (673, 'SIKAT KAWAT', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (674, 'KACA MATA SAFETY', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-06 14:55:08');
INSERT INTO `tb_stoks` VALUES (675, 'PLASTIK SAMPAH', NULL, 'UMUM', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:04:33');
INSERT INTO `tb_stoks` VALUES (676, 'PLASTIK ROLL', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:42:06');
INSERT INTO `tb_stoks` VALUES (677, 'BULU ROLL EPOXY (ROLL SET)', NULL, 'UMUM', 179, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:03:51');
INSERT INTO `tb_stoks` VALUES (678, 'GAGANG BULU ROL', NULL, 'UMUM', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:02:02');
INSERT INTO `tb_stoks` VALUES (679, 'ROLL BULU KECIL', NULL, 'UMUM', 21, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:01:09');
INSERT INTO `tb_stoks` VALUES (680, 'SUSU', NULL, 'UMUM', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 10:23:14');
INSERT INTO `tb_stoks` VALUES (681, 'KEMOCENG', NULL, 'UMUM', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:23:43');
INSERT INTO `tb_stoks` VALUES (682, 'PENGKI', NULL, 'UMUM', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:41:39');
INSERT INTO `tb_stoks` VALUES (683, 'SAPU', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:41:28');
INSERT INTO `tb_stoks` VALUES (684, 'TRAKEL', NULL, 'UMUM', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:41:48');
INSERT INTO `tb_stoks` VALUES (685, 'KAIN PEL', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 15:11:00');
INSERT INTO `tb_stoks` VALUES (686, 'KAIN LOBY (Besar)', NULL, 'UMUM', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-23 11:16:24');
INSERT INTO `tb_stoks` VALUES (687, 'GAGANG KAIN LOBBY ', NULL, 'UMUM', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-11 15:42:17');
INSERT INTO `tb_stoks` VALUES (688, 'MINYAK LOBY', NULL, 'UMUM', 0, 11, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 16:05:37');
INSERT INTO `tb_stoks` VALUES (689, 'BOTOL SPRAY SEDANG', NULL, 'UMUM', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:43:34');
INSERT INTO `tb_stoks` VALUES (690, 'SEALANT BARCODE', NULL, 'UMUM', 25, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:12:34');
INSERT INTO `tb_stoks` VALUES (691, 'AMPLAS SUSUN', NULL, 'UMUM', 23, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:28:12');
INSERT INTO `tb_stoks` VALUES (692, 'DIAMOND CUP GRINDING WHEEL', NULL, 'UMUM', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-30 09:34:00');
INSERT INTO `tb_stoks` VALUES (693, 'SPANSET 5 TON 9M', NULL, 'UMUM', 2, 14, 0, 'P', '2020-02-07 16:51:32', '2020-06-16 10:20:44');
INSERT INTO `tb_stoks` VALUES (694, 'KUAS 1\"', NULL, 'UMUM', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-18 14:50:31');
INSERT INTO `tb_stoks` VALUES (695, 'KUAS 2\"', NULL, 'UMUM', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-06 11:13:53');
INSERT INTO `tb_stoks` VALUES (696, 'KUAS 4\"', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 16:25:29');
INSERT INTO `tb_stoks` VALUES (697, 'GR. 24 SC 379 Gerinda besar', NULL, 'UMUM', 75, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (698, 'NIPON RESIBON CORPORATION/DIAMOND cutter', NULL, 'UMUM', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 15:59:25');
INSERT INTO `tb_stoks` VALUES (699, 'BLADE RIM TYPE 114MM SEGA', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (700, 'DERIGEN 1LT', NULL, 'UMUM', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 12:00:03');
INSERT INTO `tb_stoks` VALUES (701, 'DERIGEN 2LT', NULL, 'UMUM', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-22 11:59:41');
INSERT INTO `tb_stoks` VALUES (702, 'DERIGEN 5LT', NULL, 'UMUM', 16, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:05:44');
INSERT INTO `tb_stoks` VALUES (703, 'DERIGEN 10LT', NULL, 'UMUM', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:05:32');
INSERT INTO `tb_stoks` VALUES (704, 'DERIGEN 20LT', NULL, 'UMUM', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 15:36:04');
INSERT INTO `tb_stoks` VALUES (705, 'FLOKULAN (NALPREME NP 8280 25KG)', NULL, 'UMUM', 0, 18, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (706, 'FLOKULAN C372 25KG', NULL, 'UMUM', 11, 18, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:18:17');
INSERT INTO `tb_stoks` VALUES (707, 'COMPOUND', NULL, 'UMUM', 14, 18, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 10:57:00');
INSERT INTO `tb_stoks` VALUES (708, 'AEROSIL (wacker hdk N.20 @10kg)', NULL, 'UMUM', 11, 18, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:05:05');
INSERT INTO `tb_stoks` VALUES (709, 'ACETON  (Thiner frp @160kg)', NULL, 'UMUM', 22, 7, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 11:03:59');
INSERT INTO `tb_stoks` VALUES (710, 'COVER HOLLOW', NULL, 'UMUM', 76, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-05 12:02:01');
INSERT INTO `tb_stoks` VALUES (711, 'PASAK PLASTIK', NULL, 'UMUM', 780, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-07 15:47:53');
INSERT INTO `tb_stoks` VALUES (712, 'SPON PUTIH', NULL, 'UMUM', 6, 23, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 11:57:40');
INSERT INTO `tb_stoks` VALUES (713, 'DISPOSABLE SYRINGE/ SUNTIKAN', NULL, 'UMUM', 11, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (714, 'BAJU LAB (CAMICE) SMOCK', NULL, 'UMUM', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (715, 'FTALIT BANANA YELLOW KF-444 20KG', NULL, 'UMUM', 4, 24, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (716, 'FTALIT GREY KF-38 20KG', NULL, 'UMUM', 2, 24, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 13:44:27');
INSERT INTO `tb_stoks` VALUES (717, 'BILIMA SPONGE 820', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (718, 'BILIMA SPONGE 120', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (719, 'BILIMA SPONGE 1000', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (720, 'BILIMA SPONGE 60', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (721, 'BILIMA SPONGE 600', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (722, 'DIAMOND PAD (Hana pad ) 50', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (723, 'DIAMOND PAD 1000', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (724, 'DIAMOND PAD 150', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (725, 'DIAMOND PAD 2000', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (726, 'DIAMOND PAD 3000', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (727, 'DIAMOND PAD 500', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (728, 'DIAMOND PAD 300', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (729, 'YUKALAC', NULL, 'UMUM', 4, 25, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:12:22');
INSERT INTO `tb_stoks` VALUES (730, 'MEPOX', NULL, 'UMUM', 10, 26, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:12:13');
INSERT INTO `tb_stoks` VALUES (731, 'PYLOX BLUE', NULL, 'UMUM', 21, 6, 0, 'P', '2020-02-07 16:51:32', '2020-06-24 14:00:11');
INSERT INTO `tb_stoks` VALUES (732, 'PYLOX BLACK', NULL, 'UMUM', 13, 6, 0, 'P', '2020-02-07 16:51:32', '2020-07-10 10:14:43');
INSERT INTO `tb_stoks` VALUES (733, 'PLASTIK COR', NULL, 'UMUM', 40, 3, 0, 'P', '2020-02-07 16:51:32', '2020-07-03 14:08:52');
INSERT INTO `tb_stoks` VALUES (734, 'HELM SAFETY', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (735, 'EAR PLUG', NULL, 'UMUM', 51, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-04 14:12:14');
INSERT INTO `tb_stoks` VALUES (736, 'SERAGAM BIRU UKURAN M', NULL, 'UMUM', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (737, 'SERAGAM BIRU KARYAWAN UKURAN L', NULL, 'UMUM', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 13:33:14');
INSERT INTO `tb_stoks` VALUES (738, 'SERAGAM BIRU KARYAWAN UKURAN XL', NULL, 'UMUM', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (739, 'SERAGAM BIRU KARYAWAN UKURAN XXL', NULL, 'UMUM', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (740, 'SERAGAM BIRU HARIAN UKURAN L', NULL, 'UMUM', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-18 09:51:49');
INSERT INTO `tb_stoks` VALUES (741, 'SERAGAM BIRU HARIAN UKURAN XL', NULL, 'UMUM', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (742, 'FRESA A CANDELA SALDOBRASATA 1A1W BS 16X45 A=1/2 GAS', 'ADI-146', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (743, 'VACUUM BRAZED FINGER BIT DIAM 16X45 MM 1/2\" GAS FITTING ', 'ADI-808', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-05 15:45:49');
INSERT INTO `tb_stoks` VALUES (744, 'CONICAL POINT DIAM 16X35 MM R=2.5 1/2\" GAS', 'ADI-809', 'SPAREPART', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (745, 'FRESA  BASSORILIEVI D.12X50 A=1/2\" GAS', 'ADI-147', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-04 14:35:17');
INSERT INTO `tb_stoks` VALUES (746, 'FITTING 1/2\" GAS-SHANK 10MM', 'ADI-810', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (747, 'FRESA IN WIDIA PER SCOLPITURA D.20X40 A=1/2 GAS R.55 ', 'ADI-149', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (748, 'DISCO A SETTORI D.450X3.6X10 FORO 90 GRANITO', 'ADI-150', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (749, 'STEBBING SHEEL \"GRACATA\" DIAM. 91X30X7 MM BORE 50mm ', 'ADI-151', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (750, 'DISC D.450X4,0X6,5 f=90z=32 nc 700 FOR MARBLE ', 'ADI-530', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (751, 'DISC D,500X4,2X6,5 HOLE 60 MARBLE ', 'ADI-531', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (752, 'DISC 1 AIR D.500X4,2X6,5 HOLE 120 Z36 SW MARBLE', 'Tools Cnc-532', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-12 11:35:06');
INSERT INTO `tb_stoks` VALUES (753, 'ELECTROPLATED ROUTER DIAM 6X15X60 SHANK 6 ', 'ADI-811', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (754, 'ELECTROPLATED ROUTER BIT DIAM 16.7X25X55 MM SHANK 6MM', 'ADI-812', 'SPAREPART', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (755, 'ELECTROPLATED ROUTER DIAM 3X12-12\" SHANK 3', 'ADI-813', 'SPAREPART', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (756, 'ELECTROPLATED ROUTER DIAM 5X12 SHANK 3', 'ADI-814', 'SPAREPART', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (757, 'ELECTROPLATED ROUTER DIAM 5X12X60 MM SHANK 60MM', 'ADI-815', 'SPAREPART', 8, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (758, 'ENGRAVING TOOLS DIAM 3X12 SHANK 3MM', 'ADI-816', 'SPAREPART', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (759, 'MAINTENANCE KIT BLOW DOWN VALVE', 'FLOW-576', 'SPAREPART', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (760, 'MAINTENANCE KIT CHECK VALVE', 'FLOW-577', 'SPAREPART', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (761, 'SEAL ASSY CARTRIDGE 87 KSI PH', 'FLOW-578', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (762, 'NUT NOZ BODY DWJ SST', 'FLOW-579', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (763, 'SHIELD SPRAY XD PURYEL', 'FLOW-580', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (764, 'CAP VINYL BLK 1/4 \"', 'FLOW-582', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (765, 'MIXING TUBE/NOZZLE', 'FLOW-583', 'SPAREPART', 7, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 10:43:33');
INSERT INTO `tb_stoks` VALUES (766, 'SPACER MIXING TUBE', 'FLOW-817', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (767, 'ORIFICE (FLOW)/MIXING CHUMBER', 'FLOW-585', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-15 10:34:52');
INSERT INTO `tb_stoks` VALUES (768, 'MIXING CHUMBER ASSY', 'FLOW-818', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (769, 'SWIVEL ASSY', 'FLOW-819', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (770, 'COLLET PRECISION NOZ BODY', '-820', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (771, 'ADAPTER 90 DEG ON/OFF VLV CU D 1902', 'Sparepart Flow-589', 'SPAREPART', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (772, 'SWIFEL ASSY SGL AXIS 10D F0405', 'Sparepart Flow-590', 'SPAREPART', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (773, 'FILTER 5 MICRON', '-698', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (774, 'SWIFEL ASSY DBL AXIS 90D,87 KS', 'Sparepart Flow-591', 'SPAREPART', 0, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (775, 'CONICAL POINT DIAM 12 X 28 MM', 'WIDIA-699', 'SPAREPART', 10, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (776, 'SEAL FOR HIDRAULIC CILINDER PROMETEC', 'PROMETEC-821', 'SPAREPART', 10, 27, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (777, 'KIT GUARNIZONI HP CP022100/22', 'INTERMAC-773', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (778, 'UGELLO ROCTEC 100, 7, 14X1,02X76,2/NOZZLE', 'INTERMAC-774', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-04 10:16:26');
INSERT INTO `tb_stoks` VALUES (779, 'ORIFICE G-009519-10', 'INTERMAC-775', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-04 10:16:37');
INSERT INTO `tb_stoks` VALUES (780, 'VALVE SEAT', 'INTERMAC-776', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (781, 'BALL DIA. 61', 'INTERMAC-777', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (782, 'SPRING XF97/220 ', 'INTERMAC-778', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (783, 'SUPPORT RING/ANELLO', 'INTERMAC-779', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (784, 'GR RICAMBI VALVOLA DI ASPIRAZIONE', 'INTERMAC-935', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (785, 'GR RICAMBI VALVOLA DI MADANTA', 'INTERMAC-936', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (786, 'FRONT/REAR HYDRAULIC TIE RODS FOR 15MM (GS 80) ', 'MARCHETTI-862', 'SPAREPART', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (787, 'FRONT/REAR HYDRAULIC TIE RODS FOR 20MM (GS 80)', 'MARCHETTI-863', 'SPAREPART', 1, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (788, 'FRONT/REAR HYDRAULIC TIE RODS FOR 15 MM (GS 50)', 'MARCHETTI-864', 'SPAREPART', 0, 1, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (789, 'SPACER THICKNESS 23 MM', 'MARCHETTI-865', 'SPAREPART', 178, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-04 10:20:53');
INSERT INTO `tb_stoks` VALUES (790, 'SPACER THICKNESS 15 MM (GS 50)', 'MARCHETTI-866', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-05-04 10:21:01');
INSERT INTO `tb_stoks` VALUES (791, 'ULTRAVIOLET LAMP', 'SIMEC-867', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-11 13:47:14');
INSERT INTO `tb_stoks` VALUES (792, 'FIXED SENSOR SUPPORT', 'SIMEC-868', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (793, 'CABLE FOR REED SENS', 'SIMEC-869', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (794, '2 POLES REED SENSOR', 'SIMEC-870', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (795, 'CROWN GEAR Z=42 M=1,5', 'SIMEC-871', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (796, 'PARABOLA SUPPORT', 'SIMEC-872', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (797, '9828271071 LAMP SUPPORT', 'SIMEC-873', 'SPAREPART', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (798, '9828722020 LAMP SUPPORT', 'SIMEC-874', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (799, 'LAMP SUPPORT CONTROLS SIDE', 'SIMEC-875', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (800, 'POWER SUPPLY MODULE 30W VAC IC693PWR330', 'SIMEC-876', 'SPAREPART', 2, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (801, 'FAST COUNTER MODULE IC693APU300', 'SIMEC-877', 'SPAREPART', 3, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (802, '16 INPUT MODULE 24 VCC IC693MDL645', 'SIMEC-878', 'SPAREPART', 2, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (803, '16 OUTPUT MODULE 24 VCC IC693MDL740', 'SIMEC-879', 'SPAREPART', 2, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (804, 'ALUMUNIUM HELICAL JOINT FOR ENCODER G25 A10', 'SIMEC-880', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (805, 'GEAR BOX Z 24 AS M1', 'SIMEC-881', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (806, 'SUPPORTO PIATTO PORTOMOLE H=40', 'SIMEC-882', 'SPAREPART', 9, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (807, 'FILTER SCREEN WITHOUT HOLE FB800 T45', 'FRACCAROLI-883', 'SPAREPART', 21, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (808, 'UNDER FILTER SCREEN WITHOUT HOLE FB800', 'FRACCAROLI-884', 'SPAREPART', 10, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (809, 'FILTER SCREEN WITH HOLE AND COLLAR FB800 T45', 'FRACCAROLI-885', 'SPAREPART', 43, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 15:37:00');
INSERT INTO `tb_stoks` VALUES (810, 'UNDER FILTER SCREEN WITH HOLE FB800', 'FRACCAROLI-886', 'SPAREPART', 51, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 15:37:24');
INSERT INTO `tb_stoks` VALUES (811, 'FRONT PLATE T45', 'FRACCAROLI-887', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (812, 'CENTRAL PLATE T45', 'FRACCAROLI-888', 'SPAREPART', 13, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (813, 'BLIND PLATE T45', 'FRACCAROLI-889', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (814, 'PISTON 15841340090', 'FRACCAROLI-890', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (815, 'VALVE CYLINDER 15841340081', 'FRACCAROLI-891', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (816, 'PIPE GASKET (RUBBER) 15640040032', 'FRACCAROLI-892', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (817, 'PIPE GASKET ATTACHMENT BRACKET 15841340052', 'FRACCAROLI-893', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (818, 'HALF CASING 41340070', 'FRACCAROLI-894', 'SPAREPART', 2, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (819, 'KIT MANUTENZIONE SERIE \"K\"', 'FRACCAROLI-895', 'SPAREPART', 1, 14, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 12:03:10');
INSERT INTO `tb_stoks` VALUES (820, '015084-1 MAINTENANCE KIT HYPERJET', 'FLOW-896', 'SPAREPART', 2, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (821, '710867-1 RETAINER COLLAR ON/OF VLV 1/8 OD', 'FLOW-897', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (822, '044866-1 ADAPTER 90 DEG ON/OF VLV CUTTING HD', 'FLOW-898', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (823, 'A-11275 SEAL ROD SPR LOADED 7/8 ID 1 1/8 OD', 'FLOW-899', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (824, '020080-1 BISCUIT 87 KSI PH2 INTN 87 KSI', 'FLOW-900', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (825, '015093-1 MAINTENANCE KIT SWVL 87 KSI 1/4 IN', 'FLOW-901', 'SPAREPART', 1, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (826, '014884-1 MAINTENANCE KIT CHK VLV INTN 87 KSI', 'FLOW-902', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (827, '014660-1 VALVE ASSY ON/OF LOW PROFILE 87 KSI', 'FLOW-903', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-17 15:22:24');
INSERT INTO `tb_stoks` VALUES (828, '010276-1 SEAL SPACER 1 IN ID ALUM BRZ', 'FLOW-904', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (829, 'A-0264-112 RETAINING RING INT STL BLK POSPHATE', 'FLOW-905', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (830, 'GASKET CVR PUR 3/4 IN', 'FLOW-906', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (831, '014988-1 SPARES KIT SEAL ON/OFF VLV', 'FLOW-907', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (832, 'A-24899-1 AMPLIFIER SERVO SGL 1PH 230V 45KW 2A', 'FLOW-908', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (833, 'A-24900-1 CIRCUIT BOARD INTERFACE', 'FLOW-909', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (834, 'A-24904-1 CIRCUIT BOARD INTERFACE ENC BISS', 'FLOW-910', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (835, 'A-24897-1 MOTOR CONTROLLER DUAL SERVO', 'FLOW-911', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (836, 'A-22030-2 PUMP CLS SOUPLED 2630 PSI 32.8 GPM', 'FLOW-912', 'SPAREPART', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (837, 'A-22030-3 PUMP GEAR 200 PSI 3000 RPM', 'FLOW-913', 'SPAREPART', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (838, 'PLUG POP UP URETHANE', 'FLOW-914', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (839, '0811040MS CUP IN SILICON WITH MODIFIED SUPPORT', 'VUOTOTECNICA-915', 'SPAREPART', 18, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (840, '0815040MN CUP IN NATURAL PARA RUBBER WITH MODIFIED SUPPORT 9MM', 'VUOTOTECNICA-916', 'SPAREPART', 20, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (841, 'FOAM RUBBER FOR OCTOPUS 160*1400 30MM', 'VUOTOTECNICA-917', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:33:30');
INSERT INTO `tb_stoks` VALUES (842, 'FOAM RUBBER FOR OCTOPUS 200*1200 30MM', 'VUOTOTECNICA-918', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (843, 'SET OF SEALS AND DISC FOR VACUM GENERATION 00KIT PVP 100M', 'VUOTOTECNICA-919', 'SPAREPART', 10, 14, 0, 'P', '2020-02-07 16:51:32', '2020-07-08 15:34:09');
INSERT INTO `tb_stoks` VALUES (844, 'BOCCOLA 316 M06*20 + BASE T316 CIECA', 'SPECIALINSERT-920', 'SPAREPART', 199, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (845, 'KEEP-NUT A FILO M6 H8.5 IX', 'SPECIALINSERT-921', 'SPAREPART', 952, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (846, 'KEEP-NUT A FILO M6 H15 IX', 'SPECIALINSERT-922', 'SPAREPART', 972, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (847, 'TKN 12-IM_S', 'SPECIALINSERT-923', 'SPAREPART', 1, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (848, 'KIT NEXOIL 2CQ1001439', 'SPECIALINSERT-924', 'SPAREPART', 26, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (849, 'PORTAVENTOSA VALVE AUTOESCLUDENTE C.0699', 'BRETON-925', 'SPAREPART', 12, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (850, 'MODULE AUSIL 16A 400W', 'BRETON-926', 'SPAREPART', 0, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (851, 'HEAD (POLISHING)', 'BRETON-937', 'SPAREPART', 0, 15, 0, 'P', '2020-02-07 16:51:32', '2020-06-06 11:47:29');
INSERT INTO `tb_stoks` VALUES (852, 'KIT OF SEAL FOR HIDRAULIC CILINDER Ø100/Ø60', 'PROMETEC-927', 'SPAREPART', 10, 14, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (853, 'CPU MODULE DVP60ES200R', '-928', 'SPAREPART', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (854, 'OPERATE PANEL OP325A-S', '-929', 'SPAREPART', 1, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (855, 'COMANDO MACCHINA FUTURA', 'KLINDEX-930', 'SPAREPART', 0, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (856, 'COMANDO MACCHINA KROMA 4HP', 'KLINDEX-931', 'SPAREPART', 0, 15, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (857, 'WHEEL S17UNK-KR DIAM 150/40MM', 'KLINDEX-932', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (858, 'ANTI TRACK WHEEL DIAM 125', 'KLINDEX-933', 'SPAREPART', 4, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (859, 'RUOTA LEV-RTK80-TIMB ANTITRACCIA GRIGIA TS D200/5', 'KLINDEX-934', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 15:18:12');
INSERT INTO `tb_stoks` VALUES (860, 'CUSCINETTO 61926 RS', 'KLINDEX-938', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (861, 'CUSCINETTO 16024 ISB X EXP', 'KLINDEX-939', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (862, 'ELASTIC TRAMISSION EXP/TIG/K800MAX DIAM 80 190E', 'KLINDEX-940', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-29 15:17:28');
INSERT INTO `tb_stoks` VALUES (863, 'KIT CARELLO MOTORIZZATO EXP650/750 REGOLABILE', 'KLINDEX-941', 'SPAREPART', 3, 2, 0, 'P', '2020-02-07 16:51:32', '2020-04-29 15:17:41');
INSERT INTO `tb_stoks` VALUES (864, 'BALANCING CRANE 150X80X42 5000T', 'ALIOTO-942', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (865, 'DRAGO GR2000', 'ROYAL-943', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-03-30 12:06:38');
INSERT INTO `tb_stoks` VALUES (866, '500-15-0100TP INSR-CBD 295X0.030\"X3.00\" PREMIUM GRADE NEW T', 'TECHNI-974', 'SPAREPART', 14, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-29 10:40:49');
INSERT INTO `tb_stoks` VALUES (867, 'CSC-008TP SPLASH SHIELD 7MM HOLE WHITE', 'TECHNI-975', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (868, 'CSC-012TP SPLASH SHIELD TECH-HEAD', 'TECHNI-976', 'SPAREPART', 5, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (869, 'CUTTING BLADES MARBLE 4,5X40X7 (ITALDIAMANT)', 'ITALDIAMANT-822', 'SPAREPART', 6, 2, 0, 'P', '2020-02-07 16:51:32', '2020-06-10 11:50:46');
INSERT INTO `tb_stoks` VALUES (870, 'CUTTING BLADES GRANITE 3,6X40X10 (ITALDIAMANT)', 'ITALDIAMANT-823', 'SPAREPART', 0, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-24 11:06:50');
INSERT INTO `tb_stoks` VALUES (871, 'CUTTING BLADES MARBLE 4,2X40X7 (ROYAL)', 'ROYAL-973', 'SPAREPART', 2, 2, 0, 'P', '2020-02-07 16:51:32', '2020-02-07 16:51:32');
INSERT INTO `tb_stoks` VALUES (872, '1157-7202 BLOCK', NULL, 'BRETON CNC', 2, 2, 0, 'P', '2020-02-12 15:36:23', '2020-02-12 15:58:04');
INSERT INTO `tb_stoks` VALUES (873, '1157-7203 COUNTERACTING PART', NULL, 'BRETON CNC', 2, 2, 0, 'P', '2020-02-12 15:36:58', '2020-02-12 15:58:11');
INSERT INTO `tb_stoks` VALUES (874, '1156-7234 CENTRING DEVICE', NULL, 'BRETON CNC', 2, 2, 0, 'P', '2020-02-12 15:38:24', '2020-02-12 15:57:53');
INSERT INTO `tb_stoks` VALUES (875, '11328TP ON/OFF & BLEED DOWN', NULL, 'TECHNI', 1, 2, 0, 'P', '2020-02-12 15:40:16', '2020-02-12 15:59:02');
INSERT INTO `tb_stoks` VALUES (876, 'AP-6739TP VALVE SLEEVE 32MM NBR', NULL, 'TECHNI', 1, 2, 0, 'P', '2020-02-12 15:41:11', '2020-02-12 15:59:19');
INSERT INTO `tb_stoks` VALUES (877, 'SP1060TP HP SEAL ASSY 17.5MM', NULL, 'TECHNI', 6, 2, 0, 'P', '2020-02-12 15:42:08', '2020-03-30 11:40:53');
INSERT INTO `tb_stoks` VALUES (878, '500-12-0040TP COMP SPRING SS 0.60X10MMIDX6MM', NULL, 'TECHNI', 5, 2, 0, 'P', '2020-02-12 15:43:03', '2020-03-30 11:43:13');
INSERT INTO `tb_stoks` VALUES (879, '500-20-0110TP OUTLET POPPET KIT FL', NULL, 'TECHNI', 6, 2, 0, 'P', '2020-02-12 15:43:43', '2020-03-30 11:43:46');
INSERT INTO `tb_stoks` VALUES (880, 'SP-73-2TP CHECK VALVE POPPET', NULL, 'TECHNI', 6, 2, 0, 'P', '2020-02-12 15:44:41', '2020-03-30 11:42:27');
INSERT INTO `tb_stoks` VALUES (881, '500-5-0042 O RING', NULL, 'TECHNI', 10, 2, 0, 'P', '2020-02-12 15:45:56', '2020-03-30 11:44:20');
INSERT INTO `tb_stoks` VALUES (882, '46MH2072 HIGH PRESSURE VALVE', NULL, 'MAEMA', 0, 2, 0, 'P', '2020-02-13 11:31:44', '2020-04-03 10:11:59');
INSERT INTO `tb_stoks` VALUES (883, '102GR001 SPECIAL GREASE FOR JOINT', NULL, 'MAEMA', 0, 2, 0, 'P', '2020-02-13 11:32:15', '2020-04-03 10:12:09');
INSERT INTO `tb_stoks` VALUES (884, '102GU005 SEALS FOR EXCHANGE VALVE', NULL, 'MAEMA', 0, 2, 0, 'P', '2020-02-13 11:32:54', '2020-04-03 10:12:59');
INSERT INTO `tb_stoks` VALUES (885, '2GR002 MANUAL PUMP FOR GREASE', NULL, 'MAEMA', 0, 2, 0, 'P', '2020-02-13 11:33:23', '2020-04-03 10:13:12');
INSERT INTO `tb_stoks` VALUES (886, 'KARET VALVE ABRASIVE', NULL, 'TECHNI LOKAL', 8, 2, 0, 'P', '2020-02-19 15:13:38', '2020-03-30 15:33:23');
INSERT INTO `tb_stoks` VALUES (887, 'WIRE FOR SIMEC GRANITE BEADS DIAM.5,3MM,37 BEADS/MT LENGTH CM 2450 (ROYAL)', NULL, 'IMPORT', 0, 17, 0, 'P', '2020-03-02 16:00:02', '2020-04-14 14:52:00');
INSERT INTO `tb_stoks` VALUES (888, 'GMA GARNET 80 MESH @2000KG (MESIN TECHNI)', '1009', 'IMPORT', 20000, 7, 0, 'P', '2020-03-04 11:13:28', '2020-04-21 11:13:17');
INSERT INTO `tb_stoks` VALUES (889, 'MASKER KAIN HITAM', NULL, 'LOKAL', 13, 2, 0, 'P', '2020-03-09 15:59:29', '2020-04-04 16:15:23');
INSERT INTO `tb_stoks` VALUES (890, 'SP1121TP SEAL KIT - GUIDE BUSH SP1120', 'IMPORT', 'TECHNI', 2, 2, 0, 'P', '2020-03-30 11:41:49', '2020-03-30 11:41:49');
INSERT INTO `tb_stoks` VALUES (891, '500-19-0057STP OIL FILTER MOISTURE 19M LE W/STICKER', 'IMPORT', 'TECHNI', 1, 2, 0, 'P', '2020-03-30 11:45:19', '2020-03-30 11:45:19');
INSERT INTO `tb_stoks` VALUES (892, '500-19-0011TP ELMNT19,5\' 10 MIC', 'IMPORT', 'TECHNI', 1, 2, 0, 'P', '2020-03-30 11:46:04', '2020-03-30 11:46:04');
INSERT INTO `tb_stoks` VALUES (893, 'STONE KIT ANTI-ACID PRIMER KG 1', '1014', 'IMPORT', 23, 5, 0, 'P', '2020-03-30 11:47:21', '2020-04-21 11:12:23');
INSERT INTO `tb_stoks` VALUES (894, 'STONE KIT ANTI-ACID PART A KG 1', '1015', 'IMPORT', 154, 5, 0, 'P', '2020-03-30 11:47:53', '2020-05-02 10:39:43');
INSERT INTO `tb_stoks` VALUES (895, 'STONE KIT ANTI-ACID PART B', '1016', 'IMPORT', 154, 10, 0, 'P', '2020-03-30 11:48:25', '2020-05-02 10:40:07');
INSERT INTO `tb_stoks` VALUES (896, 'A-24937-30 BLOCK LINEAR RAIL', 'IMPORT', 'FLOW', 2, 2, 0, 'P', '2020-03-30 11:49:33', '2020-03-30 11:49:33');
INSERT INTO `tb_stoks` VALUES (897, 'WIRE FOR BRETON BEADS DIAM.6,3MM,37 BEADS/MT LENGTH CM 2033 (ROYAL)', '1029', 'IMPORT', 70, 17, 0, 'P', '2020-03-30 11:53:07', '2020-03-30 11:53:07');
INSERT INTO `tb_stoks` VALUES (898, 'BLADE FOR MARBLE DIAM 450 THICK 3,5 32 SEG 40X4,8X12 F=90+6D10', 'IMPORT', 'ROYAL', 5, 2, 0, 'P', '2020-03-30 11:56:33', '2020-03-30 11:57:04');
INSERT INTO `tb_stoks` VALUES (899, 'BLADE FOR GRANITE DIAM 450 THICK 3,5 32 SEG 40X4,8X12 F=90+6D10', 'IMPORT', 'ROYAL', 4, 2, 0, 'P', '2020-03-30 11:58:32', '2020-04-14 14:53:17');
INSERT INTO `tb_stoks` VALUES (900, 'ROUTER DIAM 10 L35 GRIT 25-30 FOR CUTTING', 'IMPORT', 'ROYAL', 10, 2, 0, 'P', '2020-03-30 12:00:58', '2020-03-30 12:00:58');
INSERT INTO `tb_stoks` VALUES (901, 'ROUTER DIAM 10 L120 + 6 SLOTS FOR SOFT MARBLE', 'IMPORT', 'ROYAL', 10, 2, 0, 'P', '2020-03-30 12:01:29', '2020-03-30 12:01:29');
INSERT INTO `tb_stoks` VALUES (902, 'STUBBING WHEEL 54X25X7 F=14', 'IMPORT', 'ROYAL', 5, 2, 0, 'P', '2020-03-30 12:02:27', '2020-03-30 12:02:27');
INSERT INTO `tb_stoks` VALUES (903, 'STUBBING WHEEL 91X30X7 F=50 3+3', 'IMPORT', 'ROYAL', 5, 2, 0, 'P', '2020-03-30 12:03:04', '2020-03-30 12:03:04');
INSERT INTO `tb_stoks` VALUES (904, 'STUBBING WHEEL 150X25X7 F=50 3+3', 'IMPORT', 'ROYAL', 4, 2, 0, 'P', '2020-03-30 12:03:36', '2020-04-07 15:26:26');
INSERT INTO `tb_stoks` VALUES (905, 'WIDIA DIAM 10 30⁰ + WATER HOLES', 'IMPORT', 'ROYAL', 4, 2, 0, 'P', '2020-03-30 12:04:07', '2020-03-30 12:07:17');
INSERT INTO `tb_stoks` VALUES (906, 'WIDIA DIAM 10 60⁰ + WATER HOLES', 'IMPORT', 'ROYAL', 4, 2, 0, 'P', '2020-03-30 12:04:38', '2020-03-30 12:07:31');
INSERT INTO `tb_stoks` VALUES (907, 'WIDIA DIAM 10 90⁰ + WATER HOLES', 'IMPORT', 'ROYAL', 5, 2, 0, 'P', '2020-03-30 12:05:03', '2020-03-30 12:05:03');
INSERT INTO `tb_stoks` VALUES (908, 'WIDIA DIAM 10 120⁰ + WATER HOLES', 'IMPORT', 'ROYAL', 5, 2, 0, 'P', '2020-03-30 12:05:27', '2020-03-30 12:05:27');
INSERT INTO `tb_stoks` VALUES (909, 'PANEL IN PVC YELLOW 2000X874', 'GMM ', 'IMPORT', 0, 2, 0, 'P', '2020-04-04 16:29:18', '2020-05-04 10:18:57');
INSERT INTO `tb_stoks` VALUES (910, 'GEAR BOX FOR TRASBORDER', 'SIMEC', 'IMPORT', 1, 14, 0, 'P', '2020-04-04 16:31:20', '2020-04-04 16:31:20');
INSERT INTO `tb_stoks` VALUES (911, 'DUST COVER/TIRAI', 'HUACHUANG TRADING', 'IMPORT', 11, 2, 0, 'P', '2020-04-04 16:31:55', '2020-06-05 14:57:33');
INSERT INTO `tb_stoks` VALUES (912, 'STEP MOTOR/SERVO MOTOR', 'HUACHUANG', 'IMPORT', 0, 2, 0, 'P', '2020-04-04 16:32:31', '2020-04-04 16:34:08');
INSERT INTO `tb_stoks` VALUES (913, 'ETHANOL/ALKOHOL 98%', NULL, 'LOKAL', 120, 12, 0, 'P', '2020-04-07 15:22:00', '2020-04-07 15:22:41');
INSERT INTO `tb_stoks` VALUES (914, 'CLEARSTEP 10X1200X2500 (CEL)', NULL, 'IMPORT', 200, 2, 0, 'P', '2020-04-14 15:34:40', '2020-04-14 15:34:40');
INSERT INTO `tb_stoks` VALUES (915, 'CLEARSTEP 10X1520X3020 (CEL)', NULL, 'IMPORT', 196, 2, 0, 'P', '2020-04-14 15:35:08', '2020-04-14 15:35:54');
INSERT INTO `tb_stoks` VALUES (916, 'CELANA BIRU PANJANG', NULL, 'LOKAL', 45, 2, 0, 'P', '2020-04-17 10:17:22', '2020-04-17 10:17:55');
INSERT INTO `tb_stoks` VALUES (917, 'SUPER BLACK DOFF 1KG', NULL, 'LOKAL', 19, 7, 0, 'P', '2020-05-13 14:47:42', '2020-06-05 15:03:48');
INSERT INTO `tb_stoks` VALUES (918, 'BLACK 1KG', NULL, 'LOKAL', 3, 7, 0, 'P', '2020-05-13 14:48:21', '2020-05-13 14:48:21');
INSERT INTO `tb_stoks` VALUES (919, 'NC BLUE OREO 1KG', NULL, 'LOKAL', 4, 7, 0, 'P', '2020-05-13 14:48:52', '2020-05-14 11:22:20');
INSERT INTO `tb_stoks` VALUES (920, 'THINNER CAT 1KG', NULL, 'LOKAL', 0, 7, 0, 'P', '2020-05-13 14:49:13', '2020-05-14 11:22:34');
INSERT INTO `tb_stoks` VALUES (921, 'KR35150029 KIT RIDUTTORE ASSE A PRIMUS', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:04:16', '2020-05-13 16:10:47');
INSERT INTO `tb_stoks` VALUES (922, 'CCCU5050008 SWIVEL 14\'X90\'', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:05:06', '2020-05-13 16:10:28');
INSERT INTO `tb_stoks` VALUES (923, '2701A0639 BELT', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:05:38', '2020-05-14 09:07:07');
INSERT INTO `tb_stoks` VALUES (924, 'FNX4050007 PULLEY', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:06:10', '2020-05-14 09:06:47');
INSERT INTO `tb_stoks` VALUES (925, 'FNX0200321 COVER', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:06:43', '2020-05-13 16:12:11');
INSERT INTO `tb_stoks` VALUES (926, '311027200 O-RING 75.92X1.78/SEALING RING OR 2300', 'INTERMAC', 'IMPORT', 8, 2, 0, 'P', '2020-05-13 16:07:25', '2020-05-14 09:08:00');
INSERT INTO `tb_stoks` VALUES (927, '2018A0279 CONNECTOR', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:07:55', '2020-05-14 09:07:44');
INSERT INTO `tb_stoks` VALUES (928, 'FNZ2100006 BUSHING', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:08:26', '2020-05-14 09:07:20');
INSERT INTO `tb_stoks` VALUES (929, '310601800 DUST COVER DPSM 12247', 'INTERMAC', 'IMPORT', 3, 2, 0, 'P', '2020-05-13 16:08:57', '2020-05-13 16:11:41');
INSERT INTO `tb_stoks` VALUES (930, 'FNAA050012 SHAFT', 'INTERMAC', 'IMPORT', 0, NULL, 0, 'P', '2020-05-13 16:09:37', '2020-05-13 16:11:03');
INSERT INTO `tb_stoks` VALUES (931, 'FGT EPOXY RESIN PART A KG 1000', '1004', 'IMPORT', 2, 5, 0, 'P', '2020-06-06 09:30:02', '2020-06-06 10:13:50');
INSERT INTO `tb_stoks` VALUES (932, 'FGT EPOXY HARDENER PART B 30% KG 1000', '1005', 'IMPORT', 0, 5, 0, 'P', '2020-06-06 09:30:49', '2020-06-06 10:14:24');
INSERT INTO `tb_stoks` VALUES (933, 'FGT STONE ENHANCER KG 1000', '1006', 'IMPORT', 1000, 7, 0, 'P', '2020-06-06 09:31:20', '2020-06-06 09:31:20');
INSERT INTO `tb_stoks` VALUES (934, 'FGT STONE PRESERVATION TREATMENT KG 1000', '1007', 'IMPORT', 1000, 7, 0, 'P', '2020-06-06 09:31:54', '2020-06-06 09:31:54');
INSERT INTO `tb_stoks` VALUES (935, 'FGT STONE SURFACE CLEANER KG 200', '1008', 'IMPORT', 199, 7, 0, 'P', '2020-06-06 09:47:08', '2020-06-08 10:54:23');
INSERT INTO `tb_stoks` VALUES (936, 'FGT STONE STAIN REMOVER KG 200', '1009', 'IMPORT', 200, 7, 0, 'P', '2020-06-06 09:47:43', '2020-06-06 09:47:43');
INSERT INTO `tb_stoks` VALUES (937, 'FGT EPOXY RESIN/F SPECIAL WHITE PART A KG 33', '1010', 'IMPORT', 3, NULL, 0, 'P', '2020-06-06 09:49:06', '2020-06-06 09:49:06');
INSERT INTO `tb_stoks` VALUES (938, 'FGT EPOXY HARDENER SPECIAL WHITE PART B 37% KG 18,5', '1011', 'IMPORT', 2, NULL, 0, 'P', '2020-06-06 09:49:48', '2020-06-06 09:49:48');
INSERT INTO `tb_stoks` VALUES (939, 'FGT EPOXY RESIN/S SPECIAL WHITE PART A KG 33', '1012', 'IMPORT', 3, NULL, 0, 'P', '2020-06-06 09:51:03', '2020-06-06 09:51:03');
INSERT INTO `tb_stoks` VALUES (940, 'FGT EPOXY HARDENER SPECIAL WHITE PART B 40% KG 20', '1013', 'IMPORT', 2, NULL, 0, 'P', '2020-06-06 09:52:39', '2020-06-06 09:52:39');
INSERT INTO `tb_stoks` VALUES (941, 'EPOXY RESIN TEST PART A/1 KG 2', '1014', 'IMPORT', 0, 24, 0, 'P', '2020-06-06 09:53:17', '2020-06-08 10:53:27');
INSERT INTO `tb_stoks` VALUES (942, 'EPOXY HARDENER TEST PART B/35 KG 0,9', '1015', 'IMPORT', 0, 24, 0, 'P', '2020-06-06 09:53:50', '2020-06-08 10:53:43');
INSERT INTO `tb_stoks` VALUES (943, 'EPOXY RESIN TEST PART A/2 KG 2', '1016', 'IMPORT', 0, 24, 0, 'P', '2020-06-06 09:54:34', '2020-06-08 10:51:52');
INSERT INTO `tb_stoks` VALUES (944, 'EPOXY HARDENER TEST PART B/32 KG 0,8', '1017', 'IMPORT', 0, 24, 0, 'P', '2020-06-06 09:55:05', '2020-06-08 10:52:54');
INSERT INTO `tb_stoks` VALUES (945, 'EPOXY RESIN TEST PART A/3 KG 2', '1018', 'IMPORT', 1, 24, 0, 'P', '2020-06-06 09:55:32', '2020-06-06 09:55:32');
INSERT INTO `tb_stoks` VALUES (946, 'EPOXY HARDENER TEST PART B/37 KG 0,95', '1019', 'IMPORT', 2, 24, 0, 'P', '2020-06-06 09:55:55', '2020-06-06 09:55:55');
INSERT INTO `tb_stoks` VALUES (947, 'FGT STONE BOND PART A/100 TRANSP KG 2', '1020', 'IMPORT', 84, 24, 0, 'P', '2020-06-06 09:56:37', '2020-06-08 15:02:23');
INSERT INTO `tb_stoks` VALUES (948, 'FGT STONE BOND PART B/50 TRANSP KG 1', '1021', 'IMPORT', 84, 24, 0, 'P', '2020-06-06 09:57:02', '2020-06-08 15:03:51');
INSERT INTO `tb_stoks` VALUES (949, 'FGT STONE BOND PART A/100 H-UV-R TRANSP KG 2', '1022', 'IMPORT', 22, 24, 0, 'P', '2020-06-06 09:57:27', '2020-06-08 15:01:42');
INSERT INTO `tb_stoks` VALUES (950, 'FGT STONE BOND PART B/50 H-UV-R TRANSP KG 1', '1023', 'IMPORT', 22, 24, 0, 'P', '2020-06-06 09:57:55', '2020-06-08 15:02:01');
INSERT INTO `tb_stoks` VALUES (951, 'ATMOSPHERIC DIRT REMOVAL KG 5', '1024', 'IMPORT', 1, 24, 0, 'P', '2020-06-06 09:58:33', '2020-06-06 09:58:33');
INSERT INTO `tb_stoks` VALUES (952, 'STNDK2V1A03 NEEDLE RESIN', 'PROMETEC', 'IMPORT', 0, 2, 0, 'P', '2020-06-06 10:00:59', '2020-06-10 13:58:21');
INSERT INTO `tb_stoks` VALUES (953, 'STNDK2V1A02 ATTACK MIXER', 'PROMETEC', 'IMPORT', 0, 2, 0, 'P', '2020-06-06 10:05:15', '2020-06-10 13:55:31');
INSERT INTO `tb_stoks` VALUES (954, 'STNDK1V1A07 NEEDLE ROD HARD', 'PROMETEC', 'IMPORT', 0, 2, 0, 'P', '2020-06-06 10:05:48', '2020-06-10 13:56:54');
INSERT INTO `tb_stoks` VALUES (955, 'STNDK1V1A03 NEEDLE HARD', 'PROMETEC', 'IMPORT', 2, 2, 0, 'P', '2020-06-06 10:06:34', '2020-06-10 14:00:00');
INSERT INTO `tb_stoks` VALUES (956, 'STNDK1V1A02 ADAPTER', 'PROMETEC', 'IMPORT', 1, 2, 0, 'P', '2020-06-06 10:07:01', '2020-06-10 13:56:32');
INSERT INTO `tb_stoks` VALUES (957, 'NUT 2.5 SS', 'PROMETEC', 'IMPORT', 2, 2, 0, 'P', '2020-06-06 10:11:06', '2020-06-06 10:11:06');
INSERT INTO `tb_stoks` VALUES (958, 'SPRING', 'PROMETEC', 'IMPORT', 2, 2, 0, 'P', '2020-06-06 10:12:05', '2020-06-10 13:56:16');
INSERT INTO `tb_stoks` VALUES (959, 'FGT STONE ANTISLIP LT 200', '1035', 'IMPORT', 200, 12, 0, 'P', '2020-06-15 11:54:04', '2020-06-16 14:21:58');
INSERT INTO `tb_stoks` VALUES (960, 'FGT STONE RUST REMOVER LT 20', '1034', 'IMPORT', 100, 12, 0, 'P', '2020-06-15 11:54:39', '2020-06-16 14:22:32');
INSERT INTO `tb_stoks` VALUES (961, 'RUBBER PULLEY', 'MONOWIRE', 'LOKAL', 30, 2, 0, 'P', '2020-06-16 10:23:46', '2020-07-07 15:47:08');
INSERT INTO `tb_stoks` VALUES (962, 'GUA004 ELASTIC TRASMISSION EXP/TIG/K800MAX DIAM80 190E', 'KLINDEX', 'IMPORT', 0, 2, 0, 'P', '2020-06-16 10:46:55', '2020-06-19 10:00:20');
INSERT INTO `tb_stoks` VALUES (963, 'PL16601 DISTANZIALE PER GUARNIZIONE EXP', 'KLINDEX', 'IMPORT', 0, 2, 0, 'P', '2020-06-16 10:47:50', '2020-06-19 10:00:54');
INSERT INTO `tb_stoks` VALUES (964, 'PL38101 SPACER FOR OIL SEAL EXP850/750', 'KLINDEX', 'IMPORT', 0, 2, 0, 'P', '2020-06-16 10:48:29', '2020-06-19 10:01:47');
INSERT INTO `tb_stoks` VALUES (965, 'LINGA10X8X25UNI6604 LINGUETTA 10X8X25 UNI6604-A', 'KLINDEX', 'IMPORT', 0, 2, 0, 'P', '2020-06-16 10:48:56', '2020-06-19 10:01:20');
INSERT INTO `tb_stoks` VALUES (966, 'LINGA10X8X22UNI6604 LINGUETTA 10X8X22 UNI6604-A', 'KLINDEX', 'IMPORT', 0, 2, 0, 'P', '2020-06-16 10:49:21', '2020-06-19 10:01:35');
INSERT INTO `tb_stoks` VALUES (967, 'FF RY-DIAMOND GR 24', '1042', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:29:20', '2020-06-16 11:29:20');
INSERT INTO `tb_stoks` VALUES (968, 'FF RY-DIAMOND GR 36', '1043', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:29:42', '2020-06-16 11:29:42');
INSERT INTO `tb_stoks` VALUES (969, 'FF RY-DIAMOND GR 46', '1044', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:30:12', '2020-06-16 11:30:12');
INSERT INTO `tb_stoks` VALUES (970, 'FF RY-VPX GR 46', '1045', 'IMPORT', 2, 1, 0, 'P', '2020-06-16 11:30:40', '2020-06-18 11:50:05');
INSERT INTO `tb_stoks` VALUES (971, 'FF RY-VPX GR 60', '1046', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:31:04', '2020-06-19 11:05:35');
INSERT INTO `tb_stoks` VALUES (972, 'FF RY-VPX GR 80', '1047', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:31:32', '2020-06-19 10:48:46');
INSERT INTO `tb_stoks` VALUES (973, 'FF RY-VPX GR 120', '1048', 'IMPORT', 3, 1, 0, 'P', '2020-06-16 11:32:04', '2020-06-29 14:06:20');
INSERT INTO `tb_stoks` VALUES (974, 'FF RY-VPX GR 180', '1049', 'IMPORT', 4, 1, 0, 'P', '2020-06-16 11:32:33', '2020-06-29 14:06:37');
INSERT INTO `tb_stoks` VALUES (975, 'FF RY-VPX GR 220', '1050', 'IMPORT', 1, 1, 0, 'P', '2020-06-16 11:32:59', '2020-06-24 14:01:38');
INSERT INTO `tb_stoks` VALUES (976, 'FF RY-VPX GR 280', '1051', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:33:35', '2020-06-29 14:07:18');
INSERT INTO `tb_stoks` VALUES (977, 'FF RY-VPX GR 320', '1052', 'IMPORT', 3, 1, 0, 'P', '2020-06-16 11:33:59', '2020-06-16 11:33:59');
INSERT INTO `tb_stoks` VALUES (978, 'FF RY-SYNT.GR 3/4', '1053', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:34:29', '2020-07-11 11:11:16');
INSERT INTO `tb_stoks` VALUES (979, 'FF RY-SYNT.GR 400', '1054', 'IMPORT', 1, 1, 0, 'P', '2020-06-16 11:35:13', '2020-07-11 11:11:29');
INSERT INTO `tb_stoks` VALUES (980, 'FF RY-SYNT.GR 600', '1055', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:35:41', '2020-07-04 14:01:25');
INSERT INTO `tb_stoks` VALUES (981, 'FF RY-SYNT.GR 800', '1056', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:36:06', '2020-07-07 16:11:13');
INSERT INTO `tb_stoks` VALUES (982, 'FF RY-SYNT.GR 1200', '1057', 'IMPORT', 1, 1, 0, 'P', '2020-06-16 11:36:33', '2020-06-18 11:45:02');
INSERT INTO `tb_stoks` VALUES (983, 'FF RY-LUX D', '1058', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:36:59', '2020-07-04 14:00:59');
INSERT INTO `tb_stoks` VALUES (984, 'FF RY-LUX N', '1059', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:37:27', '2020-07-07 16:10:55');
INSERT INTO `tb_stoks` VALUES (985, 'FF RY-LUX TTHQ', '1060', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:37:54', '2020-06-29 14:06:58');
INSERT INTO `tb_stoks` VALUES (986, 'FF RY-CLEANER', '1061', 'IMPORT', 0, 1, 0, 'P', '2020-06-16 11:38:16', '2020-06-18 11:49:48');
INSERT INTO `tb_stoks` VALUES (987, 'SET 14 RY-MM GR 46', '1062', 'IMPORT', 6, 1, 0, 'P', '2020-06-16 11:45:32', '2020-06-16 11:45:32');
INSERT INTO `tb_stoks` VALUES (988, 'SET 14 RY-MM GR 80', '1063', 'IMPORT', 6, 1, 0, 'P', '2020-06-16 11:45:57', '2020-06-16 11:45:57');
INSERT INTO `tb_stoks` VALUES (989, 'SET 14 RY-MM GR 120', '1064', 'IMPORT', 6, 1, 0, 'P', '2020-06-16 11:46:22', '2020-06-16 11:46:22');
INSERT INTO `tb_stoks` VALUES (990, 'SET 14 RY-MM GR 150', '1065', 'IMPORT', 6, 1, 0, 'P', '2020-06-16 11:46:45', '2020-06-16 11:46:45');
INSERT INTO `tb_stoks` VALUES (991, 'SET 14 RY-MM GR 220', '1066', 'IMPORT', 6, 1, 0, 'P', '2020-06-16 11:47:10', '2020-06-16 11:47:10');
INSERT INTO `tb_stoks` VALUES (992, 'SET 14 RY-FG GR 120H', '1067', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:47:45', '2020-06-16 11:47:45');
INSERT INTO `tb_stoks` VALUES (993, 'SET 14 RY-FG GR 180H', '1068', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:48:11', '2020-06-16 11:48:11');
INSERT INTO `tb_stoks` VALUES (994, 'SET 14 RY-FG GR 220H', '1069', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:48:39', '2020-06-16 11:48:39');
INSERT INTO `tb_stoks` VALUES (995, 'SET 14 RY-FG GR 320M', '1070', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:49:04', '2020-06-16 11:49:04');
INSERT INTO `tb_stoks` VALUES (996, 'SET 14 RY-FG GR 400M', '1071', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:49:35', '2020-06-16 11:49:35');
INSERT INTO `tb_stoks` VALUES (997, 'SET 14 RY-FG GR 600M', '1072', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:49:55', '2020-06-16 11:50:14');
INSERT INTO `tb_stoks` VALUES (998, 'SET 14 RY-FG GR 800M', '1073', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:50:42', '2020-06-16 11:50:42');
INSERT INTO `tb_stoks` VALUES (999, 'SET 14 RY-FG GR 1200S', '1074', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:51:09', '2020-06-16 11:51:09');
INSERT INTO `tb_stoks` VALUES (1000, 'SET 14 RY-FG GR 2000S', '1075', 'IMPORT', 16, 2, 0, 'P', '2020-06-16 11:51:38', '2020-06-16 11:51:38');
INSERT INTO `tb_stoks` VALUES (1001, 'SET 14 RY-LUX C', '1076', 'IMPORT', 2, 1, 0, 'P', '2020-06-16 11:52:27', '2020-06-16 11:52:27');
INSERT INTO `tb_stoks` VALUES (1002, 'SET 14 RY-LUX T', '1077', 'IMPORT', 2, 1, 0, 'P', '2020-06-16 11:52:53', '2020-06-16 11:52:53');
INSERT INTO `tb_stoks` VALUES (1003, 'SET 14 FILO D GR 36', '1078', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:53:18', '2020-06-16 11:53:18');
INSERT INTO `tb_stoks` VALUES (1004, 'SET 14 FILO D GR 46', '1079', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:53:36', '2020-06-16 11:53:36');
INSERT INTO `tb_stoks` VALUES (1005, 'SET 14 FILO D GR 60', '1080', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:53:57', '2020-06-16 11:53:57');
INSERT INTO `tb_stoks` VALUES (1006, 'SET 14 FILO D GR 80', '1081', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:54:20', '2020-06-16 11:54:20');
INSERT INTO `tb_stoks` VALUES (1007, 'SET 14 FILO D GR 120', '1082', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:54:39', '2020-06-16 11:54:39');
INSERT INTO `tb_stoks` VALUES (1008, 'SET 14 FILO D GR 180', '1083', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:55:02', '2020-06-16 11:55:02');
INSERT INTO `tb_stoks` VALUES (1009, 'SET 14 FILO D GR 240', '1084', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:55:25', '2020-06-16 11:55:25');
INSERT INTO `tb_stoks` VALUES (1010, 'SET 14 BRUSH-AX GR 120', '1085', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 11:55:50', '2020-06-16 11:55:50');
INSERT INTO `tb_stoks` VALUES (1011, 'SET 14 BRUSH-AX GR 220', '1086', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 12:04:29', '2020-06-16 12:04:29');
INSERT INTO `tb_stoks` VALUES (1012, 'SET 14 BRUSH-AX GR 300', '1087', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 12:04:57', '2020-06-16 12:04:57');
INSERT INTO `tb_stoks` VALUES (1013, 'SET 14 BRUSH-AX GR 400', '1088', 'IMPORT', 8, 2, 0, 'P', '2020-06-16 12:05:23', '2020-06-16 12:05:23');
INSERT INTO `tb_stoks` VALUES (1014, 'ROUTER RCN D6 H12-STEM 6 D427', '1089', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:15:26', '2020-06-16 12:15:26');
INSERT INTO `tb_stoks` VALUES (1015, 'ROUTER RCN D6 H15-STEM 6 D427', '1090', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:15:44', '2020-06-16 12:15:44');
INSERT INTO `tb_stoks` VALUES (1016, 'ROUTER RCN D16 H18-STEM 6 D427', '1091', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:16:05', '2020-06-16 12:16:05');
INSERT INTO `tb_stoks` VALUES (1017, 'ROUTER RCN D14 H18-STEM 6 D427', '1092', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:16:26', '2020-06-16 12:16:26');
INSERT INTO `tb_stoks` VALUES (1018, 'ROUTER RCN D10 H25-STEM 6 D427', '1093', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:16:45', '2020-06-16 12:16:45');
INSERT INTO `tb_stoks` VALUES (1019, 'ROUTER RCN D10 H38-STEM 6 D427', '1094', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:17:04', '2020-06-16 12:17:04');
INSERT INTO `tb_stoks` VALUES (1020, 'ROUTER RCY D10 H10-STEM 6 D427', '1095', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:17:25', '2020-06-16 12:17:25');
INSERT INTO `tb_stoks` VALUES (1021, 'ROUTER RCY D10 H18-STEM 6 D427', '1096', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:17:47', '2020-06-16 12:17:47');
INSERT INTO `tb_stoks` VALUES (1022, 'ROUTER RCY D10 H32-STEM 6 D427', '1097', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:18:07', '2020-06-16 12:18:07');
INSERT INTO `tb_stoks` VALUES (1023, 'ROUTER RCY D16 H26-STEM 6 D427', '1098', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:18:38', '2020-06-16 12:18:38');
INSERT INTO `tb_stoks` VALUES (1024, 'ROUTER RPE D6 H15-STEM 6 D427', '1099', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 12:27:21', '2020-06-16 12:27:21');
INSERT INTO `tb_stoks` VALUES (1025, 'ROUTER RPE D6 H32-STEM 6 D427', '1100', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:10:50', '2020-06-16 14:10:50');
INSERT INTO `tb_stoks` VALUES (1026, 'ROUTER RTR D14 H18-STEM 6 D427', '1101', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:11:37', '2020-06-16 14:11:37');
INSERT INTO `tb_stoks` VALUES (1027, 'ROUTER ROL D6 H13-STEM 6 D427', '1102', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:11:57', '2020-06-16 14:11:57');
INSERT INTO `tb_stoks` VALUES (1028, 'ROUTER ROL D9 H18-STEM 6 D427', '1103', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:12:19', '2020-06-16 14:12:19');
INSERT INTO `tb_stoks` VALUES (1029, 'ROUTER ROL D12 H25-STEM 6 D427', '1104', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:12:38', '2020-06-16 14:12:38');
INSERT INTO `tb_stoks` VALUES (1030, 'ROUTER ROL D15 H29-STEM 6 D427', '1105', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:13:00', '2020-06-16 14:13:00');
INSERT INTO `tb_stoks` VALUES (1031, 'ROUTER RD D25 H4-STEM 6 D427', '1106', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:13:35', '2020-06-16 14:13:35');
INSERT INTO `tb_stoks` VALUES (1032, 'ROUTER RSF D10-STEM 6 D427', '1107', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:13:57', '2020-06-16 14:13:57');
INSERT INTO `tb_stoks` VALUES (1033, 'ROUTER RSF D16-STEM 6 D427', '1108', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:14:16', '2020-06-16 14:14:16');
INSERT INTO `tb_stoks` VALUES (1034, 'ROUTER RSF D20-STEM 6 D427', '1109', 'IMPORT', 2, 2, 0, 'P', '2020-06-16 14:14:35', '2020-06-16 14:14:35');
INSERT INTO `tb_stoks` VALUES (1035, 'FIBERGLASS NET 300X140', '1110', 'IMPORT', 10, 3, 0, 'P', '2020-06-16 14:15:25', '2020-06-16 14:15:25');
INSERT INTO `tb_stoks` VALUES (1036, 'FIBERGLASS NET 300X160', '1111', 'IMPORT', 10, 3, 0, 'P', '2020-06-16 14:15:44', '2020-06-16 14:15:44');
INSERT INTO `tb_stoks` VALUES (1037, 'ROYAL CLEAN SAFE LT 1000', '1112', 'IMPORT', 1894, 7, 0, 'P', '2020-06-16 14:17:37', '2020-07-11 11:13:01');
INSERT INTO `tb_stoks` VALUES (1038, 'ROYAL CLEAN SAFE LT 5', '1113', 'IMPORT', 20, 24, 0, 'P', '2020-06-16 14:19:10', '2020-06-16 14:19:10');
INSERT INTO `tb_stoks` VALUES (1039, 'ABRASIVE SAND TYPE S660 @25KG', '1114', 'IMPORT', 160, 20, 0, 'P', '2020-06-16 14:19:55', '2020-06-18 15:49:21');
INSERT INTO `tb_stoks` VALUES (1040, 'RUBBER PULLY', 'MONO LOKAL', 'LOKAL', 50, 2, 0, 'P', '2020-06-23 11:26:04', '2020-06-23 11:26:04');
INSERT INTO `tb_stoks` VALUES (1041, 'AS KOTAK S/S 304 5MM*5MM P=6M', 'CNC', 'LOKAL', 45, 2, 0, 'P', '2020-06-27 15:43:39', '2020-07-04 13:48:54');
INSERT INTO `tb_stoks` VALUES (1042, '470502 IMPELLER PUMPA SUBMERSIBLE', '1115', 'FRACCAROLI BALZAN', 1, 2, 0, 'P', '2020-06-29 10:34:50', '2020-06-29 10:35:29');
INSERT INTO `tb_stoks` VALUES (1043, 'BATERRY BE5000 NI-MH FOR WAVE', 'IMET', 'IMPORT', 9, 2, 0, 'P', '2020-07-10 10:04:41', '2020-07-10 10:08:03');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `akses` enum('root','P','G','K') CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `users_email_unique`(`email`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'ROOT', 'it@fagetti', 'it@fagetti.com', '$2y$10$obXG/o0ClhkxYxNh3BYs4.9mkeYUiPWH4DzFOzK.HenQv31tvT2gW', 1, 'root', NULL, '2020-07-17 10:14:57', '2020-07-17 10:14:57');
INSERT INTO `users` VALUES (2, 'IVON', 'adm_pabrik', 'adm_pabrik@fgt.com', '$2y$10$WE0FrxfwAGWBa404fkKZXOMNITy5H.leu8iLDenZI8ApIHM6RqFU6', 1, 'P', 'dABjI2JThyPsOJgK1ny7nRe9YWxgQJcQQ7wy7IlmfiIv2pyVlIhTTMlf8DfB', '2020-07-17 10:14:57', '2020-07-17 19:28:07');
INSERT INTO `users` VALUES (3, 'SUMARYONO', 'adm_gudang', 'adm_gudang@fgt.com', '$2y$10$KE77rCguTDxisYw4XeajueWSdOhtW7Nn.SLx.kp.BveMSdum71Pte', 1, 'G', NULL, '2020-07-17 10:14:57', '2020-07-17 10:14:57');
INSERT INTO `users` VALUES (4, 'KANTIN', 'adm_kantin', 'adm_kantin@fgt.com', '$2y$10$KxNDJV7f7nCLuLd2NO/5c.Lo/1TT0H84qAKaRgWOsmuy.C5Voekou', 1, 'K', NULL, '2020-07-17 10:14:57', '2020-07-17 10:14:57');

SET FOREIGN_KEY_CHECKS = 1;
