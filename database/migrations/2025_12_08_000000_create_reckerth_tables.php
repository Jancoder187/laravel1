<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateReckerthTables extends Migration
{
    public function up()
    {
        // Tabellen
        Schema::create('ANRECHNUNG', function (Blueprint $table) {
            $table->integer('A_ID')->primary();
            $table->string('BESCHREIBUNG', 100)->nullable();
            $table->integer('STUNDEN')->nullable();
        });

        Schema::create('LEHRER', function (Blueprint $table) {
            $table->integer('L_ID')->primary();
            $table->string('NAME', 50)->nullable();
            $table->string('KÜRZEL', 10)->nullable();
            $table->integer('ARBEITSSTUNDEN')->nullable();
            $table->integer('UEBRIGE_STUNDEN')->nullable();
        });

        Schema::create('ANR_LEHRER', function (Blueprint $table) {
            $table->integer('ID')->primary();
            $table->integer('L_ID')->nullable();
            $table->integer('A_ID')->nullable();
            // FKs added later
        });

        Schema::create('BACKUP', function (Blueprint $table) {
            $table->string('SH_NAME', 20)->nullable();
        });

        Schema::create('DOZENTEN', function (Blueprint $table) {
            $table->integer('D_ID')->primary();
            $table->string('NAME', 200)->nullable();
            $table->string('FACHGEBIET', 200)->nullable();
            $table->string('EMAIL', 200)->nullable();
        });

        Schema::create('EMPLOYEES', function (Blueprint $table) {
            $table->integer('EMPLOYEE_ID')->primary();
            $table->string('FIRST_NAME', 50)->nullable();
            $table->string('LAST_NAME', 50)->nullable();
            $table->decimal('SALARY', 10, 2)->nullable();
            $table->decimal('COMMISSION_PCT', 5, 2)->nullable();
        });

        Schema::create('KURSE', function (Blueprint $table) {
            $table->integer('K_ID')->primary();
            $table->string('KURSNAME', 20)->nullable();
            $table->integer('SEMESTER')->nullable();
            $table->integer('MAX_TEILNEHMER')->nullable();
            $table->integer('D_ID')->nullable();
            $table->integer('RAUM')->nullable();
            $table->integer('AKTTEILNEHMER')->nullable();
        });

        Schema::create('KURS_STUDENTEN', function (Blueprint $table) {
            $table->integer('KURS_STUDENTEN_ID')->primary();
            $table->integer('KURS_STUDENTEN_S_ID')->nullable();
            $table->integer('KURS_STUDENTEN_K_ID')->nullable();
        });

        Schema::create('LEHRER_LOG', function (Blueprint $table) {
            $table->string('AKTION', 10)->nullable();
            $table->string('NAME', 100)->nullable();
            $table->string('KÜRZEL', 20)->nullable();
            $table->dateTime('ZEITPUNKT')->nullable();
        });

        Schema::create('MEHRARBEIT', function (Blueprint $table) {
            $table->integer('M_ID')->primary();
            $table->string('BESCHREIBUNG', 100)->nullable();
            $table->integer('STUNDEN')->nullable();
        });

        Schema::create('MEHR_LEHRER', function (Blueprint $table) {
            $table->integer('ID')->primary();
            $table->integer('M_ID')->nullable();
            $table->integer('L_ID')->nullable();
        });

        Schema::create('SH_AUDIT', function (Blueprint $table) {
            $table->string('NEW_NAME', 20)->nullable();
            $table->string('OLD_NAME', 20)->nullable();
            $table->string('USER_NAME', 20)->nullable();
            $table->string('ENTRA_DATE', 20)->nullable();
            $table->string('OPERATION', 20)->nullable();
        });

        Schema::create('STUDENTEN', function (Blueprint $table) {
            $table->integer('S_ID')->primary();
            $table->string('NAME', 200)->nullable();
            $table->integer('MATRIKELNUMMER')->nullable();
            $table->string('EMAIL', 200)->nullable();
        });

        Schema::create('SUPERHELDEN', function (Blueprint $table) {
            $table->string('SH_NAME', 30)->primary();
        });

        // Foreign keys (using raw statements to preserve same names / behaviour)
        Schema::table('ANR_LEHRER', function (Blueprint $table) {
            $table->foreign('A_ID', 'ANR_LEHRER_FK1')
                  ->references('A_ID')->on('ANRECHNUNG')
                  ->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('L_ID', 'ANR_LEHRER_FK2')
                  ->references('L_ID')->on('LEHRER')
                  ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('KURSE', function (Blueprint $table) {
            $table->foreign('D_ID', 'KURS_DOZENTEN')
                  ->references('D_ID')->on('DOZENTEN')
                  ->onDelete('set null')->onUpdate('cascade');
        });

        Schema::table('KURS_STUDENTEN', function (Blueprint $table) {
            $table->foreign('KURS_STUDENTEN_S_ID', 'KS_S_ID')
                  ->references('S_ID')->on('STUDENTEN')
                  ->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('KURS_STUDENTEN_K_ID', 'KS_K_ID')
                  ->references('K_ID')->on('KURSE')
                  ->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('MEHR_LEHRER', function (Blueprint $table) {
            $table->foreign('M_ID', 'MEHR_LEHRER_FK1')
                  ->references('M_ID')->on('MEHRARBEIT')
                  ->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('L_ID', 'MEHR_LEHRER_FK2')
                  ->references('L_ID')->on('LEHRER')
                  ->onDelete('restrict')->onUpdate('cascade');
        });

        // Triggers & procedures (DB::unprepared)
        // NOTE: some DB drivers require different handling; test on your MySQL instance.
        $triggers = <<<'SQL'
-- TRG_ANR_LEHRER_UPDATE_STUNDEN
DROP TRIGGER IF EXISTS `TRG_ANR_LEHRER_UPDATE_STUNDEN`;
CREATE TRIGGER `TRG_ANR_LEHRER_UPDATE_STUNDEN`
AFTER INSERT ON `ANR_LEHRER`
FOR EACH ROW
BEGIN
  DECLARE v_stunden INT;
  SELECT `STUNDEN` INTO v_stunden FROM `ANRECHNUNG` WHERE `A_ID` = NEW.A_ID LIMIT 1;
  IF v_stunden IS NOT NULL THEN
    UPDATE `LEHRER`
      SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` - v_stunden
      WHERE `L_ID` = NEW.L_ID;
  END IF;
END;

DROP TRIGGER IF EXISTS `TRG_ANR_LEHRER_RESTORE_STUNDEN`;
CREATE TRIGGER `TRG_ANR_LEHRER_RESTORE_STUNDEN`
AFTER DELETE ON `ANR_LEHRER`
FOR EACH ROW
BEGIN
  DECLARE v_stunden INT;
  SELECT `STUNDEN` INTO v_stunden FROM `ANRECHNUNG` WHERE `A_ID` = OLD.A_ID LIMIT 1;
  IF v_stunden IS NOT NULL THEN
    UPDATE `LEHRER`
      SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` + v_stunden
      WHERE `L_ID` = OLD.L_ID;
  END IF;
END;

DROP TRIGGER IF EXISTS `TRG_ANRECHNUNG_UPDATE_STUNDEN`;
CREATE TRIGGER `TRG_ANRECHNUNG_UPDATE_STUNDEN`
AFTER UPDATE ON `ANRECHNUNG`
FOR EACH ROW
BEGIN
  DECLARE v_diff INT;
  IF NEW.STUNDEN IS NULL OR OLD.STUNDEN IS NULL THEN
    SET v_diff = 0;
  ELSE
    SET v_diff = NEW.STUNDEN - OLD.STUNDEN;
  END IF;
  IF v_diff != 0 THEN
    UPDATE `LEHRER`
    SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` - v_diff
    WHERE `L_ID` IN (SELECT `L_ID` FROM `ANR_LEHRER` WHERE `A_ID` = NEW.A_ID);
  END IF;
END;

DROP TRIGGER IF EXISTS `TRG_MEHR_LEHRER_UPDATE_STUNDEN`;
CREATE TRIGGER `TRG_MEHR_LEHRER_UPDATE_STUNDEN`
AFTER INSERT ON `MEHR_LEHRER`
FOR EACH ROW
BEGIN
  DECLARE v_stunden INT;
  SELECT `STUNDEN` INTO v_stunden FROM `MEHRARBEIT` WHERE `M_ID` = NEW.M_ID LIMIT 1;
  IF v_stunden IS NOT NULL THEN
    UPDATE `LEHRER`
      SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` - v_stunden
      WHERE `L_ID` = NEW.L_ID;
  END IF;
END;

DROP TRIGGER IF EXISTS `TRG_MEHR_LEHRER_RESTORE_STUNDEN`;
CREATE TRIGGER `TRG_MEHR_LEHRER_RESTORE_STUNDEN`
AFTER DELETE ON `MEHR_LEHRER`
FOR EACH ROW
BEGIN
  DECLARE v_stunden INT;
  SELECT `STUNDEN` INTO v_stunden FROM `MEHRARBEIT` WHERE `M_ID` = OLD.M_ID LIMIT 1;
  IF v_stunden IS NOT NULL THEN
    UPDATE `LEHRER`
      SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` + v_stunden
      WHERE `L_ID` = OLD.L_ID;
  END IF;
END;

DROP TRIGGER IF EXISTS `TRG_MEHRARBEIT_UPDATE_STUNDEN`;
CREATE TRIGGER `TRG_MEHRARBEIT_UPDATE_STUNDEN`
AFTER UPDATE ON `MEHRARBEIT`
FOR EACH ROW
BEGIN
  DECLARE v_diff INT;
  IF NEW.STUNDEN IS NULL OR OLD.STUNDEN IS NULL THEN
    SET v_diff = 0;
  ELSE
    SET v_diff = NEW.STUNDEN - OLD.STUNDEN;
  END IF;
  IF v_diff != 0 THEN
    UPDATE `LEHRER`
    SET `UEBRIGE_STUNDEN` = `UEBRIGE_STUNDEN` - v_diff
    WHERE `L_ID` IN (SELECT `L_ID` FROM `MEHR_LEHRER` WHERE `M_ID` = NEW.M_ID);
  END IF;
END;

-- LEHRER audit triggers
DROP TRIGGER IF EXISTS `TRIGGER_LEHRER_AUDIT`;
CREATE TRIGGER `TRIGGER_LEHRER_AUDIT`
AFTER INSERT ON `LEHRER`
FOR EACH ROW
BEGIN
  INSERT INTO `LEHRER_LOG` (`AKTION`,`NAME`,`KÜRZEL`,`ZEITPUNKT`)
    VALUES ('INSERT', NEW.NAME, NEW.`KÜRZEL`, NOW());
END;

DROP TRIGGER IF EXISTS `TRIGGER_LEHRER_AUDIT_UPD`;
CREATE TRIGGER `TRIGGER_LEHRER_AUDIT_UPD`
AFTER UPDATE ON `LEHRER`
FOR EACH ROW
BEGIN
  INSERT INTO `LEHRER_LOG` (`AKTION`,`NAME`,`KÜRZEL`,`ZEITPUNKT`)
    VALUES ('UPDATE', NEW.NAME, NEW.`KÜRZEL`, NOW());
END;

DROP TRIGGER IF EXISTS `TRIGGER_LEHRER_AUDIT_DEL`;
CREATE TRIGGER `TRIGGER_LEHRER_AUDIT_DEL`
AFTER DELETE ON `LEHRER`
FOR EACH ROW
BEGIN
  INSERT INTO `LEHRER_LOG` (`AKTION`,`NAME`,`KÜRZEL`,`ZEITPUNKT`)
    VALUES ('DELETE', OLD.NAME, OLD.`KÜRZEL`, NOW());
END;

-- SUPERHELDEN triggers (audit + backup)
DROP TRIGGER IF EXISTS `SH_AUDIT_TRG`;
CREATE TRIGGER `SH_AUDIT_TRG`
BEFORE INSERT ON `SUPERHELDEN`
FOR EACH ROW
BEGIN
  INSERT INTO `SH_AUDIT` (`NEW_NAME`,`OLD_NAME`,`USER_NAME`,`ENTRA_DATE`,`OPERATION`)
    VALUES (NEW.SH_NAME, NULL, USER(), DATE_FORMAT(NOW(), '%d-%m-%Y %H:%i:%s'), 'INSERT');
  INSERT INTO `BACKUP` (`SH_NAME`) VALUES (NEW.SH_NAME);
END;

DROP TRIGGER IF EXISTS `SH_AUDIT_TRG_UPD`;
CREATE TRIGGER `SH_AUDIT_TRG_UPD`
BEFORE UPDATE ON `SUPERHELDEN`
FOR EACH ROW
BEGIN
  INSERT INTO `SH_AUDIT` (`NEW_NAME`,`OLD_NAME`,`USER_NAME`,`ENTRA_DATE`,`OPERATION`)
    VALUES (NEW.SH_NAME, OLD.SH_NAME, USER(), DATE_FORMAT(NOW(), '%d-%m-%Y %H:%i:%s'), 'UPDATE');
  UPDATE `BACKUP` SET `SH_NAME` = NEW.SH_NAME WHERE `SH_NAME` = OLD.SH_NAME;
END;

DROP TRIGGER IF EXISTS `SH_AUDIT_TRG_DEL`;
CREATE TRIGGER `SH_AUDIT_TRG_DEL`
BEFORE DELETE ON `SUPERHELDEN`
FOR EACH ROW
BEGIN
  INSERT INTO `SH_AUDIT` (`NEW_NAME`,`OLD_NAME`,`USER_NAME`,`ENTRA_DATE`,`OPERATION`)
    VALUES (NULL, OLD.SH_NAME, USER(), DATE_FORMAT(NOW(), '%d-%m-%Y %H:%i:%s'), 'DELETE');
  DELETE FROM `BACKUP` WHERE `SH_NAME` = OLD.SH_NAME;
END;

-- Placeholder empty trigger for BACKUP (no-op)
DROP TRIGGER IF EXISTS `TRIGGER1`;
CREATE TRIGGER `TRIGGER1` BEFORE DELETE ON `BACKUP`
FOR EACH ROW
BEGIN
  -- no-op
END;
SQL;

        DB::unprepared($triggers);

        // Stored procedures
        $procs = <<<'SQL'
DROP PROCEDURE IF EXISTS `BERGUESSUNGEN`;
CREATE PROCEDURE `BERGUESSUNGEN` (IN p_name VARCHAR(255))
BEGIN
  SELECT CONCAT('Hallo', p_name) AS message;
END;

DROP PROCEDURE IF EXISTS `HALLO_WELT`;
CREATE PROCEDURE `HALLO_WELT` ()
BEGIN
  SELECT 'Hallo Welt' AS message;
END;

DROP PROCEDURE IF EXISTS `LEHRER_STUNDEN`;
CREATE PROCEDURE `LEHRER_STUNDEN` (IN ein_L_ID INT, OUT Stunden INT)
BEGIN
  SELECT `UEBRIGE_STUNDEN` INTO Stunden FROM `LEHRER` WHERE `L_ID` = ein_L_ID LIMIT 1;
END;

DROP PROCEDURE IF EXISTS `SHOW_ALL_SALARIES`;
CREATE PROCEDURE `SHOW_ALL_SALARIES` ()
BEGIN
  SELECT `EMPLOYEE_ID`, CONCAT(`FIRST_NAME`, ' ', `LAST_NAME`) AS `NAME`, `SALARY` FROM `EMPLOYEES`;
END;

DROP PROCEDURE IF EXISTS `SHOW_SALARY`;
CREATE PROCEDURE `SHOW_SALARY` (IN P_EMP_ID INT, OUT P_SALARY DECIMAL(10,2))
BEGIN
  SELECT `SALARY` INTO P_SALARY FROM `EMPLOYEES` WHERE `EMPLOYEE_ID` = P_EMP_ID LIMIT 1;
END;
SQL;

        DB::unprepared($procs);
    }

    public function down()
    {
        // remove triggers/procs first
        DB::unprepared('DROP TRIGGER IF EXISTS TRG_ANR_LEHRER_UPDATE_STUNDEN; DROP TRIGGER IF EXISTS TRG_ANR_LEHRER_RESTORE_STUNDEN; DROP TRIGGER IF EXISTS TRG_ANRECHNUNG_UPDATE_STUNDEN; DROP TRIGGER IF EXISTS TRG_MEHR_LEHRER_UPDATE_STUNDEN; DROP TRIGGER IF EXISTS TRG_MEHR_LEHRER_RESTORE_STUNDEN; DROP TRIGGER IF EXISTS TRG_MEHRARBEIT_UPDATE_STUNDEN; DROP TRIGGER IF EXISTS TRIGGER_LEHRER_AUDIT; DROP TRIGGER IF EXISTS TRIGGER_LEHRER_AUDIT_UPD; DROP TRIGGER IF EXISTS TRIGGER_LEHRER_AUDIT_DEL; DROP TRIGGER IF EXISTS SH_AUDIT_TRG; DROP TRIGGER IF EXISTS SH_AUDIT_TRG_UPD; DROP TRIGGER IF EXISTS SH_AUDIT_TRG_DEL; DROP TRIGGER IF EXISTS TRIGGER1;');
        DB::unprepared('DROP PROCEDURE IF EXISTS BERGUESSUNGEN, HALLO_WELT, LEHRER_STUNDEN, SHOW_ALL_SALARIES, SHOW_SALARY;');

        // then drop tables (order to avoid FK problems)
        Schema::dropIfExists('ANR_LEHRER');
        Schema::dropIfExists('MEHR_LEHRER');
        Schema::dropIfExists('KURS_STUDENTEN');
        Schema::dropIfExists('KURSE');
        Schema::dropIfExists('MEHRARBEIT');
        Schema::dropIfExists('ANRECHNUNG');
        Schema::dropIfExists('LEHRER_LOG');
        Schema::dropIfExists('LEHRER');
        Schema::dropIfExists('EMPLOYEES');
        Schema::dropIfExists('DOZENTEN');
        Schema::dropIfExists('STUDENTEN');
        Schema::dropIfExists('SUPERHELDEN');
        Schema::dropIfExists('SH_AUDIT');
        Schema::dropIfExists('BACKUP');
    }
}
