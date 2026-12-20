CREATE TABLE IF NOT EXISTS t_laporan_pembayaran (
  id_laporan     INT(11)       NOT NULL AUTO_INCREMENT,
  id_tagihan     INT(11)       NOT NULL,
  id_orang_tua   INT(11)       NOT NULL,
  tanggal_bayar  DATE          NOT NULL,
  bukti_transfer VARCHAR(255)  NOT NULL,
  status         VARCHAR(20)   NOT NULL DEFAULT 'Menunggu',
  waktu_lapor    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  catatan        VARCHAR(255)  NULL,
  nominal        DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_laporan),
  KEY idx_laporan_tagihan (id_tagihan),
  KEY idx_laporan_ortu (id_orang_tua),
  CONSTRAINT fk_laporan_tagihan
    FOREIGN KEY (id_tagihan) REFERENCES t_tagihan (id_tagihan)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_laporan_ortu
    FOREIGN KEY (id_orang_tua) REFERENCES t_orang_tua (id_orang_tua)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT ck_laporan_status
    CHECK (status IN ('Menunggu', 'Disetujui', 'Ditolak'))
) ENGINE=InnoDB;
