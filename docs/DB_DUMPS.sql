

# Dump of table tipos_log
# ------------------------------------------------------------

CREATE TABLE `tipos_log` (
  `tipo_log_id` int(11) NOT NULL AUTO_INCREMENT,
  `descricao` varchar(100) NOT NULL,
  PRIMARY KEY (`tipo_log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

LOCK TABLES `tipos_log` WRITE;
/*!40000 ALTER TABLE `tipos_log` DISABLE KEYS */;

INSERT INTO `tipos_log` (`tipo_log_id`, `descricao`)
VALUES
	(1,'Desbloqueio de profiler'),
	(2,'Desbloqueio extrapolado de profiler (planos pos-pagos)'),
	(3,'Desbloqueio de profiler extendido'),
	(4,'Desbloqueio extrapolado de profiler extendido (planos pos-pagos)');

/*!40000 ALTER TABLE `tipos_log` ENABLE KEYS */;
UNLOCK TABLES;

# AUMENTAR CAPACIDADE DE ARMAZENAMENTO
# ------------------------------------------------------------
SET GLOBAL max_allowed_packet=1073741824;