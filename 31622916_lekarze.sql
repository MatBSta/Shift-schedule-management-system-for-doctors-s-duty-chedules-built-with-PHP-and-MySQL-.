/*
Navicat MySQL Data Transfer

Source Server         : lekarze
Source Server Version : 50726
Source Host           : serwer1943465.home.pl:3306
Source Database       : 31622916_lekarze

Target Server Type    : MYSQL
Target Server Version : 50726
File Encoding         : 65001

Date: 2019-10-22 20:36:06
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `city`
-- ----------------------------
DROP TABLE IF EXISTS `city`;
CREATE TABLE `city` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `stateID` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of city
-- ----------------------------
INSERT INTO `city` VALUES ('1', 'a', '1');
INSERT INTO `city` VALUES ('2', 'a', '2');
INSERT INTO `city` VALUES ('3', 'a', '3');
INSERT INTO `city` VALUES ('4', 'a', '4');
INSERT INTO `city` VALUES ('5', 'a', '5');
INSERT INTO `city` VALUES ('6', 'a', '6');
INSERT INTO `city` VALUES ('7', 'a', '7');
INSERT INTO `city` VALUES ('8', 'a', '8');
INSERT INTO `city` VALUES ('9', 'a', '9');
INSERT INTO `city` VALUES ('10', 'a', '10');
INSERT INTO `city` VALUES ('11', 'a', '11');
INSERT INTO `city` VALUES ('12', 'a', '12');
INSERT INTO `city` VALUES ('13', 'a', '13');
INSERT INTO `city` VALUES ('14', 'a', '14');
INSERT INTO `city` VALUES ('15', 'a', '15');
INSERT INTO `city` VALUES ('16', 'a', '16');
INSERT INTO `city` VALUES ('17', 'a', '17');
INSERT INTO `city` VALUES ('18', 'a', '18');
INSERT INTO `city` VALUES ('19', 'a', '19');
INSERT INTO `city` VALUES ('20', 'a', '20');
INSERT INTO `city` VALUES ('21', 'a', '21');
INSERT INTO `city` VALUES ('22', 'a', '22');
INSERT INTO `city` VALUES ('23', 'a', '23');
INSERT INTO `city` VALUES ('24', 'a', '24');
INSERT INTO `city` VALUES ('25', 'a', '25');
INSERT INTO `city` VALUES ('26', 'a', '26');
INSERT INTO `city` VALUES ('27', 'a', '27');
INSERT INTO `city` VALUES ('28', 'a', '28');
INSERT INTO `city` VALUES ('29', 'a', '29');
INSERT INTO `city` VALUES ('30', 'a', '30');
INSERT INTO `city` VALUES ('31', 'b', '1');
INSERT INTO `city` VALUES ('32', 'b', '2');
INSERT INTO `city` VALUES ('33', 'b', '3');
INSERT INTO `city` VALUES ('34', 'b', '4');
INSERT INTO `city` VALUES ('35', 'b', '5');
INSERT INTO `city` VALUES ('36', 'b', '6');
INSERT INTO `city` VALUES ('37', 'b', '7');
INSERT INTO `city` VALUES ('38', 'b', '8');
INSERT INTO `city` VALUES ('39', 'b', '9');
INSERT INTO `city` VALUES ('40', 'b', '10');
INSERT INTO `city` VALUES ('41', 'b', '11');
INSERT INTO `city` VALUES ('42', 'b', '12');
INSERT INTO `city` VALUES ('43', 'b', '13');
INSERT INTO `city` VALUES ('44', 'b', '14');
INSERT INTO `city` VALUES ('45', 'b', '15');
INSERT INTO `city` VALUES ('46', 'b', '16');
INSERT INTO `city` VALUES ('47', 'b', '17');
INSERT INTO `city` VALUES ('48', 'b', '18');
INSERT INTO `city` VALUES ('49', 'b', '19');
INSERT INTO `city` VALUES ('50', 'b', '20');
INSERT INTO `city` VALUES ('51', 'b', '21');
INSERT INTO `city` VALUES ('52', 'b', '22');
INSERT INTO `city` VALUES ('53', 'b', '23');
INSERT INTO `city` VALUES ('54', 'b', '24');
INSERT INTO `city` VALUES ('55', 'b', '25');
INSERT INTO `city` VALUES ('56', 'b', '26');
INSERT INTO `city` VALUES ('57', 'b', '27');
INSERT INTO `city` VALUES ('58', 'b', '28');
INSERT INTO `city` VALUES ('59', 'b', '29');
INSERT INTO `city` VALUES ('60', 'b', '30');
INSERT INTO `city` VALUES ('61', 'c', '1');
INSERT INTO `city` VALUES ('62', 'c', '2');
INSERT INTO `city` VALUES ('63', 'c', '3');
INSERT INTO `city` VALUES ('64', 'c', '4');
INSERT INTO `city` VALUES ('65', 'c', '5');
INSERT INTO `city` VALUES ('66', 'c', '6');
INSERT INTO `city` VALUES ('67', 'c', '7');
INSERT INTO `city` VALUES ('68', 'c', '8');
INSERT INTO `city` VALUES ('69', 'c', '9');
INSERT INTO `city` VALUES ('70', 'c', '10');
INSERT INTO `city` VALUES ('71', 'c', '11');
INSERT INTO `city` VALUES ('72', 'c', '12');
INSERT INTO `city` VALUES ('73', 'c', '13');
INSERT INTO `city` VALUES ('74', 'c', '14');
INSERT INTO `city` VALUES ('75', 'c', '15');
INSERT INTO `city` VALUES ('76', 'c', '16');
INSERT INTO `city` VALUES ('77', 'c', '17');
INSERT INTO `city` VALUES ('78', 'c', '18');
INSERT INTO `city` VALUES ('79', 'c', '19');
INSERT INTO `city` VALUES ('80', 'c', '20');
INSERT INTO `city` VALUES ('81', 'c', '21');
INSERT INTO `city` VALUES ('82', 'c', '22');
INSERT INTO `city` VALUES ('83', 'c', '23');
INSERT INTO `city` VALUES ('84', 'c', '24');
INSERT INTO `city` VALUES ('85', 'c', '25');
INSERT INTO `city` VALUES ('86', 'c', '26');
INSERT INTO `city` VALUES ('87', 'c', '27');
INSERT INTO `city` VALUES ('88', 'c', '28');
INSERT INTO `city` VALUES ('89', 'c', '29');
INSERT INTO `city` VALUES ('90', 'c', '30');

-- ----------------------------
-- Table structure for `country`
-- ----------------------------
DROP TABLE IF EXISTS `country`;
CREATE TABLE `country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of country
-- ----------------------------
INSERT INTO `country` VALUES ('1', 'Aleksandrów Kujawski');
INSERT INTO `country` VALUES ('2', 'Brodnica');
INSERT INTO `country` VALUES ('3', 'Bydgoszcz');
INSERT INTO `country` VALUES ('4', 'Chełmno');
INSERT INTO `country` VALUES ('5', 'Golub-Dobrzyń');
INSERT INTO `country` VALUES ('6', 'Grudziądz');
INSERT INTO `country` VALUES ('7', 'Łasin');
INSERT INTO `country` VALUES ('8', 'Inowrocław');
INSERT INTO `country` VALUES ('9', 'Lipno');
INSERT INTO `country` VALUES ('10', 'Mogilno');
INSERT INTO `country` VALUES ('11', 'Nakło Nad Notecią');
INSERT INTO `country` VALUES ('12', 'Radziejów');
INSERT INTO `country` VALUES ('13', 'Rypin');
INSERT INTO `country` VALUES ('14', 'Więcbork');
INSERT INTO `country` VALUES ('15', 'Świecie');
INSERT INTO `country` VALUES ('16', 'Toruń');
INSERT INTO `country` VALUES ('17', 'Chełmża');
INSERT INTO `country` VALUES ('18', 'Tuchola');
INSERT INTO `country` VALUES ('19', 'Wąbrzeźno');
INSERT INTO `country` VALUES ('20', 'Włocławek');
INSERT INTO `country` VALUES ('21', 'Żnin');

-- ----------------------------
-- Table structure for `dyzur`
-- ----------------------------
DROP TABLE IF EXISTS `dyzur`;
CREATE TABLE `dyzur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `typID` int(11) NOT NULL,
  `data` date NOT NULL,
  `szpitalID` int(11) NOT NULL,
  `oddzialID` int(11) NOT NULL,
  `miejsce` int(11) DEFAULT NULL,
  `miejsce2` int(11) DEFAULT NULL,
  `miejsce3` int(11) DEFAULT NULL,
  `miejsce4` int(11) DEFAULT NULL,
  `miejsce5` int(11) DEFAULT NULL,
  `miejsce6` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of dyzur
-- ----------------------------
INSERT INTO `dyzur` VALUES ('1', '2', '2019-10-28', '2', '62', '2', null, null, null, null, null);
INSERT INTO `dyzur` VALUES ('2', '3', '2019-10-27', '1', '1', '7', null, null, null, null, null);

-- ----------------------------
-- Table structure for `events`
-- ----------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `start_date` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `end_date` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `created` datetime DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Block',
  `owner` int(11) DEFAULT NULL,
  `owner2` int(11) DEFAULT NULL,
  `owner3` int(11) DEFAULT NULL,
  `owner4` int(11) DEFAULT NULL,
  `owner5` int(11) DEFAULT NULL,
  `owner6` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of events
-- ----------------------------
INSERT INTO `events` VALUES ('1', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Doktor Piotr Grad;', '2019-10-28 07:00:00', '2019-10-28 19:00:00', null, '1', '2', null, null, null, null, null);
INSERT INTO `events` VALUES ('2', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Profesor Maciej Kwiatkoski', '2019-10-27 19:00:00', '2019-10-28 07:00:00', null, '1', '7', null, null, null, null, null);

-- ----------------------------
-- Table structure for `lekarze`
-- ----------------------------
DROP TABLE IF EXISTS `lekarze`;
CREATE TABLE `lekarze` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `imie` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `nazwisko` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `stopienID` int(11) NOT NULL,
  `login` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `haslo` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of lekarze
-- ----------------------------
INSERT INTO `lekarze` VALUES ('1', 'Piotr', 'Kiedrowski', '4', 'Piotr', '6788e45c5e612da137ea7ae2224ca36a6bb52e473f6e266ba1eafd7e260f185c');
INSERT INTO `lekarze` VALUES ('2', 'Piotr', 'Grad', '4', 'grad', '90ddece3c6bd7fffe83af4d6da7d1d47bdd3bc4b8c55e4fb6014a6197da2199e');
INSERT INTO `lekarze` VALUES ('3', 'Tomasz', 'Talaśka', '5', 'Tomasz', '6004098a9ac15b059247b1518dbf0700f1ed2eea4d94ac8e77f127128f97c562');
INSERT INTO `lekarze` VALUES ('4', 'Maciej', 'Walkowak', '5', 'Maciej', '1ad9b8a91d86905f96d80e4322948da8985c663a30bbf3f4e180ab25859dd141');
INSERT INTO `lekarze` VALUES ('5', 'Ireneusz', 'Olszewski', '4', 'Ireneusz', '99e36067057580455d226301f0a4b3e04a627f755cd8cbd19953e0c978675177');
INSERT INTO `lekarze` VALUES ('6', 'Jakub', 'Gierszeski', '3', 'Jakub', '95d592cdbd93ec10f8ddaa88b9418640e249b0043209e813d1bedd7f7f378d53');
INSERT INTO `lekarze` VALUES ('7', 'Maciej', 'Kwiatkoski', '6', 'Maciej', 'cd21b47db005d681028f7535e567ebd7ba547964e8ce543bf136f237b72baf56');

-- ----------------------------
-- Table structure for `oddzial`
-- ----------------------------
DROP TABLE IF EXISTS `oddzial`;
CREATE TABLE `oddzial` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `szpitalID` int(11) NOT NULL,
  `nazwa` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=93 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of oddzial
-- ----------------------------
INSERT INTO `oddzial` VALUES ('1', '1', 'a');
INSERT INTO `oddzial` VALUES ('2', '2', 'a');
INSERT INTO `oddzial` VALUES ('3', '3', 'a');
INSERT INTO `oddzial` VALUES ('4', '4', 'a');
INSERT INTO `oddzial` VALUES ('5', '5', 'a');
INSERT INTO `oddzial` VALUES ('6', '6', 'a');
INSERT INTO `oddzial` VALUES ('7', '7', 'a');
INSERT INTO `oddzial` VALUES ('8', '8', 'a');
INSERT INTO `oddzial` VALUES ('9', '9', 'a');
INSERT INTO `oddzial` VALUES ('10', '10', 'a');
INSERT INTO `oddzial` VALUES ('11', '11', 'a');
INSERT INTO `oddzial` VALUES ('12', '12', 'a');
INSERT INTO `oddzial` VALUES ('13', '13', 'a');
INSERT INTO `oddzial` VALUES ('14', '14', 'a');
INSERT INTO `oddzial` VALUES ('15', '15', 'a');
INSERT INTO `oddzial` VALUES ('16', '16', 'a');
INSERT INTO `oddzial` VALUES ('17', '17', 'a');
INSERT INTO `oddzial` VALUES ('18', '18', 'a');
INSERT INTO `oddzial` VALUES ('19', '19', 'a');
INSERT INTO `oddzial` VALUES ('20', '20', 'a');
INSERT INTO `oddzial` VALUES ('21', '21', 'a');
INSERT INTO `oddzial` VALUES ('22', '22', 'a');
INSERT INTO `oddzial` VALUES ('23', '23', 'a');
INSERT INTO `oddzial` VALUES ('24', '24', 'a');
INSERT INTO `oddzial` VALUES ('25', '25', 'a');
INSERT INTO `oddzial` VALUES ('26', '26', 'a');
INSERT INTO `oddzial` VALUES ('27', '27', 'a');
INSERT INTO `oddzial` VALUES ('28', '28', 'a');
INSERT INTO `oddzial` VALUES ('29', '29', 'a');
INSERT INTO `oddzial` VALUES ('30', '30', 'a');
INSERT INTO `oddzial` VALUES ('31', '1', 'b');
INSERT INTO `oddzial` VALUES ('32', '2', 'b');
INSERT INTO `oddzial` VALUES ('33', '3', 'b');
INSERT INTO `oddzial` VALUES ('34', '4', 'b');
INSERT INTO `oddzial` VALUES ('35', '5', 'b');
INSERT INTO `oddzial` VALUES ('36', '6', 'b');
INSERT INTO `oddzial` VALUES ('37', '7', 'b');
INSERT INTO `oddzial` VALUES ('38', '8', 'b');
INSERT INTO `oddzial` VALUES ('39', '9', 'b');
INSERT INTO `oddzial` VALUES ('40', '10', 'b');
INSERT INTO `oddzial` VALUES ('41', '11', 'b');
INSERT INTO `oddzial` VALUES ('42', '12', 'b');
INSERT INTO `oddzial` VALUES ('43', '13', 'b');
INSERT INTO `oddzial` VALUES ('44', '14', 'b');
INSERT INTO `oddzial` VALUES ('45', '15', 'b');
INSERT INTO `oddzial` VALUES ('46', '16', 'b');
INSERT INTO `oddzial` VALUES ('47', '17', 'b');
INSERT INTO `oddzial` VALUES ('48', '18', 'b');
INSERT INTO `oddzial` VALUES ('49', '19', 'b');
INSERT INTO `oddzial` VALUES ('50', '20', 'b');
INSERT INTO `oddzial` VALUES ('51', '21', 'b');
INSERT INTO `oddzial` VALUES ('52', '22', 'b');
INSERT INTO `oddzial` VALUES ('53', '23', 'b');
INSERT INTO `oddzial` VALUES ('54', '24', 'b');
INSERT INTO `oddzial` VALUES ('55', '25', 'b');
INSERT INTO `oddzial` VALUES ('56', '26', 'b');
INSERT INTO `oddzial` VALUES ('57', '27', 'b');
INSERT INTO `oddzial` VALUES ('58', '28', 'b');
INSERT INTO `oddzial` VALUES ('59', '29', 'b');
INSERT INTO `oddzial` VALUES ('60', '30', 'b');
INSERT INTO `oddzial` VALUES ('61', '1', 'c');
INSERT INTO `oddzial` VALUES ('62', '2', 'c');
INSERT INTO `oddzial` VALUES ('63', '3', 'c');
INSERT INTO `oddzial` VALUES ('64', '4', 'c');
INSERT INTO `oddzial` VALUES ('65', '5', 'c');
INSERT INTO `oddzial` VALUES ('66', '6', 'c');
INSERT INTO `oddzial` VALUES ('67', '7', 'c');
INSERT INTO `oddzial` VALUES ('68', '8', 'c');
INSERT INTO `oddzial` VALUES ('69', '9', 'c');
INSERT INTO `oddzial` VALUES ('70', '10', 'c');
INSERT INTO `oddzial` VALUES ('71', '11', 'c');
INSERT INTO `oddzial` VALUES ('72', '12', 'c');
INSERT INTO `oddzial` VALUES ('73', '13', 'c');
INSERT INTO `oddzial` VALUES ('74', '14', 'c');
INSERT INTO `oddzial` VALUES ('75', '15', 'c');
INSERT INTO `oddzial` VALUES ('76', '16', 'c');
INSERT INTO `oddzial` VALUES ('77', '17', 'c');
INSERT INTO `oddzial` VALUES ('78', '18', 'c');
INSERT INTO `oddzial` VALUES ('79', '19', 'c');
INSERT INTO `oddzial` VALUES ('80', '20', 'c');
INSERT INTO `oddzial` VALUES ('81', '21', 'c');
INSERT INTO `oddzial` VALUES ('82', '22', 'c');
INSERT INTO `oddzial` VALUES ('83', '23', 'c');
INSERT INTO `oddzial` VALUES ('84', '24', 'c');
INSERT INTO `oddzial` VALUES ('85', '25', 'c');
INSERT INTO `oddzial` VALUES ('86', '26', 'c');
INSERT INTO `oddzial` VALUES ('87', '27', 'c');
INSERT INTO `oddzial` VALUES ('88', '28', 'c');
INSERT INTO `oddzial` VALUES ('89', '29', 'c');
INSERT INTO `oddzial` VALUES ('90', '30', 'c');

-- ----------------------------
-- Table structure for `podglad`
-- ----------------------------
DROP TABLE IF EXISTS `podglad`;
CREATE TABLE `podglad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `DataPrzed` datetime DEFAULT NULL,
  `DataPo` datetime DEFAULT NULL,
  `WlaPrzed` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `WlaPo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LokPrzed` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LokPo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of podglad
-- ----------------------------
INSERT INTO `podglad` VALUES ('1', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Zgoda');
INSERT INTO `podglad` VALUES ('2', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Odrzucono');
INSERT INTO `podglad` VALUES ('3', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Odrzucono');

-- ----------------------------
-- Table structure for `podglad2`
-- ----------------------------
DROP TABLE IF EXISTS `podglad2`;
CREATE TABLE `podglad2` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `originalID` int(11) DEFAULT NULL,
  `DataPrzed` datetime DEFAULT NULL,
  `DataPo` datetime DEFAULT NULL,
  `WlaPrzed` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `WlaPo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LokPrzed` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LokPo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of podglad2
-- ----------------------------
INSERT INTO `podglad2` VALUES ('1', '3', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Zgoda');
INSERT INTO `podglad2` VALUES ('2', '1', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Odrzucono');
INSERT INTO `podglad2` VALUES ('3', '2', '2019-10-27 19:00:00', '2019-10-28 07:00:00', 'Doktor Piotr Grad', 'Profesor Maciej Kwiatkoski', 'Aleksandrow Kujawski Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o. Oddzial a', 'Brodnica Zespol Opieki Zdrowotnej w Brodnicy Oddzial c', 'Odrzucono');

-- ----------------------------
-- Table structure for `states`
-- ----------------------------
DROP TABLE IF EXISTS `states`;
CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `countryID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of states
-- ----------------------------
INSERT INTO `states` VALUES ('1', 'Powiatowy Szpital w Aleksandrowie Kujawskim sp. z o. o.', '1');
INSERT INTO `states` VALUES ('2', 'Zespół Opieki Zdrowotnej w Brodnicy', '2');
INSERT INTO `states` VALUES ('3', 'Centrum Onkologii im. Prof. Franciszka Łukaszczyka w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('4', 'Kujawsko - Pomorskie Centrum Pulmonologii w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('5', 'Samodzielny Publiczny Wielospecjalistyczny Zakład Opieki Zdrowotnej Ministerstwa Spraw Wewnętrznych w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('6', 'SPZOZ 10 Wojskowy Szpital Kliniczny z Polikliniką w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('7', 'Szpital Uniwersytecki nr 1 im. dr Antoniego Jurasza w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('8', 'Szpital Uniwersytecki nr 2 im. dr Jana Biziela w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('9', 'Wielospecjalistyczny Szpital Miejski im. dr E. Warmińskiego w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('10', 'Wojewódzki Szpital Dziecięcy im. dr J. Brudzińskiego w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('11', 'Wojewódzki Szpital Obserwacyjno-Zakaźny im. Tadeusza Borowicza w Bydgoszczy', '3');
INSERT INTO `states` VALUES ('12', 'Zespół Opieki Zdrowotnej w Chełmnie', '4');
INSERT INTO `states` VALUES ('13', 'Zakład Opieki Zdrowotnej Szpital Powiatowy w Golubiu - Dobrzyniu Prow. Przez \"Szpital Powiatowy\" sp. z o.o', '5');
INSERT INTO `states` VALUES ('14', 'Regionalny Szpital Specjalistyczny im. dr Władysława Biegańskiego w Grudziądzu', '6');
INSERT INTO `states` VALUES ('15', 'Samodzielny Publiczny Zakład Opieki Zdrowotnej im. Macieja z Miechowa w Łasinie', '7');
INSERT INTO `states` VALUES ('16', 'Szpital Wielospecjalistyczny im. dr. Ludwika Błażka w Inowrocławiu', '8');
INSERT INTO `states` VALUES ('17', 'NZOZ \"Szpital Lipno\" Utworzony Przez Szpital Lipno sp z o.o.', '9');
INSERT INTO `states` VALUES ('18', 'Samodzielny Publiczny Zakład Opieki Zdrowotnej w Mogilnie', '10');
INSERT INTO `states` VALUES ('19', 'Niepubliczny Zakład Opieki Zdrowotnej \"Nowy Szpital w Nakle i Szubinie sp. z o.o', '11');
INSERT INTO `states` VALUES ('20', 'Samodzielny Publiczny Zakład Opieki Zdrowotnej w Radziejowie', '12');
INSERT INTO `states` VALUES ('21', 'Samodzielny Publiczny Zakład Opieki Zdrowotnej w Rypinie', '13');
INSERT INTO `states` VALUES ('22', 'Szpital Powiatowy im. dr A.Gacy i dr J.Łaskiego - Niepubliczny Zakład Opieki Zdrowotnej w Więcborku', '14');
INSERT INTO `states` VALUES ('23', 'NZOZ \"Nowy Szpital Sp. Z O.O.\" Prowadzony Przez Nowy Szpital Sp. Z O.O. w Świeciu', '15');
INSERT INTO `states` VALUES ('24', 'SPZOZ Specjalistyczny Szpital Miejski im. M. Kopernika w Toruniu', '16');
INSERT INTO `states` VALUES ('25', 'Wojewódzki Szpital Zespolony im. L. Rydygiera w Toruniu', '16');
INSERT INTO `states` VALUES ('26', 'Szpital Powiatowy sp. z o.o. w Chełmży', '17');
INSERT INTO `states` VALUES ('27', '\"Szpital Tucholski\" sp. z o.o. w Tucholi', '18');
INSERT INTO `states` VALUES ('28', 'Niepubliczny Zakład Opieki Zdrowotnej Nowy Szpital w Wąbrzeźnie ', '19');
INSERT INTO `states` VALUES ('29', 'Wojewódzki Szpital Specjalistyczny we Włocławku', '20');
INSERT INTO `states` VALUES ('30', 'Pałuckie Centrum Zdrowia sp. z o.o. w Żninie', '21');

-- ----------------------------
-- Table structure for `status`
-- ----------------------------
DROP TABLE IF EXISTS `status`;
CREATE TABLE `status` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `nazwa` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of status
-- ----------------------------
INSERT INTO `status` VALUES ('1', 'Oczekuje');
INSERT INTO `status` VALUES ('2', 'Zgoda');
INSERT INTO `status` VALUES ('3', 'Odrzucono');

-- ----------------------------
-- Table structure for `stopien`
-- ----------------------------
DROP TABLE IF EXISTS `stopien`;
CREATE TABLE `stopien` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `nazwa` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of stopien
-- ----------------------------
INSERT INTO `stopien` VALUES ('1', 'Lekarz');
INSERT INTO `stopien` VALUES ('2', 'Lekarz rezydent');
INSERT INTO `stopien` VALUES ('3', 'Lekarz specjalista');
INSERT INTO `stopien` VALUES ('4', 'Doktor');
INSERT INTO `stopien` VALUES ('5', 'Doktor Habilitowany');
INSERT INTO `stopien` VALUES ('6', 'Profesor');

-- ----------------------------
-- Table structure for `typ`
-- ----------------------------
DROP TABLE IF EXISTS `typ`;
CREATE TABLE `typ` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nazwa` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `start` time NOT NULL,
  `stop` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of typ
-- ----------------------------
INSERT INTO `typ` VALUES ('1', '7:00 (24h)', '07:00:00', '07:00:00');
INSERT INTO `typ` VALUES ('2', '7:00 (12h)', '07:00:00', '19:00:00');
INSERT INTO `typ` VALUES ('3', '19:00 (12h)', '19:00:00', '07:00:00');

-- ----------------------------
-- Table structure for `zamiany`
-- ----------------------------
DROP TABLE IF EXISTS `zamiany`;
CREATE TABLE `zamiany` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lekpop` int(11) NOT NULL,
  `leknas` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `dyzpop` int(11) NOT NULL,
  `dyznas` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `datazlozenia` datetime NOT NULL,
  `dataodpowiedzi` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ----------------------------
-- Records of zamiany
-- ----------------------------
INSERT INTO `zamiany` VALUES ('1', '2', '7', '2', '1', '3', '2019-10-22 20:34:33', '2019-10-27');
INSERT INTO `zamiany` VALUES ('2', '2', '7', '2', '1', '3', '2019-10-22 20:34:34', '2019-10-27');
INSERT INTO `zamiany` VALUES ('3', '2', '7', '2', '1', '2', '2019-10-22 20:35:04', '2019-10-27');
